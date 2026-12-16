<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ActivityReport;
use App\Models\Category;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\Proposal;
use App\Models\Registration;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();

        $proposals = Proposal::with(['category', 'venue'])
            ->where('organizer_id', $user->id)
            ->latest()
            ->get();

        $events = Event::with(['category', 'venue', 'proposal'])
            ->where('organizer_id', $user->id)
            ->latest()
            ->get();

        $categories = Category::where('status', 'active')->get();
        $venues = Venue::where('status', 'available')->get();

        $totalQuota = $events->sum('quota');
        $totalRegistrations = $events->sum('registration_count');
        $quotaPercentage = $totalQuota > 0 ? min(100, round(($totalRegistrations / $totalQuota) * 100)) : 0;

        $totalRevenue = Schema::hasColumn('registrations', 'amount_paid')
            ? Registration::whereIn('event_id', $events->pluck('id'))
                ->where('status', '!=', 'cancelled')
                ->sum('amount_paid')
            : 0;

        $stats = [
            'total_proposals' => $proposals->count(),
            'approved_proposals' => $proposals->where('status', 'approved')->count(),
            'pending_proposals' => $proposals->where('status', 'pending')->count(),
            'active_events' => $events->whereIn('status', ['published', 'ongoing'])->count(),
            'total_registrations' => $totalRegistrations,
            'total_quota' => $totalQuota,
            'quota_percentage' => $quotaPercentage,
            'reports_count' => ActivityReport::where('organizer_id', $user->id)->count(),
            'total_revenue' => $totalRevenue,
        ];

        $recentRegistrations = Registration::with(['user', 'event'])
            ->whereIn('event_id', $events->pluck('id'))
            ->latest()
            ->take(5)
            ->get();

        $latestProposals = $proposals->take(5);

        $notifications = Schema::hasTable('app_notifications')
            ? DB::table('app_notifications')->where('user_id', $user->id)->orderByDesc('id')->limit(5)->get()
            : collect();

        return view('organizer.dashboard', compact(
            'user',
            'stats',
            'events',
            'categories',
            'venues',
            'recentRegistrations',
            'latestProposals',
            'notifications',
            'totalRevenue'
        ));
    }

    // --- PROPOSALS ---
    public function proposals(): View
    {
        $proposals = Proposal::with(['category', 'venue', 'event'])
            ->where('organizer_id', Auth::id())
            ->latest()
            ->get();

        return view('organizer.proposals', compact('proposals'));
    }

    public function createProposal(): View
    {
        $categories = Category::where('status', 'active')->get();
        $venues = Venue::where('status', 'available')->get();

        return view('organizer.proposal-create', compact('categories', 'venues'));
    }

    public function storeProposal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organizer_name' => ['required', 'string', 'max:255'],
            'organizer_contact' => ['required', 'string', 'max:50'],
            'event_title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'proposal_summary' => ['nullable', 'string'],
            'proposal_doc_url' => ['nullable', 'url', 'max:255'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'estimated_participants' => ['required', 'integer', 'min:1'],
            'estimated_budget' => ['required', 'numeric', 'min:0'],
            'venue_id' => ['required', 'exists:venues,id'],
        ]);

        $proposal = Proposal::create([
            ...$validated,
            'organizer_id' => Auth::id(),
            'status' => 'pending',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_PROPOSAL',
            'description' => "Panitia mengajukan proposal baru: \"{$proposal->event_title}\".",
            'entity_type' => 'Proposal',
            'entity_id' => $proposal->id,
        ]);

        if (Schema::hasTable('app_notifications')) {
            $admins = DB::table('users')->where('role', 'admin')->pluck('id');
            foreach ($admins as $adminId) {
                DB::table('app_notifications')->insert([
                    'user_id' => $adminId,
                    'title' => 'Proposal Baru Masuk',
                    'message' => (Auth::user()->organization ?? Auth::user()->name) . " mengajukan proposal \"{$proposal->event_title}\".",
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('organizer.proposals')->with('success', 'Proposal kegiatan berhasil diajukan dan sedang menunggu review Administrator.');
    }

    // --- EVENTS & PROPOSAL TERPADU ---
    public function events(): View
    {
        $events = Event::with(['category', 'venue', 'proposal'])
            ->where('organizer_id', Auth::id())
            ->latest()
            ->get();

        return view('organizer.events', compact('events'));
    }

    public function createEvent(Request $request): View
    {
        $approvedProposals = Proposal::where('organizer_id', Auth::id())
            ->where('status', 'approved')
            ->doesntHave('event')
            ->get();

        $selectedProposal = null;
        if ($request->filled('proposal_id')) {
            $selectedProposal = Proposal::where('organizer_id', Auth::id())
                ->where('status', 'approved')
                ->find($request->proposal_id);
        }

        $categories = Category::where('status', 'active')->get();
        $venues = Venue::where('status', 'available')->get();
        $event = null;

        return view('organizer.event-form', compact('approvedProposals', 'selectedProposal', 'categories', 'venues', 'event'));
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'proposal_id' => ['nullable', 'exists:proposals,id'],
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'description' => ['required', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'registration_deadline' => ['nullable', 'date'],
            'quota' => ['required', 'integer', 'min:1'],
            'price' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'in:pending,draft,published,ongoing,completed,cancelled'],
            'poster' => ['nullable', 'image', 'max:2048'],
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $slug = Str::slug($validated['title']) . '-' . strtolower(Str::random(4));

        $payload = [
            'proposal_id' => $validated['proposal_id'] ?? null,
            'organizer_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'venue_id' => $validated['venue_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'poster' => $posterPath,
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'registration_deadline' => $validated['registration_deadline'] ?? ($validated['event_date'] . ' 07:00:00'),
            'quota' => $validated['quota'],
            'registration_count' => 0,
            'status' => $validated['status'] ?? 'pending',
        ];

        if (Schema::hasColumn('events', 'price')) {
            $payload['price'] = (int) ($validated['price'] ?? 25000);
        }

        $event = Event::create($payload);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_EVENT',
            'description' => "Panitia mengajukan proposal/event baru: \"{$event->title}\" ({$event->status}).",
            'entity_type' => 'Event',
            'entity_id' => $event->id,
        ]);

        if (Schema::hasTable('app_notifications')) {
            $admins = DB::table('users')->where('role', 'admin')->pluck('id');
            foreach ($admins as $adminId) {
                DB::table('app_notifications')->insert([
                    'user_id' => $adminId,
                    'title' => 'Proposal Event Baru Menunggu Verifikasi',
                    'message' => (Auth::user()->organization ?? Auth::user()->name) . " mengajukan proposal \"{$event->title}\".",
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return back()->with('success', "Proposal event \"{$event->title}\" berhasil diajukan dan menunggu verifikasi Admin.");
    }

    public function editEvent(Event $event): View
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403);
        }

        $approvedProposals = collect();
        $selectedProposal = $event->proposal;
        $categories = Category::where('status', 'active')->get();
        $venues = Venue::where('status', 'available')->get();

        return view('organizer.event-form', compact('approvedProposals', 'selectedProposal', 'categories', 'venues', 'event'));
    }

    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'description' => ['required', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'registration_deadline' => ['required', 'date'],
            'quota' => ['required', 'integer', 'min:' . $event->registration_count],
            'price' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:pending,draft,published,ongoing,completed,cancelled'],
            'poster' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_EVENT',
            'description' => "Panitia memperbarui data event \"{$event->title}\".",
            'entity_type' => 'Event',
            'entity_id' => $event->id,
        ]);

        return redirect()->route('organizer.events')->with('success', 'Perubahan event berhasil disimpan.');
    }

    // --- PARTICIPANTS ---
    public function participants(Request $request): View
    {
        $events = Event::where('organizer_id', Auth::id())->latest()->get();
        $selectedEventId = $request->query('event_id', $events->first()?->id);

        $registrations = collect();
        if ($selectedEventId) {
            $registrations = Registration::with(['user', 'event'])
                ->where('event_id', $selectedEventId)
                ->whereHas('event', fn ($q) => $q->where('organizer_id', Auth::id()))
                ->latest()
                ->get();
        }

        return view('organizer.participants', compact('events', 'selectedEventId', 'registrations'));
    }

    public function exportParticipants(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403);
        }

        $registrations = Registration::with('user')
            ->where('event_id', $event->id)
            ->orderBy('created_at')
            ->get();

        $filename = 'peserta-' . $event->slug . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($registrations) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Tiket', 'Nama Mahasiswa', 'NIM', 'Email', 'Fakultas', 'No HP', 'Status Pendaftaran', 'Metode Bayar', 'Total Dibayar', 'Kehadiran', 'Waktu Daftar']);

            foreach ($registrations as $reg) {
                fputcsv($handle, [
                    $reg->registration_code,
                    $reg->user->name ?? '-',
                    $reg->user->nim ?? '-',
                    $reg->user->email ?? '-',
                    $reg->user->faculty ?? '-',
                    $reg->user->phone ?? '-',
                    strtoupper($reg->status),
                    $reg->payment_method ?? '-',
                    $reg->amount_paid ?? 0,
                    strtoupper($reg->attendance_status ?? 'absent'),
                    $reg->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updateParticipantStatus(Request $request, Registration $registration): RedirectResponse
    {
        if ($registration->event->organizer_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $oldStatus = $registration->status;
        $registration->update(['status' => $validated['status']]);

        if ($oldStatus !== 'rejected' && $validated['status'] === 'rejected' && $registration->event->registration_count > 0) {
            $registration->event->decrement('registration_count');
        } elseif ($oldStatus === 'rejected' && $validated['status'] === 'approved') {
            $registration->event->increment('registration_count');
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'VERIFY_PARTICIPANT',
            'description' => "Panitia mengubah status tiket {$registration->registration_code} menjadi {$validated['status']}.",
            'entity_type' => 'Registration',
            'entity_id' => $registration->id,
        ]);

        return back()->with('success', 'Status pendaftaran peserta berhasil diperbarui.');
    }

    // --- ATTENDANCE ---
    public function attendance(Request $request): View
    {
        $events = Event::where('organizer_id', Auth::id())->latest()->get();
        $selectedEventId = $request->query('event_id', $events->first()?->id);

        $registrations = collect();
        if ($selectedEventId) {
            $registrations = Registration::with(['user', 'event'])
                ->where('event_id', $selectedEventId)
                ->where('status', 'approved')
                ->whereHas('event', fn ($q) => $q->where('organizer_id', Auth::id()))
                ->get();
        }

        return view('organizer.attendance', compact('events', 'selectedEventId', 'registrations'));
    }

    public function markAttendance(Request $request, Registration $registration): RedirectResponse
    {
        if ($registration->event->organizer_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'attendance_status' => ['required', 'in:present,absent'],
        ]);

        $registration->update(['attendance_status' => $validated['attendance_status']]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'MARK_ATTENDANCE',
            'description' => "Presensi {$registration->user->name} ({$registration->registration_code}) dicatat: {$validated['attendance_status']}.",
            'entity_type' => 'Registration',
            'entity_id' => $registration->id,
        ]);

        return back()->with('success', 'Status kehadiran peserta berhasil dicatat.');
    }

    // --- DOCUMENTATIONS ---
    public function documentations(): View
    {
        $events = Event::where('organizer_id', Auth::id())->latest()->get();
        $documentations = Documentation::with('event')
            ->where('uploaded_by', Auth::id())
            ->latest()
            ->get();

        return view('organizer.documentations', compact('events', 'documentations'));
    }

    public function storeDocumentation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,zip', 'max:5120'],
        ]);

        $event = Event::where('organizer_id', Auth::id())->findOrFail($validated['event_id']);
        $file = $request->file('file');
        $path = $file->store('documentations', 'public');

        $doc = Documentation::create([
            'event_id' => $event->id,
            'uploaded_by' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPLOAD_DOCUMENTATION',
            'description' => "Panitia mengunggah dokumentasi \"{$doc->title}\" untuk event \"{$event->title}\".",
            'entity_type' => 'Documentation',
            'entity_id' => $doc->id,
        ]);

        return back()->with('success', 'Dokumentasi acara berhasil diunggah.');
    }

    // --- LAPORAN TIKET & PEMBAYARAN + LPJ ---
    public function paymentReport(): View
    {
        $user = Auth::user();
        $events = Event::where('organizer_id', $user->id)->latest()->get();
        $eventIds = $events->pluck('id');

        $transactions = Registration::with(['event', 'user'])
            ->whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();

        $totalGross = $transactions->sum(fn ($t) => ($t->amount_paid ?? 0) + ($t->discount_amount ?? 0));
        $totalDiscount = $transactions->sum('discount_amount');
        $totalNet = $transactions->sum('amount_paid');

        $reports = ActivityReport::with('event')
            ->where('organizer_id', $user->id)
            ->latest()
            ->get();

        return view('organizer.reports', compact(
            'events',
            'reports',
            'transactions',
            'totalGross',
            'totalDiscount',
            'totalNet'
        ));
    }

    public function reports(): View
    {
        return $this->paymentReport();
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'title' => ['required', 'string', 'max:255'],
            'participant_count' => ['required', 'integer', 'min:0'],
            'report_content' => ['required', 'string'],
            'report_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $event = Event::where('organizer_id', Auth::id())->findOrFail($validated['event_id']);

        $filePath = null;
        if ($request->hasFile('report_file')) {
            $filePath = $request->file('report_file')->store('reports', 'public');
        }

        $report = ActivityReport::updateOrCreate(
            ['event_id' => $event->id],
            [
                'organizer_id' => Auth::id(),
                'title' => $validated['title'],
                'participant_count' => $validated['participant_count'],
                'report_content' => $validated['report_content'],
                'report_file' => $filePath ?? ActivityReport::where('event_id', $event->id)->value('report_file'),
                'status' => 'submitted',
            ]
        );

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'SUBMIT_REPORT',
            'description' => "Panitia mengirimkan laporan kegiatan \"{$report->title}\" ke Administrator.",
            'entity_type' => 'ActivityReport',
            'entity_id' => $report->id,
        ]);

        return back()->with('success', 'Laporan pertanggungjawaban (LPJ) berhasil dikirim ke Administrator.');
    }
}