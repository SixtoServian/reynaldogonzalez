<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HeroSetting;
use App\Models\SocialLink;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $hero = HeroSetting::query()
            ->with(['campusLogo', 'campusBackground'])
            ->first();

        $socialLinks = SocialLink::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $events = Event::query()
            ->active()
            ->orderBy('starts_at')
            ->orderBy('id')
            ->get();

        return view('events.index', compact('hero', 'socialLinks', 'events'));
    }
}
