@php($socialLink = $socialLink ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="platform" class="mb-1.5 block text-sm font-semibold text-slate-800">Plataforma</label>
                <select id="platform" name="platform" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp', 'otra' => 'Otra'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('platform', $socialLink?->platform ?? 'facebook') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('platform')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="label" class="mb-1.5 block text-sm font-semibold text-slate-800">Etiqueta visible</label>
                <input id="label" name="label" type="text" value="{{ old('label', $socialLink?->label) }}" maxlength="80" placeholder="Instagram del campus" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('label')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="url" class="mb-1.5 block text-sm font-semibold text-slate-800">URL</label>
                <input id="url" name="url" type="url" value="{{ old('url', $socialLink?->url) }}" required maxlength="500" placeholder="https://..." class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('url')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-slate-800">Orden</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $socialLink?->sort_order ?? 0) }}" min="0" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('sort_order')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $socialLink?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="is_active" class="text-sm font-semibold text-slate-800">Activa</label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.social-links.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
