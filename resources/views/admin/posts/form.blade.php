@php($post = $post ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-800">Título</label>
                <input id="title" name="title" type="text" value="{{ old('title', $post?->title) }}" required maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('title')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="provider" class="mb-1.5 block text-sm font-semibold text-slate-800">Tipo / red</label>
                <select id="provider" name="provider" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('provider', $post?->provider ?? 'instagram') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('provider')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="published_at" class="mb-1.5 block text-sm font-semibold text-slate-800">Fecha de publicación</label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\\TH:i')) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('published_at')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="external_url" class="mb-1.5 block text-sm font-semibold text-slate-800">URL original</label>
                <input id="external_url" name="external_url" type="url" value="{{ old('external_url', $post?->external_url) }}" required maxlength="500" placeholder="https://..." class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('external_url')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="embed_url" class="mb-1.5 block text-sm font-semibold text-slate-800">URL de embed (opcional)</label>
                <input id="embed_url" name="embed_url" type="url" value="{{ old('embed_url', $post?->embed_url) }}" maxlength="500" placeholder="https://..." class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                <p class="mt-1 text-xs text-slate-500">Guardado para uso futuro; por ahora la publicación se muestra con enlace a la red original.</p>
                @error('embed_url')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="body" class="mb-1.5 block text-sm font-semibold text-slate-800">Texto / resumen</label>
                <textarea id="body" name="body" rows="5" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('body', $post?->body) }}</textarea>
                @error('body')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $post?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="is_active" class="text-sm font-semibold text-slate-800">Publicada</label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
