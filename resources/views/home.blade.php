@extends('layouts.campus')

@section('title', 'Campus de Vóley Reynaldo González — Formosa')
@section('meta_description', 'Campus de Vóley Reynaldo González, Formosa. Formación, competencia y capacitación. Dentro: Club Independencia Star.')

@section('content')
    <section class="hero" id="inicio">
        <div class="hero-clip" aria-hidden="true">
            <div class="hero-bg" @if ($hero?->campusBackground) style="background-image:url('{{ $hero->campusBackground->url() }}');background-size:cover;background-position:center;" @endif></div>
            <div class="hero-word">CAMPUS</div>
        </div>

        <div class="hero-inner">
            <div class="hero-copy">
                <p class="hero-kicker"><i aria-hidden="true"></i> Formosa · Argentina</p>
                <h1>Campus de Vóley<br><em>Reynaldo González</em></h1>
                <p class="lead">
                    Formación, competencia y capacitación. Un lugar para jugar, entrenar y enseñar vóley,
                    con el Club Independencia Star como corazón competitivo.
                </p>
            </div>

            @if ($hero?->campusLogo)
                <figure class="hero-logo">
                    <img src="{{ $hero->campusLogo->url() }}" alt="Campus de Vóley Reynaldo González" width="320" height="320">
                </figure>
            @endif
        </div>
    </section>

    <div class="campus-body" id="contenido" @if ($advertisements->isEmpty()) style="grid-template-columns:minmax(0,1fr)" @endif>
        @if ($advertisements->isNotEmpty())
            <aside class="lateral-caja" aria-label="Publicidades de sponsors">
                <p class="strip-title">Publicidad</p>

                @foreach ($advertisements as $advertisement)
                    <a class="lateral-item" href="{{ $advertisement->link_url ?: '#' }}" aria-label="{{ $advertisement->title }}, sponsor" @if ($advertisement->link_url) target="_blank" rel="noopener noreferrer" @endif>
                        <div class="lateral-arte" style="background-image:url('{{ $advertisement->media->url() }}');background-size:cover;background-position:center;"></div>
                        <div class="lateral-pie"><b>{{ $advertisement->title }}</b></div>
                    </a>
                @endforeach
            </aside>
        @endif

        <div class="campus-main">
            <section class="content-block" id="actividades">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Actividades</p>
                        <h2>Qué se hace en el campus</h2>
                        <p>Formación para jugadoras, capacitación para docentes y competencia federada.</p>
                    </div>
                    <a class="sec-link" href="{{ route('activities.index') }}">Ver todas las actividades →</a>
                </div>

                @if ($activities->isNotEmpty())
                    <div class="act-grid">
                        @foreach ($activities as $activity)
                            @php
                                $isCourse = $activity->type === 'curso';
                                $actionLabel = $isCourse
                                    ? ($activity->registration_open ? 'Anotarme →' : 'Consultar →')
                                    : 'Ver más →';
                                $actionUrl = $isCourse
                                    ? route('home').'#contacto'
                                    : route('activities.index').'#actividad-'.$activity->id;
                            @endphp

                            <a @class(['act-card', 'act-card--curso' => $isCourse]) href="{{ $actionUrl }}">
                                <div class="act-media">
                                    @if ($activity->image_url)
                                        <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}" loading="lazy">
                                    @else
                                        <span class="act-word">{{ $isCourse ? 'CURSO' : 'VÓLEY' }}</span>
                                    @endif
                                </div>
                                <div class="act-body">
                                    <p class="act-kicker">{{ $isCourse ? 'Curso' : 'Actividad' }}</p>
                                    <h3>{{ $activity->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($activity->description ?? '', 150) }}</p>
                                    <span class="act-link">{{ $actionLabel }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="content-block" id="eventos">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Agenda</p>
                        <h2>Eventos del campus</h2>
                        <p>Clínicas, torneos y encuentros. Se puede recorrer el carrusel con las flechas.</p>
                    </div>
                    @if ($events->isNotEmpty())
                        <div class="eventos-actions">
                            <a class="sec-link" href="{{ route('events.index') }}">Ver todos los eventos →</a>
                            <div class="carousel-nav">
                                <button type="button" class="carousel-btn" id="evPrev" aria-label="Evento anterior">←</button>
                                <button type="button" class="carousel-btn" id="evNext" aria-label="Evento siguiente">→</button>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($events->isNotEmpty())
                    <div class="eventos-track" id="eventosTrack" aria-label="Carrusel de eventos">
                        @foreach ($events as $event)
                            <article class="evento">
                                <div class="evento-media" @if ($event->image_url) style="background-image:url('{{ $event->image_url }}');background-size:cover;background-position:center 30%;" @else style="background:linear-gradient(150deg,#0f6a60,#06342e);" @endif>
                                    <span class="evento-tipo">Evento</span>
                                </div>
                                <div class="evento-body">
                                    <p class="evento-fecha">{{ $event->starts_at->locale('es')->translatedFormat('D d/m · H:i') }}</p>
                                    <h3>{{ $event->title }}</h3>
                                    <p>{{ $event->description }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="content-block" id="club">
                <div class="cis-band">
                    @if ($hero?->cisShield)
                        <img src="{{ $hero->cisShield->url() }}" alt="Escudo del Club Independencia Star" width="150" height="172">
                    @endif
                    <div>
                        <p class="sec-kicker">Dentro del campus</p>
                        <h2>Club Independencia Star</h2>
                        <p>
                            El club de vóley competitivo del campus. Partidos, equipos, estadísticas,
                            publicaciones y las inscripciones a los eventos del club.
                        </p>
                        <div class="cis-actions">
                            <a class="btn btn-cis" href="{{ route('club.index') }}">Entrar al club</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content-block" id="contacto">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Contacto</p>
                        <h2>Informes e inscripciones</h2>
                    </div>
                </div>

                @if ($contact)
                    <div class="contact-panel">
                        <ul class="contact-list">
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

                        <div class="contact-crest">
                            @if ($contact->logo)
                                <figure class="crest-fig">
                                    <img src="{{ $contact->logo->url() }}" alt="Campus de Vóley Reynaldo González" width="170" height="170">
                                </figure>
                            @endif
                            @if ($contact->ownerPhoto)
                                <figure class="owner-fig">
                                    <img src="{{ $contact->ownerPhoto->url() }}" alt="{{ $contact->owner_name ?: 'Dueño del campus' }}" width="200" height="350">
                                    <figcaption>
                                        @if ($contact->cv)
                                            <a href="{{ $contact->cv->url() }}" target="_blank" rel="noopener noreferrer">{{ $contact->owner_name ?: 'Reynaldo González' }}</a>
                                        @else
                                            {{ $contact->owner_name ?: 'Reynaldo González' }}
                                        @endif
                                    </figcaption>
                                </figure>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
