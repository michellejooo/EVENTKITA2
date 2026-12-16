<?php

namespace App\Http\Controllers;

use App\Mail\PaymentReceiptMail;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $registrations = Registration::with(['event.category', 'event.venue'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $upcomingCount = $registrations->filter(function ($reg) {
            return $reg->status !== 'cancelled' && $reg->event && $reg->event->event_date->isFuture();
        })->count();

        $attendedCount = $registrations->where('status', 'attended')->count();

        $notifications = Schema::hasTable('app_notifications')
            ? DB::table('app_notifications')->where('user_id', $user->id)->orderByDesc('id')->limit(6)->get()
            : collect();

        return view('student.dashboard', compact('user', 'registrations', 'upcomingCount', 'attendedCount', 'notifications'));
    }

    public function myEvents()
    {
        $registrations = Registration::with(['event.category', 'event.venue'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.my-events', compact('registrations'));
    }

    public function calendar()
    {
        $scheduledRegistrations = Registration::with(['event.category', 'event.venue', 'event.organizer'])
            ->where('user_id', auth()->id())
            ->where('status', '!=', 'cancelled')
            ->get()
            ->sortBy(fn ($reg) => $reg->event?->event_date);

        return view('student.calendar', compact('scheduledRegistrations'));
    }

    public function history()
    {
        $registrations = Registration::with(['event.category', 'event.venue'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.history', compact('registrations'));
    }

    public function registerEvent(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);
        $user = auth()->user();

        if ($user->role !== 'mahasiswa') {
            return back()->with('error', 'Hanya akun Mahasiswa yang dapat membeli tiket.');
        }

        if ($event->registration_count >= $event->quota) {
            return back()->with('error', 'Maaf, kuota tiket sudah penuh.');
        }

        $existing = Registration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing && $existing->status !== 'cancelled') {
            return back()->with('error', 'Anda sudah membeli tiket untuk event ini.');
        }

        $basePrice = (int) ($event->price ?? 25000);
        $rawCode = strtoupper(trim((string) $request->input('discount_code', '')));
        $discountAmount = match ($rawCode) {
            'KAMPUS20' => (int) round($basePrice * 0.20),
            'MHS10'    => (int) round($basePrice * 0.10),
            'HEMAT5K'  => min($basePrice, 5000),
            default    => 0,
        };
        $appliedCode = $discountAmount > 0 ? $rawCode : null;
        $finalPaid = max(0, $basePrice - $discountAmount);
        $paymentMethod = $request->input('payment_method', 'QRIS (Instant)');

        $registration = DB::transaction(function () use ($event, $user, $existing, $paymentMethod, $appliedCode, $discountAmount, $finalPaid) {
            $payload = [
                'registration_code' => 'EK-' . strtoupper(Str::random(6)),
                'status' => 'approved',
                'payment_method' => $paymentMethod,
                'payment_status' => 'paid',
                'discount_code' => $appliedCode,
                'discount_amount' => $discountAmount,
                'amount_paid' => $finalPaid,
            ];

            if ($existing && $existing->status === 'cancelled') {
                $existing->update($payload);
                $reg = $existing->fresh();
            } else {
                $reg = Registration::create(array_merge([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                ], $payload));
            }

            $event->increment('registration_count');
            return $reg;
        });

        // Simpan Notifikasi untuk Mahasiswa & Panitia
        if (Schema::hasTable('app_notifications')) {
            DB::table('app_notifications')->insert([
                [
                    'user_id' => $user->id,
                    'title' => 'Pembayaran Berhasil (' . $registration->registration_code . ')',
                    'message' => 'Pembayaran Rp ' . number_format($finalPaid, 0, ',', '.') . ' untuk "' . $event->title . '" via ' . $paymentMethod . ' berhasil. Email bukti bayar telah dikirim ke ' . $user->email . '.',
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $event->organizer_id,
                    'title' => 'Tiket Terjual • ' . $event->title,
                    'message' => $user->name . ' membeli tiket (' . $registration->registration_code . ') sebesar Rp ' . number_format($finalPaid, 0, ',', '.') . ' via ' . $paymentMethod . '.',
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Kirim Email Bukti Pembayaran
        try {
            $registration->load(['event', 'user']);
            Mail::to($user->email)->send(new PaymentReceiptMail($registration));
        } catch (\Throwable $e) {
            // Tetap lanjut bila mail driver lokal belum dikonfigurasi SMTP
        }

        return back()->with('success', 'Pembayaran Rp ' . number_format($finalPaid, 0, ',', '.') . ' berhasil! Bukti bayar telah dikirim ke email ' . $user->email . ' & notifikasi aktif.');
    }

    public function markNotificationsRead()
    {
        if (Schema::hasTable('app_notifications')) {
            DB::table('app_notifications')
                ->where('user_id', auth()->id())
                ->update(['is_read' => true]);
        }
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function cancelRegistration($registrationId)
    {
        $registration = Registration::where('id', $registrationId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($registration->status !== 'cancelled') {
            DB::transaction(function () use ($registration) {
                $registration->update(['status' => 'cancelled']);
                if ($registration->event && $registration->event->registration_count > 0) {
                    $registration->event->decrement('registration_count');
                }
            });
        }

        return back()->with('success', 'Pendaftaran tiket berhasil dibatalkan.');
    }

    public function showTicket($registrationId)
    {
        $registration = Registration::with(['event.category', 'event.venue', 'event.organizer', 'user'])
            ->where('id', $registrationId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('student.ticket', compact('registration'));
    }
}