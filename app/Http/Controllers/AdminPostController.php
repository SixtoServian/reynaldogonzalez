<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->orderByDesc('is_active')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['created_by'] = $request->user()?->id;

        Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'La publicación se creó correctamente.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $this->payload($request);
        $data['updated_by'] = $request->user()?->id;

        $post->update($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'La publicación se actualizó correctamente.');
    }

    public function toggleStatus(Request $request, Post $post): RedirectResponse
    {
        $post->forceFill([
            'is_active' => ! $post->is_active,
            'updated_by' => $request->user()?->id,
        ])->save();

        return back()->with('status', $post->is_active ? 'La publicación se publicó.' : 'La publicación se despublicó.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PostRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
