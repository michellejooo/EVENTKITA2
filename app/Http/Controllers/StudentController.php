<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();

        $registrations = Registration::with(['event.category', 'event.venue', 'event.organizer'])
            ->where('user_id', $user->id)
            ->latest('registered_at')
            ->get();

        $stats = [
            'total' => $registrations->where('status', '!=', 'cancelled')->count(),
            'approved' => $registrations->where('status', 'approved')->count(),
            'pending' => $registrations->where('status', 'pending')->count(),
            'attended' => $registrations->where('attendance_status', 'present')->count(),
        ];

        $upcomingEvents =$registrations
            ->whereIn('status', ['approved', 'pending'])
            ->filter(fn ($reg) => $reg->event &&$reg->event->event_date->gte(now()->startOfDay()))
            ->sortBy(fn ($reg) =>$reg->event->event_date)
            ->take(5);

        $recommendedEvents = Event::with(['category', 'venue'])
            ->where('status', 'published')
            ->where('event_date', '>=', now()->toDateString())
            ->whereNotIn('id', $registrations->where('status', '!=', 'cancelled')->pluck('event_id'))
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        return view('student.dashboard', compact('user', 'stats', 'upcomingEvents', 'recommendedEvents'));
    }

    public function myEvents(): View
    {
        $registrations = Registration::with(['event.category', 'event.venue', 'event.organizer'])
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->latest('registered_at')
            ->get();

        return view('student.my-events', compact('registrations'));
    }

    public function registerEvent(Event $event): RedirectResponse
    {
        $user = Auth::user();

        if ($event->status !== 'published') {
            return back()->with('error', 'Event ini belum dibuka atau sudah tidak tersedia.');
        }

        if (now()->gt($event->registration_deadline)) {
            return back()->with('error', 'Maaf, batas waktu pendaftaran untuk event ini telah berakhir.');
        }

        $existing = Registration::where('event_id',$event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing &&$existing->status !== 'cancelled') {
            return back()->with('error', 'Anda sudah terdaftar pada event ini.');
        }

        if ($event->registration_count >=$event->quota) {
            return back()->with('error', 'Maaf, kuota peserta untuk event ini sudah penuh.');
        }

        DB::transaction(function () use ($event,$user, $existing) {$code = 'EK-' . now()->format('Y') . '-' . strtoupper(Str::random(6));

            if ($existing && $existing->status === 'cancelled') {$existing->update([
                    'registration_code' => $code,
                    'status' => 'approved',
                    'attendance_status' => 'not_marked',
                    'registered_at' => now(),
                ]);
                $regId =$existing->id;
            } else {
                $reg = Registration::create([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'registration_code' => $code,
                    'status' => 'approved',
                    'attendance_status' => 'not_marked',
                    'registered_at' => now(),
                ]);
                $regId =$reg->id;
            }

            $event->increment('registration_count');

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'REGISTER_EVENT',
                'description' => "Mahasiswa {$user->name} mendaftar ke event \"{$event->title}\" ({$code}).",
                'entity_type' => 'Registration',
                'entity_id' => $regId,
            ]);
        });

        return redirect()->route('student.my-events')->with('success', 'Pendaftaran berhasil! Tiket Anda telah diterbitkan.');
    }

    public function cancelRegistration(Registration $registration): RedirectResponse
    {
        if ($registration->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($registration->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Pendaftaran ini tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($registration) {$registration->update(['status' => 'cancelled']);

            if ($registration->event && $registration->event->registration_count > 0) {$registration->event->decrement('registration_count');
            }

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'CANCEL_REGISTRATION',
                'description' => "Mahasiswa membatalkan pendaftaran kode {$registration->registration_code}.",
                'entity_type' => 'Registration',
                'entity_id' => $registration->id,
            ]);
        });

        return back()->with('success', 'Pendaftaran berhasil dibatalkan dan kuota kursi telah dikembalikan.');
    }

    public function ticket(Registration $registration): View
    {
        if ($registration->user_id !== Auth::id()) {
            abort(403);
        }

        if ($registration->status !== 'approved') {
            abort(403, 'E-Tiket hanya tersedia untuk pendaftaran yang sudah disetujui.');
        }

        $registration->load(['event.category', 'event.venue', 'event.organizer', 'user']);

        return view('student.ticket', compact('registration'));
    }

    public function calendar(Request $request): View
    {
        $month = (int)$request->query('month', now()->month);
        $year = (int)$request->query('year', now()->year);

        $currentDate = Carbon::createFromDate($year,$month, 1);

        $registrations = Registration::with(['event.venue', 'event.category'])
            ->where('user_id', Auth::id())
            ->whereIn('status', ['approved', 'pending'])
            ->whereHas('event', function ($q) use ($currentDate) {
                $q->whereMonth('event_date',$currentDate->month)
                  ->whereYear('event_date', $currentDate->year);
            })
            ->get()
            ->groupBy(fn ($reg) =>$reg->event->event_date->day);

        return view('student.calendar', compact('currentDate', 'registrations'));
    }

    public function history(): View
    {
        $history = Registration::with(['event.category', 'event.venue', 'event.organizer'])
            ->where('user_id', Auth::id())
            ->latest('registered_at')
            ->get();

        return view('student.history', compact('history'));
    }

    public function profile(): View
    {
        $user = Auth::user();
        return view('student.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated =$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'faculty' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = [
            'name' => $validated['name'],
            'faculty' => $validated['faculty'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'UPDATE_PROFILE',
            'description' => "Mahasiswa {$user->name} memperbarui data profil.",
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}