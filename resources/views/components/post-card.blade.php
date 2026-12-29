@props(['post'])

@php
    $providerLabel = [
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'youtube' => 'YouTube',
    ][$post->provider] ?? ucfirst($post->provider);
@endphp

<article {{ $attributes->merge(['class' => 'cis-post']) }}>
    <p class="cis-post-meta">
        {{ $providerLabel }} · {{ $post->published_at->locale('es')->translatedFormat('d/m/Y') }}
    </p>
    <h3>{{ $post->title }}</h3>
    @if ($post->body)
        <p class="cis-post-body">{{ \Illuminate\Support\Str::limit($post->body, 180) }}</p>
    @endif
    <a class="cis-post-link" href="{{ $post->external_url }}" target="_blank" rel="noopener noreferrer">Ver publicación original →</a>
</article>
