<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminEventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->orderByDesc('is_active')
            ->orderBy('starts_at')
            ->orderBy('id')
            ->get();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['created_by'] = $request->user()?->id;

        Event::query()->create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'El evento se creó correctamente.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $data = $this->payload($request);
        $data['updated_by'] = $request->user()?->id;

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'El evento se actualizó correctamente.');
    }

    public function toggleStatus(Request $request, Event $event): RedirectResponse
    {
        $event->forceFill([
            'is_active' => ! $event->is_active,
            'updated_by' => $request->user()?->id,
        ])->save();

        return back()->with('status', $event->is_active ? 'El evento se reactivó.' : 'El evento se dio de baja.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(EventRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
