@extends('layouts.campus')

@section('title', 'Actividades · Campus de Vóley Reynaldo González')
@section('meta_description', 'Actividades del Campus de Vóley Reynaldo González: escuelita, formativas, campus, clínicas y capacitación docente.')

@section('content')
    <x-page-hero word="ACTIVIDADES" title="Actividades" :hero="$hero" />

    <div class="wrap" id="contenido">
        <section class="content-block">
            <div class="sec-head">
                <div>
                    <p class="sec-kicker">Campus</p>
                    <h2>Actividades del campus</h2>
                    <p>Formación, entrenamiento, clínicas y capacitación docente.</p>
                </div>
                <a class="sec-link" href="{{ route('home') }}#contacto">Consultar por inscripciones →</a>
            </div>

            @if ($activities->isNotEmpty())
                <div class="gal-grid">
                    @foreach ($activities as $activity)
                        @php
                            $isCourse = $activity->type === 'curso';
                            $subtitle = $isCourse ? 'Curso' : 'Actividad';

                            if ($isCourse && $activity->starts_at) {
                                $subtitle .= ' · '.$activity->starts_at->locale('es')->translatedFormat('d/m/Y');
                            }

                            if ($isCourse && $activity->registration_open) {
                                $subtitle .= ' · Inscripción abierta';
                            }
                        @endphp

                        <article @class(['gal-card', 'gal-card--curso' => $isCourse]) id="actividad-{{ $activity->id }}">
                            <div class="gal-media">
                                @if ($activity->image_url)
                                    <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}" loading="lazy">
                                @else
                                    <span class="gal-word">{{ $isCourse ? 'CURSO' : 'VÓLEY' }}</span>
                                @endif
                            </div>
                            <span class="gal-name">{{ $activity->title }}</span>
                            <span class="gal-sub">{{ $subtitle }}</span>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-center text-sm text-slate-500">Todavía no hay actividades publicadas.</p>
            @endif
        </section>
    </div>
@endsection
