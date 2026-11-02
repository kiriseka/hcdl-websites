@props(['album'])

<a href="{{ route('albums.show', $album) }}" class="group relative block aspect-[4/3] overflow-hidden rounded-2xl bg-ink-200 ring-1 ring-ink-200/70">
    @if ($cover = media_url($album->coverPath()))
        <img src="{{ $cover }}" alt="{{ $album->title }}" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-105">
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-ink-950/85 via-ink-950/20 to-transparent" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 p-5 text-white">
        <p class="text-xs font-medium text-white/70">
            @if ($album->event_date)
                {{ $album->event_date->translatedFormat(app()->getLocale() === 'ko' ? 'Y. n.' : 'M Y') }} ·
            @endif
            {{ trans_choice('site.albums.photos', count($album->photos ?? [])) }}
        </p>
        <h3 class="mt-1 text-lg font-bold tracking-tight">{{ $album->title }}</h3>
    </div>
</a>
