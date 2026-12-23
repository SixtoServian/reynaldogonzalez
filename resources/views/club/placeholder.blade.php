@extends('layouts.campus')

@section('title', 'Club Independencia Star')
@section('meta_description', 'Club Independencia Star, la sección competitiva del Campus de Vóley Reynaldo González.')

@section('content')
    <main class="campus-body" id="contenido" style="grid-template-columns:minmax(0,1fr)">
        <div class="campus-main">
            <section class="content-block">
                <div class="cis-band">
                    @if ($hero?->cisShield)
                        <img src="{{ $hero->cisShield->url() }}" alt="Escudo del Club Independencia Star" width="150" height="172">
                    @endif
                    <div>
                        <p class="sec-kicker">Dentro del campus</p>
                        <h2>Club Independencia Star</h2>
                        <p>
                            La página del club está en desarrollo. Desde acá se va a acceder a la agenda,
                            actualidad, equipos, estadísticas e información para inscribirse.
                        </p>
                        <div class="cis-actions">
                            <a class="btn btn-cis" href="{{ route('home') }}">Volver al campus</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection
