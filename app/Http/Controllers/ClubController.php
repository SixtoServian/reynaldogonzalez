<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\ContactSetting;
use App\Models\HeroSetting;
use App\Models\MatchGame;
use App\Models\Post;
use App\Models\SocialLink;
use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(): View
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
            ->with(['logo'])
            ->first();

        $socialLinks = SocialLink::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $advertisements = Advertisement::query()
            ->active()
            ->currentlyValid()
            ->whereHas('media')
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $matches = MatchGame::query()
            ->upcoming()
            ->with(['team', 'tournament'])
            ->orderBy('played_at')
            ->orderBy('id')
            ->limit(4)
            ->get();

        $posts = Post::query()
            ->active()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $teams = Team::query()
            ->active()
            ->withCount([
                'matches as played_matches_count' => fn (Builder $query): Builder => $query->where('status', 'played'),
                'matches as won_matches_count' => fn (Builder $query): Builder => $query->where('status', 'played')->where('result', 'win'),
                'matches as lost_matches_count' => fn (Builder $query): Builder => $query->where('status', 'played')->where('result', 'loss'),
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('club.index', compact(
            'hero',
            'contact',
            'socialLinks',
            'advertisements',
            'matches',
            'posts',
            'teams',
        ));
    }
}
