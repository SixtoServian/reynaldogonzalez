<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\HeroSetting;
use App\Models\SocialLink;
use Illuminate\View\View;

class ActivityController extends Controller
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

        $activities = Activity::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('activities.index', compact('hero', 'socialLinks', 'activities'));
    }
}
