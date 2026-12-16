<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    public function home()
    {
        $sliderEvents = Event::with(['category', 'venue', 'organizer'])
            ->whereIn('status', ['published', 'ongoing'])
            ->orderBy('event_date')
            ->take(5)
            ->get();

        if ($sliderEvents->isEmpty()) {
            $sliderEvents = Event::with(['category', 'venue', 'organizer'])
                ->latest()
                ->take(5)
                ->get();
        }

        $featuredEvents = Event::with(['category', 'venue', 'organizer'])
            ->whereIn('status', ['published', 'ongoing'])
            ->latest()
            ->get();

        if ($featuredEvents->isEmpty()) {
            $featuredEvents = Event::with(['category', 'venue', 'organizer'])->latest()->get();
        }

        $categories = Category::all();
        $venues = Venue::all();

        return view('public.home', compact('sliderEvents', 'featuredEvents', 'categories', 'venues'));
    }

    public function index(Request $request)
    {
        $query = Event::with(['category', 'venue', 'organizer'])
            ->whereIn('status', ['published', 'ongoing']);

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('title', 'like', "%{$kw}%")
                  ->orWhere('description', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('venue')) {
            $query->where('venue_id', $request->venue);
        }

        if ($request->filled('category')) {
            $cat = $request->category;
            $query->whereHas('category', function ($q) use ($cat) {
                $q->where('slug', $cat)->orWhere('id', $cat);
            });
        }

        $events = $query->latest()->get();
        $categories = Category::all();
        $venues = Venue::all();

        return view('events.index', compact('events', 'categories', 'venues'));
    }

    public function show($slug)
    {
        $event = Event::with(['category', 'venue', 'organizer'])
            ->where('slug', $slug)
            ->firstOrFail();

        $existingRegistration = null;
        if (auth()->check()) {
            $existingRegistration = \App\Models\Registration::where('event_id', $event->id)
                ->where('user_id', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->first();
        }

        $isRegistered = $existingRegistration && $existingRegistration->status !== 'cancelled';

        return view('events.show', compact('event', 'existingRegistration', 'isRegistered'));
    }
}