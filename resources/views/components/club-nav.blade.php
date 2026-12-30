@props(['active' => 'inicio'])

<a href="{{ route('home') }}">Campus</a>
<a href="{{ route('club.index') }}" @if ($active === 'inicio') class="is-active" aria-current="page" @endif>Inicio</a>
<a href="{{ route('club.index') }}#agenda">Agenda</a>
<a href="{{ route('club.posts.index') }}" @if ($active === 'actualidad') class="is-active" aria-current="page" @endif>Actualidad</a>
<a href="{{ route('club.index') }}#equipos">Equipos</a>
<a href="{{ route('club.index') }}#estadisticas" @if ($active === 'estadisticas') class="is-active" aria-current="page" @endif>Estadísticas</a>
<a href="{{ route('club.index') }}#unirse">Inscribirme</a>
<a href="{{ route('club.index') }}#contacto">Contacto</a>
