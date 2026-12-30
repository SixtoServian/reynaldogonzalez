@php($advertisement = $advertisement ?? null)

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-800">Título / nombre del sponsor</label>
                <input id="title" name="title" type="text" value="{{ old('title', $advertisement?->title) }}" required maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('title')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="link_url" class="mb-1.5 block text-sm font-semibold text-slate-800">Enlace</label>
                <input id="link_url" name="link_url" type="url" value="{{ old('link_url', $advertisement?->link_url) }}" required maxlength="500" placeholder="https://..." class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                <p class="mt-1 text-xs text-slate-500">Se abre en una pestaña nueva.</p>
                @error('link_url')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="image" class="mb-1.5 block text-sm font-semibold text-slate-800">Imagen</label>
                @if ($advertisement?->media)
                    <div class="mb-4">
                        <p class="mb-2 text-xs font-semibold text-slate-500">Imagen actual</p>
                        <img src="{{ $advertisement->media->url() }}" alt="{{ $advertisement->title }}" class="h-40 w-40 rounded-xl object-cover">
                    </div>
                @endif
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @required(! $advertisement) class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                <p class="mt-1 text-xs text-slate-500">JPG, PNG o WebP; máximo 2 MB. La imagen se re-encodea a WebP.</p>
                @error('image')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="starts_at" class="mb-1.5 block text-sm font-semibold text-slate-800">Desde (opcional)</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $advertisement?->starts_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('starts_at')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="ends_at" class="mb-1.5 block text-sm font-semibold text-slate-800">Hasta (opcional)</label>
                <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $advertisement?->ends_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('ends_at')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-slate-800">Orden</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $advertisement?->sort_order ?? 0) }}" min="0" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('sort_order')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $advertisement?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="is_active" class="text-sm font-semibold text-slate-800">Activa</label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.advertisements.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
