@extends('layouts.campus')

@section('title', 'Actualidad del Club Independencia Star · Campus de Vóley Reynaldo González')
@section('meta_description', 'Publicaciones y novedades del Club Independencia Star en Instagram, Facebook y YouTube.')
@section('nav_label', 'Secciones del Club Independencia Star')

@section('nav')
    <x-club-nav active="actualidad" />
@endsection

@section('content')
    <x-page-hero
        word="ACTUALIDAD"
        title="Actualidad del club"
        kicker="Club Independencia Star"
        :hero="$hero"
        :background="$hero?->cisBackground"
    />

    <div class="campus-body" id="contenido" @if ($advertisements->isEmpty()) style="grid-template-columns:minmax(0,1fr)" @endif>
        <x-advertisements :advertisements="$advertisements" />

        <div class="campus-main">
            <section class="content-block">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Actualidad</p>
                        <h2>Últimas del club</h2>
                        <p>Publicaciones y novedades del Club Independencia Star, de la más reciente a la más antigua.</p>
                    </div>
                    <a class="sec-link" href="{{ route('club.index') }}">Volver al club →</a>
                </div>

                @if ($posts->isNotEmpty())
                    <div class="cis-post-grid">
                        @foreach ($posts as $post)
                            <x-post-card :post="$post" />
                        @endforeach
                    </div>

                    {{ $posts->links('pagination.club') }}
                @else
                    <p class="cis-empty">Todavía no hay novedades publicadas.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
