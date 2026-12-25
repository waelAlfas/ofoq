@props(['project'])

@php
    $coverUrl = $project->cover_image ? \Illuminate\Support\Facades\Storage::disk('public')->url($project->cover_image) : null;
    $tags = is_array($project->tags) ? array_slice($project->tags, 0, 3) : [];
@endphp

<article style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; display: flex; flex-direction: column;">
    <div style="position: relative; aspect-ratio: 16 / 10; background: radial-gradient(circle at 20% 20%, rgba(255, 122, 0, 0.27), var(--surface-2));">
        @if($coverUrl)
            <img src="{{ $coverUrl }}" alt="{{ $project->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        @else
            <div style="height: 100%; display: grid; place-items: center; font-weight: 700;">{{ $project->category ?: 'أفق' }}</div>
        @endif

        @if($project->category)
            <div style="position: absolute; inset-inline-start: 0.75rem; bottom: 0.75rem; display: flex; gap: 0.4rem; flex-wrap: wrap;">
                <span style="background: rgba(11,13,18,.82); padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.78rem;">{{ $project->category }}</span>
            </div>
        @endif
    </div>

    <div style="padding: 1.35rem; display: flex; flex-direction: column; gap: 0.7rem; flex: 1;">
        <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 0.75rem;">
            <h3 style="margin: 0; font-size: 1.15rem;">{{ $project->title }}</h3>
            @if($project->year)
                <span style="color: var(--muted); font-size: 0.85rem;">{{ $project->year }}</span>
            @endif
        </div>

        @if($project->summary)
            <p style="margin: 0; color: var(--muted); font-size: 0.94rem;">{{ $project->summary }}</p>
        @endif

        @if(count($tags))
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; color: var(--accent, #ff7a00); font-size: 0.82rem;">
                @foreach($tags as $tag)
                    <span>#{{ $tag }}</span>
                @endforeach
            </div>
        @endif

        <a href="{{ route('projects.show', $project->slug) }}" style="margin-top: auto; color: var(--text); text-decoration: none; font-weight: 600;">
            استعراض المشروع ←
        </a>
    </div>
</article>
