@php($activity = $activity ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-800">Título</label>
                <input id="title" name="title" type="text" value="{{ old('title', $activity?->title) }}" required maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('title')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-800">Descripción pública</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('description', $activity?->description) }}</textarea>
                @error('description')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image_url" class="mb-1.5 block text-sm font-semibold text-slate-800">URL de imagen (externa)</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $activity?->image_url) }}" maxlength="500" placeholder="https://..." class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                <p class="mt-1 text-xs text-slate-500">Enlace de Instagram, Facebook o YouTube; esta imagen no se guarda en el servidor.</p>
                @error('image_url')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="type" class="mb-1.5 block text-sm font-semibold text-slate-800">Tipo</label>
                <select id="type" name="type" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="actividad" @selected(old('type', $activity?->type ?? 'actividad') === 'actividad')>Actividad</option>
                    <option value="curso" @selected(old('type', $activity?->type ?? 'actividad') === 'curso')>Curso</option>
                </select>
                @error('type')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-slate-800">Orden en el listado</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $activity?->sort_order ?? 0) }}" min="0" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('sort_order')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-wrap gap-6 md:col-span-2">
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $activity?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <label for="is_active" class="text-sm font-semibold text-slate-800">Activa</label>
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_featured_home" value="0">
                    <input id="is_featured_home" name="is_featured_home" type="checkbox" value="1" @checked(old('is_featured_home', $activity?->is_featured_home ?? false)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <label for="is_featured_home" class="text-sm font-semibold text-slate-800">Destacada en la home</label>
                </div>
                <div class="flex items-center gap-2">
                    <label for="home_order" class="text-sm font-semibold text-slate-800">Orden en home</label>
                    <input id="home_order" name="home_order" type="number" value="{{ old('home_order', $activity?->home_order) }}" min="1" max="4" class="w-20 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                </div>
            </div>
            @error('is_featured_home')<p class="text-sm font-medium text-red-700 md:col-span-2">{{ $message }}</p>@enderror
            @error('home_order')<p class="text-sm font-medium text-red-700 md:col-span-2">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Curso</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Datos opcionales del curso</h2>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="starts_at" class="mb-1.5 block text-sm font-semibold text-slate-800">Fecha y hora de inicio</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $activity?->starts_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('starts_at')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="schedule" class="mb-1.5 block text-sm font-semibold text-slate-800">Horario</label>
                <input id="schedule" name="schedule" type="text" value="{{ old('schedule', $activity?->schedule) }}" maxlength="120" placeholder="Sábado 10:00" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('schedule')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="location" class="mb-1.5 block text-sm font-semibold text-slate-800">Lugar</label>
                <input id="location" name="location" type="text" value="{{ old('location', $activity?->location) }}" maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('location')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="capacity" class="mb-1.5 block text-sm font-semibold text-slate-800">Cupo</label>
                <input id="capacity" name="capacity" type="number" value="{{ old('capacity', $activity?->capacity) }}" min="1" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('capacity')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="price" class="mb-1.5 block text-sm font-semibold text-slate-800">Precio (opcional)</label>
                <input id="price" name="price" type="number" value="{{ old('price', $activity?->price) }}" min="0" step="0.01" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('price')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="registration_open" value="0">
                <input id="registration_open" name="registration_open" type="checkbox" value="1" @checked(old('registration_open', $activity?->registration_open ?? false)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="registration_open" class="text-sm font-semibold text-slate-800">Inscripción abierta</label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.activities.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
