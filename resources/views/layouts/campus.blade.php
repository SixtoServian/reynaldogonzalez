<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Campus de Vóley Reynaldo González')</title>
    <meta name="description" content="@yield('meta_description', 'Campus de Vóley Reynaldo González, Formosa. Formación, competencia y capacitación. Dentro: Club Independencia Star.')">
    <meta name="theme-color" content="#05231f">
    <meta name="color-scheme" content="light">

    @if (($hero ?? null)?->campusLogo)
        <link rel="icon" href="{{ $hero->campusLogo->url() }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip" href="#contenido">Saltar al contenido</a>

<header class="topbar">
    <a class="brand" href="{{ route('home') }}#inicio" aria-label="Campus de Vóley Reynaldo González, inicio">
        <span class="brand-mark">
            @if (($hero ?? null)?->campusLogo)
                <img src="{{ $hero->campusLogo->url() }}" alt="Logo del Campus de Vóley Reynaldo González" width="40" height="40">
            @endif
        </span>
        <span class="brand-text">
            <strong>Campus de Vóley</strong>
            <span>Reynaldo González</span>
        </span>
    </a>

    <button class="burger" id="burger" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav">☰</button>

    <nav class="nav" id="nav" aria-label="@yield('nav_label', 'Secciones del campus')">
        @hasSection('nav')
            @yield('nav')
        @else
            <a href="{{ route('home') }}#inicio" @if (request()->routeIs('home')) class="is-active" aria-current="page" @endif>Inicio</a>
            <a href="{{ route('activities.index') }}" @if (request()->routeIs('activities.*')) class="is-active" aria-current="page" @endif>Actividades</a>
            <a href="{{ route('events.index') }}" @if (request()->routeIs('events.*')) class="is-active" aria-current="page" @endif>Eventos</a>
            <a href="{{ route('home') }}#contacto">Contacto</a>
        @endif
    </nav>
</header>

@yield('content')

<footer class="bottombar">
    <span class="copy"><b>Campus de Vóley</b> · Reynaldo González</span>
    <nav class="foot-links" aria-label="Enlaces del campus">
        <a href="{{ route('club.index') }}">Club Independencia Star</a>
        @foreach (($socialLinks ?? collect()) as $socialLink)
            <a class="social" href="{{ $socialLink->url }}" aria-label="{{ $socialLink->label ?: ucfirst($socialLink->platform) }}" target="_blank" rel="noopener noreferrer">
                <x-social-icon :platform="$socialLink->platform" />
            </a>
        @endforeach
    </nav>
</footer>
</body>
</html>
