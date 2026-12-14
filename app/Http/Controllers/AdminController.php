<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ActivityReport;
use App\Models\Category;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\Proposal;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'mahasiswa_count' => User::where('role', 'mahasiswa')->count(),
            'panitia_count' => User::where('role', 'panitia')->count(),
            'admin_count' => User::where('role', 'admin')->count(),
            'pending_proposals' => Proposal::where('status', 'pending')->count(),
            'total_events' => Event::count(),
            'published_events' => Event::where('status', 'published')->count(),
            'total_registrations' => Registration::where('status', '!=', 'cancelled')->count(),
            'venues_count' => Venue::where('status', 'available')->count(),
            'categories_count' => Category::where('status', 'active')->count(),
        ];

        $pendingProposals = Proposal::with(['organizer', 'category', 'venue'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingProposals', 'recentLogs'));
    }

    // --- USERS MANAGEMENT ---
    public function users(Request $request): View
    {
        $query = User::latest();

        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('nim', 'like', "%{$kw}%");
            });
        }

        $users = $query->get();

        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:mahasiswa,panitia,admin'],
            'organization' => ['nullable', 'string', 'max:255'],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
        }

        $user->update([
            'role' => $validated['role'],
            'organization' => $validated['organization'] ?? $user->organization,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_USER_ROLE',
            'description' => "Admin mengubah peran {$user->name} menjadi {$validated['role']}.",
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);

        return back()->with('success', "Peran pengguna {$user->name} berhasil diperbarui menjadi " . strtoupper($validated['role']) . ".");
    }

    public function toggleUserStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'TOGGLE_USER_STATUS',
            'description' => "Admin mengubah status akun {$user->name} menjadi {$newStatus}.",
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);

        return back()->with('success', "Status akun {$user->name} diubah menjadi {$newStatus}.");
    }

    // --- CATEGORIES MANAGEMENT ---
    public function categories(): View
    {
        $categories = Category::withCount('events')->latest()->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . strtolower(Str::random(3)),
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_CATEGORY',
            'description' => "Admin menambahkan kategori baru: \"{$category->name}\".",
            'entity_type' => 'Category',
            'entity_id' => $category->id,
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $category->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_CATEGORY',
            'description' => "Admin memperbarui kategori \"{$category->name}\".",
            'entity_type' => 'Category',
            'entity_id' => $category->id,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    // --- VENUES MANAGEMENT ---
    public function venues(): View
    {
        $venues = Venue::withCount('events')->latest()->get();
        return view('admin.venues', compact('venues'));
    }

    public function storeVenue(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:available,unavailable'],
        ]);

        $venue = Venue::create($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_VENUE',
            'description' => "Admin menambahkan venue baru: \"{$venue->name}\" (Kapasitas {$venue->capacity}).",
            'entity_type' => 'Venue',
            'entity_id' => $venue->id,
        ]);

        return back()->with('success', 'Venue kampus berhasil ditambahkan.');
    }

    public function updateVenue(Request $request, Venue $venue): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:available,unavailable'],
        ]);

        $venue->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_VENUE',
            'description' => "Admin memperbarui data venue \"{$venue->name}\".",
            'entity_type' => 'Venue',
            'entity_id' => $venue->id,
        ]);

        return back()->with('success', 'Data venue berhasil diperbarui.');
    }

    // --- PROPOSALS APPROVAL ---
    public function proposals(Request $request): View
    {
        $query = Proposal::with(['organizer', 'category', 'venue', 'reviewer'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $proposals = $query->get();

        return view('admin.proposals', compact('proposals'));
    }

    public function reviewProposal(Request $request, Proposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $proposal->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? ($validated['status'] === 'approved' ? 'Disetujui oleh Administrator.' : 'Ditolak oleh Administrator.'),
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        $actionCode = $validated['status'] === 'approved' ? 'APPROVE_PROPOSAL' : 'REJECT_PROPOSAL';

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $actionCode,
            'description' => "Admin memutuskan {$validated['status']} pada proposal \"{$proposal->event_title}\".",
            'entity_type' => 'Proposal',
            'entity_id' => $proposal->id,
        ]);

        return back()->with('success', "Proposal \"{$proposal->event_title}\" berhasil di-{$validated['status']}.");
    }

    // --- ALL EVENTS ---
    public function events(): View
    {
        $events = Event::with(['organizer', 'category', 'venue'])->latest()->get();
        return view('admin.events', compact('events'));
    }

    public function updateEventStatus(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,published,ongoing,completed,cancelled'],
        ]);

        $event->update(['status' => $validated['status']]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_EVENT_STATUS',
            'description' => "Admin mengubah status event \"{$event->title}\" menjadi {$validated['status']}.",
            'entity_type' => 'Event',
            'entity_id' => $event->id,
        ]);

        return back()->with('success', 'Status event berhasil diperbarui.');
    }

    // --- DOCUMENTATIONS ---
    public function documentations(): View
    {
        $documentations = Documentation::with(['event', 'uploader'])->latest()->get();
        return view('admin.documentations', compact('documentations'));
    }

    // --- REPORTS LPJ ---
    public function reports(): View
    {
        $reports = ActivityReport::with(['event', 'organizer', 'reviewer'])->latest()->get();
        return view('admin.reports', compact('reports'));
    }

    public function reviewReport(Request $request, ActivityReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,revision'],
        ]);

        $report->update([
            'status' => $validated['status'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'REVIEW_REPORT',
            'description' => "Admin mengubah status LPJ \"{$report->title}\" menjadi {$validated['status']}.",
            'entity_type' => 'ActivityReport',
            'entity_id' => $report->id,
        ]);

        return back()->with('success', "Status Laporan LPJ berhasil diperbarui menjadi " . strtoupper($validated['status']) . ".");
    }

    // --- SYSTEM LOGS ---
    public function logs(): View
    {
        $logs = ActivityLog::with('user')->latest()->take(100)->get();
        return view('admin.logs', compact('logs'));
    }
}