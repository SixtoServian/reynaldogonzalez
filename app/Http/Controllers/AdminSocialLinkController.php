<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\SocialLinkRequest;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSocialLinkController extends Controller
{
    public function index(): View
    {
        $socialLinks = SocialLink::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.social-links.index', compact('socialLinks'));
    }

    public function create(): View
    {
        return view('admin.social-links.create');
    }

    public function store(SocialLinkRequest $request): RedirectResponse
    {
        SocialLink::query()->create($this->payload($request));

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', 'La red social se agregó correctamente.');
    }

    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-links.edit', compact('socialLink'));
    }

    public function update(SocialLinkRequest $request, SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update($this->payload($request));

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', 'La red social se actualizó correctamente.');
    }

    public function toggleStatus(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update([
            'is_active' => ! $socialLink->is_active,
        ]);

        return back()->with('status', $socialLink->is_active ? 'La red social se reactivó.' : 'La red social se dio de baja.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(SocialLinkRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
