@props(['album'])

<a href="{{ route('albums.show', $album) }}" class="group relative block aspect-square overflow-hidden rounded-[2.5rem] bg-ink-200 shadow-sm transition-all duration-700 hover:shadow-2xl">
    @if ($cover = media_url($album->coverPath()))
        <img src="{{ $cover }}" alt="{{ $album->title }}" loading="lazy" class="size-full object-cover transition-transform duration-1000 group-hover:scale-110">
    @endif
    <div class="absolute inset-0 z-10 grid place-items-center bg-ink-900/60 opacity-0 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true">
        <svg class="size-8 scale-50 text-white transition-transform duration-300 group-hover:scale-100" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
    </div>
    <div class="absolute inset-x-0 bottom-0 z-20 translate-y-2 bg-gradient-to-t from-ink-900/80 to-transparent p-8 text-white transition-transform duration-300 group-hover:translate-y-0 sm:p-10">
        <p class="text-[10px] font-black tracking-[0.3em] uppercase opacity-60">
            @if ($album->event_date)
                {{ $album->event_date->translatedFormat(app()->getLocale() === 'ko' ? 'Y. n.' : 'M Y') }} ·
            @endif
            {{ trans_choice('site.albums.photos', count($album->photos ?? [])) }}
        </p>
        <h3 class="mt-3 text-xl font-bold tracking-tight">{{ $album->title }}</h3>
    </div>
</a>
