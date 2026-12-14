<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function home(Request $request): View|JsonResponse
    {
        $categories = Category::where('status', 'active')
            ->withCount(['events' => function ($query) {$query->whereIn('status', ['published', 'ongoing']);
            }])
            ->get();

        $venues = Venue::where('status', 'available')->get();

        $featuredQuery = Event::with(['category', 'venue', 'organizer'])
            ->whereIn('status', ['published', 'ongoing'])
            ->orderBy('event_date', 'asc');

        if ($request->filled('keyword')) {
            $kw =$request->keyword;
            $featuredQuery->where(function ($q) use ($kw) {
                $q->where('title', 'like', "\%{$kw}%")
                  ->orWhere('description', 'like', "%{$kw}%")
                  ->orWhereHas('organizer', fn ($org) =>$org->where('organization', 'like', "%{$kw}\%")->orWhere('name', 'like', "\%{$kw}%"));
            });
        }

        if ($request->filled('venue') &&$request->venue !== 'all') {
            $featuredQuery->where('venue_id',$request->venue);
        }

        if ($request->filled('category') &&$request->category !== 'all') {
            $featuredQuery->whereHas('category', fn ($cat) => $cat->where('slug',$request->category));
        }

        $featuredEvents =$featuredQuery->take(6)->get();

        if ($request->ajax()) {
            $html = view('events.partials.featured-cards', ['events' =>$featuredEvents])->render();
            return response()->json([
                'html' => $html,
                'count' => $featuredEvents->count(),
            ]);
        }

        $popularEvents = Event::with(['category', 'venue', 'organizer'])
            ->whereIn('status', ['published', 'ongoing', 'completed'])
            ->orderByDesc('registration_count')
            ->take(3)
            ->get();

        $galleryDocs = Documentation::with('event')
            ->whereIn('file_type', ['jpg', 'jpeg', 'png', 'webp'])
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'events_count' => Event::whereIn('status', ['published', 'ongoing', 'completed'])->count(),
            'students_count' => User::where('role', 'mahasiswa')->count(),
            'organizers_count' => User::where('role', 'panitia')->count(),
            'venues_count' => Venue::where('status', 'available')->count(),
        ];

        return view('welcome', compact('categories', 'venues', 'featuredEvents', 'popularEvents', 'galleryDocs', 'stats'));
    }

    public function index(Request $request): View|JsonResponse
    {
        $categories = Category::where('status', 'active')->get();$venues = Venue::where('status', 'available')->get();

        $query = Event::with(['category', 'venue', 'organizer'])
            ->whereIn('status', ['published', 'ongoing'])
            ->orderBy('event_date', 'asc');

        if ($request->filled('keyword')) {
            $kw =$request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('title', 'like', "\%{$kw}%")
                  ->orWhere('description', 'like', "%{$kw}%")
                  ->orWhereHas('organizer', fn ($org) =>$org->where('organization', 'like', "%{$kw}\%")->orWhere('name', 'like', "\%{$kw}%"));
            });
        }

        if ($request->filled('venue') &&$request->venue !== 'all') {
            $query->where('venue_id',$request->venue);
        }

        if ($request->filled('category') &&$request->category !== 'all') {
            $query->whereHas('category', fn ($cat) => $cat->where('slug',$request->category));
        }

        $events =$query->get();

        if ($request->ajax()) {$html = view('events.partials.event-cards', compact('events'))->render();
            return response()->json([
                'html' => $html,
                'count' => $events->count(),
            ]);
        }

        return view('events.index', compact('events', 'categories', 'venues'));
    }

    public function show(string $slug): View
    {
        $event = Event::with(['category', 'venue', 'organizer', 'documentations'])
            ->where('slug', $slug)
            ->firstOrFail();

        $existingRegistration = null;
        if (Auth::check()) {
            $existingRegistration = Registration::where('event_id',$event->id)
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('events.show', compact('event', 'existingRegistration'));
    }
}