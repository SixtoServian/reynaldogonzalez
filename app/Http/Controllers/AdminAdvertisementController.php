<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\AdvertisementRequest;
use App\Models\Advertisement;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class AdminAdvertisementController extends Controller
{
    public function __construct(private MediaService $mediaService) {}

    public function index(): View
    {
        $advertisements = Advertisement::query()
            ->with('media')
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.advertisements.index', compact('advertisements'));
    }

    public function create(): View
    {
        return view('admin.advertisements.create');
    }

    public function store(AdvertisementRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['media_id'] = $this->storeImage($request, $request->string('title')->toString());
        $data['created_by'] = $request->user()?->id;

        Advertisement::query()->create($data);

        return redirect()
            ->route('admin.advertisements.index')
            ->with('status', 'La publicidad se creó correctamente.');
    }

    public function edit(Advertisement $advertisement): View
    {
        $advertisement->load('media');

        return view('admin.advertisements.edit', compact('advertisement'));
    }

    public function update(AdvertisementRequest $request, Advertisement $advertisement): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['media_id'] = $this->storeImage($request, $request->string('title')->toString());
        }

        $data['updated_by'] = $request->user()?->id;

        $advertisement->update($data);

        return redirect()
            ->route('admin.advertisements.index')
            ->with('status', 'La publicidad se actualizó correctamente.');
    }

    public function toggleStatus(Request $request, Advertisement $advertisement): RedirectResponse
    {
        $advertisement->forceFill([
            'is_active' => ! $advertisement->is_active,
            'updated_by' => $request->user()?->id,
        ])->save();

        return back()->with('status', $advertisement->is_active ? 'La publicidad se reactivó.' : 'La publicidad se dio de baja.');
    }

    private function storeImage(AdvertisementRequest $request, string $title): int
    {
        return $this->mediaService->storeImage(
            $request->file('image'),
            'ads',
            $title,
            $request->user()?->id,
            (int) config('media.images.ad_banner.output_max_dimension'),
        )->id;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(AdvertisementRequest $request): array
    {
        $data = Arr::except($request->validated(), ['image']);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
