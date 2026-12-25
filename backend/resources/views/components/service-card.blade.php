@props(['service'])

@php
    $features = is_array($service->features) ? array_slice($service->features, 0, 3) : [];
@endphp

<article style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; display: flex; flex-direction: column; gap: 0.85rem;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <span style="width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; background: rgba(255,122,0,.14); color: var(--accent); font-weight: 700;">
            {{ $service->icon ?: '◆' }}
        </span>
        <span style="color: var(--muted); font-size: 0.85rem;">#{{ $service->sort_order }}</span>
    </div>

    <h3 style="margin: 0; font-size: 1.2rem;">{{ $service->title }}</h3>

    @if($service->summary)
        <p style="margin: 0; color: var(--muted); font-size: 0.95rem;">{{ $service->summary }}</p>
    @endif

    @if(count($features))
        <ul style="margin: 0; padding-inline-start: 1.15rem; color: #d4dae3; font-size: 0.9rem; display: grid; gap: 0.3rem;">
            @foreach($features as $feature)
                <li>{{ $feature }}</li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('services.show', $service->slug) }}" style="margin-top: auto; color: var(--accent); text-decoration: none; font-weight: 600;">
        تفاصيل الخدمة ←
    </a>
</article>
