@props(['advertisements'])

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
