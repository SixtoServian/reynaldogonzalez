@extends('layouts.campus')

@section('title', 'Estadísticas de '.$team->name.' · Club Independencia Star')
@section('meta_description', 'Estadísticas, jugadores, campeonatos y partidos de '.$team->name.' del Club Independencia Star.')
@section('nav_label', 'Secciones del Club Independencia Star')

@section('nav')
    <x-club-nav active="estadisticas" />
@endsection

@section('content')
    <x-page-hero
        word="ESTADÍSTICAS"
        title="Estadísticas · {{ $team->name }}"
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
                        <p class="sec-kicker">Equipo</p>
                        <h2>{{ $team->name }}</h2>
                        <p>Resumen de resultados y datos deportivos del equipo.</p>
                    </div>
                    <a class="sec-link" href="{{ route('club.index') }}#estadisticas">Volver a estadísticas →</a>
                </div>

                <div class="cis-stat-grid">
                    <div class="cis-stat">
                        <p class="cis-stat-label">Partidos jugados</p>
                        <p class="cis-stat-value">{{ $playedCount }}</p>
                    </div>
                    <div class="cis-stat">
                        <p class="cis-stat-label">Ganados</p>
                        <p class="cis-stat-value">{{ $wonCount }}</p>
                    </div>
                    <div class="cis-stat">
                        <p class="cis-stat-label">Perdidos</p>
                        <p class="cis-stat-value">{{ $lostCount }}</p>
                    </div>
                </div>
            </section>

            <section class="content-block">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Plantel</p>
                        <h2>Jugadores</h2>
                        <p>Jugadores con membresía activa en {{ $team->name }}.</p>
                    </div>
                </div>

                @if ($players->isNotEmpty())
                    <div class="cis-table-wrap">
                        <table class="cis-stats-table">
                            <thead>
                                <tr>
                                    <th>Jugador</th>
                                    <th>Dorsal</th>
                                    <th>Posición</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($players as $player)
                                    <tr>
                                        <td>{{ $player->name }}</td>
                                        <td>{{ $player->pivot->number ?: '—' }}</td>
                                        <td>{{ $player->pivot->position ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="cis-note">Solo se publican los nombres de jugadores con autorización expresa.</p>
                @else
                    <p class="cis-empty">Todavía no hay jugadores publicados para este equipo.</p>
                @endif
            </section>

            <section class="content-block">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Campeonatos</p>
                        <h2>Campeonatos vigentes</h2>
                        <p>Torneos en los que participa actualmente {{ $team->name }}.</p>
                    </div>
                </div>

                @if ($currentTournaments->isNotEmpty())
                    <ul class="cis-list">
                        @foreach ($currentTournaments as $tournament)
                            <li>
                                <strong>{{ $tournament->name }} · {{ $tournament->year }}</strong>
                                <span>
                                    @if ($tournament->pivot->position)
                                        Posición final: {{ $tournament->pivot->position }}º
                                    @else
                                        En curso
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="cis-empty">No hay campeonatos vigentes asociados a este equipo.</p>
                @endif
            </section>

            <section class="content-block">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Partidos</p>
                        <h2>Partidos jugados</h2>
                        <p>Resultados de los últimos partidos registrados.</p>
                    </div>
                </div>

                @if ($matches->isNotEmpty())
                    <div class="cis-table-wrap">
                        <table class="cis-stats-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Rival</th>
                                    <th>Torneo</th>
                                    <th>Resultado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matches as $match)
                                    <tr>
                                        <td>{{ $match->played_at->locale('es')->translatedFormat('d/m/Y') }}</td>
                                        <td>{{ $match->opponent }}</td>
                                        <td>{{ $match->tournament?->name ?: 'Amistoso' }}</td>
                                        <td>
                                            @if ($match->result === 'win')
                                                <span class="cis-result cis-result--win">Ganado</span>
                                            @elseif ($match->result === 'loss')
                                                <span class="cis-result cis-result--loss">Perdido</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="cis-empty">Todavía no hay partidos jugados registrados.</p>
                @endif
            </section>

            <section class="content-block">
                <div class="sec-head">
                    <div>
                        <p class="sec-kicker">Historial</p>
                        <h2>Historial de campeonatos</h2>
                        <p>Campeonatos anteriores y la posición final de {{ $team->name }}.</p>
                    </div>
                </div>

                @if ($tournamentHistory->isNotEmpty())
                    <div class="cis-table-wrap">
                        <table class="cis-stats-table">
                            <thead>
                                <tr>
                                    <th>Año</th>
                                    <th>Campeonato</th>
                                    <th>Posición final</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tournamentHistory as $tournament)
                                    <tr>
                                        <td>{{ $tournament->year }}</td>
                                        <td>{{ $tournament->name }}</td>
                                        <td>{{ $tournament->pivot->position ? $tournament->pivot->position.'º' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="cis-empty">Todavía no hay campeonatos históricos para este equipo.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
