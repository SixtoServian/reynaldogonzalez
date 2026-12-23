@extends('layouts.campus')

@section('title', 'Club Independencia Star · Campus de Vóley Reynaldo González')
@section('meta_description', 'Club Independencia Star: agenda, actualidad, equipos y estadísticas del club de vóley del campus.')
@section('nav_label', 'Secciones del Club Independencia Star')

@section('nav')
    <a href="{{ route('home') }}">Campus</a>
    <a href="#inicio" class="is-active" aria-current="page">Inicio</a>
    <a href="#agenda">Agenda</a>
    <a href="#actualidad">Actualidad</a>
    <a href="#equipos">Equipos</a>
    <a href="#estadisticas">Estadísticas</a>
    <a href="#unirse">Inscribirme</a>
    <a href="#contacto">Contacto</a>
@endsection

@section('content')
    <section class="hero" id="inicio">
        <div class="hero-clip" aria-hidden="true">
            <div class="hero-bg" @if ($hero?->cisBackground) style="background-image:url('{{ $hero->cisBackground->url() }}');background-size:cover;background-position:center;" @endif></div>
            <div class="hero-word">INDEPENDENCIA</div>
        </div>

        <div class="hero-inner">
            <div class="hero-copy">
                <p class="hero-kicker"><i aria-hidden="true"></i> Formosa · Argentina</p>
                <h1>Club<br><em>Independencia Star</em></h1>
                <p class="lead">
                    El club de vóley competitivo del Campus de Vóley Reynaldo González.
                    Agenda, actualidad, equipos y estadísticas en un solo lugar.
                </p>
            </div>

            @if ($hero?->cisLogo || $hero?->cisShield)
                <figure class="hero-logo">
                    @if ($hero?->cisLogo)
                        <img src="{{ $hero->cisLogo->url() }}" alt="Logo del Club Independencia Star" width="320" height="320">
                    @else
                        <img src="{{ $hero->cisShield->url() }}" alt="Escudo del Club Independencia Star" width="320" height="320">
                    @endif
                </figure>
            @endif
        </div>
    </section>

    <div class="campus-body" id="contenido" @if ($advertisements->isEmpty()) style="grid-template-columns:minmax(0,1fr)" @endif>
        <x-advertisements :advertisements="$advertisements" />

        <div class="campus-main">
            <section class="content-block" id="agenda">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Agenda</p>
                        <h2>Próximos partidos</h2>
                        <p>Los próximos compromisos del club, ordenados por fecha.</p>
                    </div>
                </div>

                @if ($matches->isNotEmpty())
                    <div class="cis-match-grid">
                        @foreach ($matches as $match)
                            <article class="cis-match">
                                <p class="cis-match-date">{{ $match->played_at->locale('es')->translatedFormat('D d/m · H:i') }}</p>
                                <h3>{{ $match->team->name }} vs {{ $match->opponent }}</h3>
                                <p class="cis-match-meta">
                                    {{ $match->location ?: 'Lugar a confirmar' }}
                                    @if ($match->tournament)
                                        · {{ $match->tournament->name }}
                                    @endif
                                </p>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="cis-empty">No hay partidos programados por el momento.</p>
                @endif
            </section>

            <section class="content-block" id="actualidad">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Actualidad</p>
                        <h2>Últimas del club</h2>
                        <p>Publicaciones y novedades del Club Independencia Star.</p>
                    </div>
                </div>

                @if ($posts->isNotEmpty())
                    <div class="cis-post-grid">
                        @foreach ($posts as $post)
                            @php
                                $providerLabel = [
                                    'instagram' => 'Instagram',
                                    'facebook' => 'Facebook',
                                    'youtube' => 'YouTube',
                                ][$post->provider] ?? ucfirst($post->provider);
                            @endphp

                            <article class="cis-post">
                                <p class="cis-post-meta">
                                    {{ $providerLabel }} · {{ $post->published_at->locale('es')->translatedFormat('d/m/Y') }}
                                </p>
                                <h3>{{ $post->title }}</h3>
                                @if ($post->body)
                                    <p class="cis-post-body">{{ \Illuminate\Support\Str::limit($post->body, 180) }}</p>
                                @endif
                                <a class="cis-post-link" href="{{ $post->external_url }}" target="_blank" rel="noopener noreferrer">Ver publicación original →</a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="cis-empty">Todavía no hay novedades publicadas.</p>
                @endif
            </section>

            <section class="content-block" id="equipos">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Equipos</p>
                        <h2>Equipos del club</h2>
                        <p>Categorías formativas y primera división del Club Independencia Star.</p>
                    </div>
                </div>

                @if ($teams->isNotEmpty())
                    <div class="gal-grid">
                        @foreach ($teams as $team)
                            <article class="gal-card">
                                <div class="gal-media">
                                    @if ($team->photo_url)
                                        <img src="{{ $team->photo_url }}" alt="{{ $team->name }}" loading="lazy">
                                    @else
                                        <span class="gal-word">CIS</span>
                                    @endif
                                </div>
                                <span class="gal-name">{{ $team->name }}</span>
                                <span class="gal-sub">Equipo</span>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="cis-empty">Todavía no hay equipos publicados.</p>
                @endif
            </section>

            <section class="content-block" id="estadisticas">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Estadísticas</p>
                        <h2>Estadísticas del club</h2>
                        <p>Partidos jugados, ganados y perdidos por equipo.</p>
                    </div>
                </div>

                @if ($teams->isNotEmpty())
                    <div class="cis-table-wrap">
                        <table class="cis-stats-table">
                            <thead>
                                <tr>
                                    <th>Equipo</th>
                                    <th>PJ</th>
                                    <th>PG</th>
                                    <th>PP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teams as $team)
                                    <tr>
                                        <td>{{ $team->name }}</td>
                                        <td>{{ $team->played_matches_count }}</td>
                                        <td>{{ $team->won_matches_count }}</td>
                                        <td>{{ $team->lost_matches_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="cis-empty">Todavía no hay estadísticas disponibles.</p>
                @endif
            </section>

            <section class="content-block" id="unirse">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Inscribirme</p>
                        <h2>Unirse al club</h2>
                        <p>La inscripción al Club Independencia Star se realiza de forma presencial.</p>
                    </div>
                </div>

                <p>
                    No hay un formulario de inscripción en línea. Escribinos o acercate al campus para coordinar
                    la inscripción y conocer los requisitos de cada categoría.
                </p>

                @if ($contact)
                    <ul class="contact-list" style="margin-top:22px">
                        @if ($contact->whatsappUrl())
                            <li>
                                <span class="lbl">WhatsApp</span>
                                <a class="val" href="{{ $contact->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">{{ $contact->whatsapp }}</a>
                            </li>
                        @endif
                        @if ($contact->phoneUrl() && $contact->phone !== $contact->whatsapp)
                            <li>
                                <span class="lbl">Teléfono</span>
                                <a class="val" href="{{ $contact->phoneUrl() }}">{{ $contact->phone }}</a>
                            </li>
                        @endif
                    </ul>
                @endif
            </section>

            <section class="content-block" id="contacto">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Contacto</p>
                        <h2>Contacto del club</h2>
                        <p>Datos para comunicarte con el campus y el Club Independencia Star.</p>
                    </div>
                </div>

                @if ($contact)
                    <div class="contact-panel" @if (! $contact->logo) style="grid-template-columns:minmax(0,1fr)" @endif>
                        <ul class="contact-list">
                            @if ($contact->email)
                                <li>
                                    <span class="lbl">Correo electrónico</span>
                                    <a class="val" href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                </li>
                            @endif
                            @if ($contact->address)
                                <li>
                                    <span class="lbl">Dirección</span>
                                    <span class="val">{{ $contact->address }}</span>
                                </li>
                            @endif
                            @if ($contact->hours)
                                <li>
                                    <span class="lbl">Horario</span>
                                    <span class="val">{{ $contact->hours }}</span>
                                </li>
                            @endif
                            @if ($socialLinks->isNotEmpty())
                                <li>
                                    <span class="lbl">Redes sociales</span>
                                    <span class="contact-social">
                                        @foreach ($socialLinks as $socialLink)
                                            <a href="{{ $socialLink->url }}" aria-label="{{ $socialLink->label ?: ucfirst($socialLink->platform) }}" target="_blank" rel="noopener noreferrer">
                                                <x-social-icon :platform="$socialLink->platform" />
                                            </a>
                                        @endforeach
                                    </span>
                                </li>
                            @endif
                        </ul>

                        @if ($contact->logo)
                            <div class="contact-crest">
                                <figure class="crest-fig">
                                    <img src="{{ $contact->logo->url() }}" alt="Logo del Campus de Vóley Reynaldo González" width="170" height="170">
                                </figure>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="cis-empty">Los datos de contacto se van a publicar próximamente.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
