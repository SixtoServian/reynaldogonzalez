@extends('layouts.admin')

@section('title', 'Hero del campus y del CIS')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Imágenes</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Hero del campus y del CIS</h1>
        <p class="mt-3 max-w-2xl text-slate-600">
            Los fondos recomendados son de 2400×1600 y hasta 5 MB; los logos y el escudo, de 800×800 y hasta 2 MB.
            Las imágenes se re-encodean a WebP al subirlas.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.hero.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Campus</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Franja principal del campus</h2>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <label for="campus_hero_logo" class="mb-1.5 block text-sm font-semibold text-slate-800">Logo del campus</label>
                    @if ($hero?->campusLogo)
                        <img src="{{ $hero->campusLogo->url() }}" alt="Logo actual del campus" class="mb-3 h-28 w-28 rounded-xl object-contain">
                    @endif
                    <input id="campus_hero_logo" name="campus_hero_logo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    @error('campus_hero_logo')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="campus_hero_background" class="mb-1.5 block text-sm font-semibold text-slate-800">Fondo del hero</label>
                    @if ($hero?->campusBackground)
                        <img src="{{ $hero->campusBackground->url() }}" alt="Fondo actual del hero del campus" class="mb-3 h-28 w-full rounded-xl object-cover">
                    @endif
                    <input id="campus_hero_background" name="campus_hero_background" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    @error('campus_hero_background')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">CIS</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Franja principal del Club Independencia Star</h2>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <label for="cis_hero_logo" class="mb-1.5 block text-sm font-semibold text-slate-800">Logo del CIS</label>
                    @if ($hero?->cisLogo)
                        <img src="{{ $hero->cisLogo->url() }}" alt="Logo actual del CIS" class="mb-3 h-28 w-28 rounded-xl object-contain">
                    @endif
                    <input id="cis_hero_logo" name="cis_hero_logo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    @error('cis_hero_logo')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="cis_hero_shield" class="mb-1.5 block text-sm font-semibold text-slate-800">Escudo del CIS</label>
                    @if ($hero?->cisShield)
                        <img src="{{ $hero->cisShield->url() }}" alt="Escudo actual del CIS" class="mb-3 h-28 w-28 rounded-xl object-contain">
                    @endif
                    <input id="cis_hero_shield" name="cis_hero_shield" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    @error('cis_hero_shield')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="cis_hero_background" class="mb-1.5 block text-sm font-semibold text-slate-800">Fondo del hero del CIS</label>
                    @if ($hero?->cisBackground)
                        <img src="{{ $hero->cisBackground->url() }}" alt="Fondo actual del hero del CIS" class="mb-3 h-36 w-full rounded-xl object-cover">
                    @endif
                    <input id="cis_hero_background" name="cis_hero_background" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    @error('cis_hero_background')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">Guardar imágenes</button>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Volver al panel</a>
        </div>
    </form>
@endsection
