<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\ActivityRequest;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminActivityController extends Controller
{
    public function index(): View
    {
        $activities = Activity::query()
            ->orderByDesc('is_active')
            ->orderByDesc('is_featured_home')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.activities.index', compact('activities'));
    }

    public function create(): View
    {
        return view('admin.activities.create');
    }

    public function store(ActivityRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['created_by'] = $request->user()?->id;

        Activity::query()->create($data);

        return redirect()
            ->route('admin.activities.index')
            ->with('status', 'La actividad se creó correctamente.');
    }

    public function edit(Activity $activity): View
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(ActivityRequest $request, Activity $activity): RedirectResponse
    {
        $data = $this->payload($request);
        $data['updated_by'] = $request->user()?->id;

        $activity->update($data);

        return redirect()
            ->route('admin.activities.index')
            ->with('status', 'La actividad se actualizó correctamente.');
    }

    public function toggleStatus(Request $request, Activity $activity): RedirectResponse
    {
        if ($activity->is_active) {
            $activity->forceFill([
                'is_active' => false,
                'updated_by' => $request->user()?->id,
            ])->save();

            return back()->with('status', 'La actividad se dio de baja.');
        }

        if ($activity->is_featured_home) {
            $otherFeatured = Activity::query()
                ->where('is_active', true)
                ->where('is_featured_home', true)
                ->where('id', '!=', $activity->id);

            if ((clone $otherFeatured)->count() >= 4) {
                return back()->with('error', 'No hay lugar: ya hay cuatro actividades activas destacadas en la home.');
            }

            if ($activity->home_order !== null && (clone $otherFeatured)->where('home_order', $activity->home_order)->exists()) {
                return back()->with('error', 'No se puede reactivar: el orden en la home está ocupado por otra actividad.');
            }
        }

        $activity->forceFill([
            'is_active' => true,
            'updated_by' => $request->user()?->id,
        ])->save();

        return back()->with('status', 'La actividad se reactivó.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ActivityRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured_home'] = $request->boolean('is_featured_home');
        $data['registration_open'] = $request->boolean('registration_open');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if (! $data['is_featured_home']) {
            $data['home_order'] = null;
        }

        return $data;
    }
}
