<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\Event;
use App\Models\HeroSetting;
use App\Models\SocialLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $hero = HeroSetting::query()
            ->with([
                'campusLogo',
                'campusBackground',
                'cisLogo',
                'cisShield',
                'cisBackground',
            ])
            ->first();

        $contact = ContactSetting::query()
            ->with(['ownerPhoto', 'logo', 'cv'])
            ->first();

        $socialLinks = SocialLink::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activities = Activity::query()
            ->active()
            ->featuredOnHome()
            ->orderBy('home_order')
            ->orderBy('id')
            ->limit(4)
            ->get();

        $events = Event::query()
            ->active()
            ->upcoming()
            ->orderBy('starts_at')
            ->orderBy('id')
            ->limit(4)
            ->get();

        $advertisements = Advertisement::query()
            ->active()
            ->currentlyValid()
            ->whereHas('media')
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('home', compact(
            'hero',
            'contact',
            'socialLinks',
            'activities',
            'events',
            'advertisements',
        ));
    }
}
