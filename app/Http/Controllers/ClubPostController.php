<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\HeroSetting;
use App\Models\Post;
use App\Models\SocialLink;
use Illuminate\View\View;

class ClubPostController extends Controller
{
    public function index(): View
    {
        $hero = HeroSetting::query()
            ->with(['campusLogo', 'campusBackground', 'cisBackground'])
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

        $posts = Post::query()
            ->active()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('club.posts.index', compact(
            'hero',
            'socialLinks',
            'advertisements',
            'posts',
        ));
    }
}
