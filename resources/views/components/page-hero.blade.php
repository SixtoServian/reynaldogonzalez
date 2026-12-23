@props([
    'word',
    'title',
    'hero' => null,
    'kicker' => 'Campus de Vóley Reynaldo González',
])

<section class="page-hero">
    <div class="hero-clip" aria-hidden="true">
        <div class="hero-bg" @if ($hero?->campusBackground) style="background-image:url('{{ $hero->campusBackground->url() }}');background-size:cover;background-position:center;" @endif></div>
        <div class="hero-word">{{ $word }}</div>
    </div>

    <div class="page-hero-inner">
        <p class="hero-kicker"><i aria-hidden="true"></i> {{ $kicker }}</p>
        <h1>{{ $title }}</h1>
    </div>
</section>
