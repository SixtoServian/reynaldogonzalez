@extends('layouts.campus')

@section('title', 'Eventos · Campus de Vóley Reynaldo González')
@section('meta_description', 'Eventos del Campus de Vóley Reynaldo González: torneos, clínicas, capacitaciones y encuentros.')

@section('content')
    <x-page-hero word="EVENTOS" title="Eventos" :hero="$hero" />

    <div class="wrap" id="contenido">
        <section class="content-block">
            <div class="sec-head">
                <div>
                    <p class="sec-kicker">Agenda</p>
                    <h2>Eventos del campus</h2>
                    <p>Torneos, clínicas y encuentros de la comunidad del campus.</p>
                </div>
                <a class="sec-link" href="{{ route('home') }}#contacto">Consultar por inscripciones →</a>
            </div>

            @if ($events->isNotEmpty())
                <div class="gal-grid">
                    @foreach ($events as $event)
                        <article class="gal-card">
                            <div class="gal-media">
                                @if ($event->image_url)
                                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}" loading="lazy">
                                @else
                                    <span class="gal-word">EVENTO</span>
                                @endif
                            </div>
                            <span class="gal-name">{{ $event->title }}</span>
                            <span class="gal-sub">
                                {{ $event->starts_at->locale('es')->translatedFormat('d/m/Y · H:i') }}
                                @if ($event->starts_at->isPast())
                                    · Finalizado
                                @endif
                            </span>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-center text-sm text-slate-500">Todavía no hay eventos publicados.</p>
            @endif
        </section>
    </div>
@endsection
