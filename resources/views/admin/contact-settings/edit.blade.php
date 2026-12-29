@extends('layouts.admin')

@section('title', 'Contacto')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Contacto</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Informes e inscripciones</h1>
        <p class="mt-3 max-w-2xl text-slate-600">
            El logo del hero se edita en la sección Hero. Acá se administran los datos, la foto del dueño, el logo de contacto y el CV.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.contact.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Datos</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Datos de contacto</h2>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <label for="owner_name" class="mb-1.5 block text-sm font-semibold text-slate-800">Nombre del dueño</label>
                    <input id="owner_name" name="owner_name" type="text" value="{{ old('owner_name', $contact?->owner_name) }}" maxlength="120" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('owner_name')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-800">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $contact?->email) }}" maxlength="190" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('email')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-semibold text-slate-800">Teléfono</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $contact?->phone) }}" maxlength="50" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('phone')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="whatsapp" class="mb-1.5 block text-sm font-semibold text-slate-800">WhatsApp</label>
                    <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $contact?->whatsapp) }}" maxlength="50" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('whatsapp')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-slate-800">Dirección</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $contact?->address) }}" maxlength="255" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('address')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="hours" class="mb-1.5 block text-sm font-semibold text-slate-800">Horario de atención</label>
                    <input id="hours" name="hours" type="text" value="{{ old('hours', $contact?->hours) }}" maxlength="255" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('hours')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="observations" class="mb-1.5 block text-sm font-semibold text-slate-800">Observaciones para la inscripción</label>
                    <textarea id="observations" name="observations" rows="3" maxlength="1000" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('observations', $contact?->observations) }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Se muestra en la sección “Unirse al club” del CIS. Por ejemplo, si la inscripción es presencial o qué llevar.</p>
                    @error('observations')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Archivos</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Foto del dueño, logo y CV</h2>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <label for="owner_photo" class="mb-1.5 block text-sm font-semibold text-slate-800">Foto del dueño</label>
                    @if ($contact?->ownerPhoto)
                        <img src="{{ $contact->ownerPhoto->url() }}" alt="{{ $contact->owner_name ?: 'Foto actual del dueño' }}" class="mb-3 h-40 w-28 rounded-xl object-cover">
                    @endif
                    <input id="owner_photo" name="owner_photo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1 text-xs text-slate-500">Máximo 2 MB; se re-encodea a WebP.</p>
                    @error('owner_photo')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="logo" class="mb-1.5 block text-sm font-semibold text-slate-800">Logo de contacto</label>
                    @if ($contact?->logo)
                        <img src="{{ $contact->logo->url() }}" alt="Logo actual de contacto" class="mb-3 h-28 w-28 rounded-xl object-contain">
                    @endif
                    <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1 text-xs text-slate-500">Máximo 2 MB; se re-encodea a WebP.</p>
                    @error('logo')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="cv" class="mb-1.5 block text-sm font-semibold text-slate-800">CV en PDF</label>
                    @if ($contact?->cv)
                        <p class="mb-2 text-xs text-slate-500">
                            Actual:
                            <a href="{{ $contact->cv->url() }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-emerald-700 hover:underline">Abrir CV</a>
                        </p>
                    @endif
                    <input id="cv" name="cv" type="file" accept="application/pdf" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1 text-xs text-slate-500">Solo PDF; máximo 10 MB.</p>
                    @error('cv')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">Guardar contacto</button>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Volver al panel</a>
        </div>
    </form>
@endsection
