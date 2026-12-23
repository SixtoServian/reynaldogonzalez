<?php

namespace App\Http\Controllers;

use App\Models\HeroSetting;
use App\Models\SocialLink;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(): View
    {
        $hero = HeroSetting::query()
            ->with(['campusLogo', 'campusBackground', 'cisLogo', 'cisShield', 'cisBackground'])
            ->first();

        $socialLinks = SocialLink::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('club.placeholder', compact('hero', 'socialLinks'));
    }
}
