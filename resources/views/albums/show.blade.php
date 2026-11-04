@php
    $photos = collect($album->photos ?? [])->map(fn (string $path): string => media_url($path))->values();
    $eventDate = $album->event_date?->translatedFormat(app()->getLocale() === 'ko' ? 'Y년 n월 j일' : 'F j, Y');
@endphp

<x-layouts.site :title="$album->title" :description="$album->description" :image="media_url($album->coverPath())">
    <x-site.banner
        :title="$album->title"
        :eyebrow="$eventDate"
        :subtitle="$album->description"
    >
        <p class="micro-label mt-6 text-ink-400">{{ trans_choice('site.albums.photos', $photos->count()) }}</p>
    </x-site.banner>

    <section
        class="py-16 sm:py-24"
        x-data="lightbox(@js($photos))"
        x-on:keydown.window="onKeydown($event)"
    >
        <div class="container-page">
            <div class="columns-2 gap-4 sm:gap-6 md:columns-3 xl:columns-4">
                @foreach ($photos as $photo)
                    <button
                        type="button"
                        x-on:click="open({{ $loop->index }})"
                        class="group relative mb-4 block w-full overflow-hidden rounded-[1.5rem] bg-ink-100 shadow-sm transition-shadow duration-500 hover:shadow-2xl sm:mb-6 sm:rounded-[2rem]"
                    >
                        <img src="{{ $photo }}" alt="{{ $album->title }} — {{ $loop->iteration }}" loading="lazy" class="w-full transition-transform duration-1000 group-hover:scale-110">
                        <span class="absolute inset-0 grid place-items-center bg-ink-900/50 opacity-0 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true">
                            <svg class="size-7 scale-50 text-white transition-transform duration-300 group-hover:scale-100" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                        </span>
                    </button>
                @endforeach
            </div>

            <div class="mt-16">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-primary group">
                    <svg class="size-4 transition-transform group-hover:-translate-x-1" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                    {{ __('site.back') }}
                </a>
            </div>
        </div>

        <div
            x-cloak
            x-show="isOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex flex-col items-center justify-center gap-8 bg-ink-950/95 p-6 backdrop-blur-3xl md:p-16"
            x-on:click.self="close()"
            x-on:touchstart="onTouchStart($event)"
            x-on:touchend="onTouchEnd($event)"
            role="dialog"
            aria-modal="true"
            aria-label="{{ $album->title }}"
        >
            <button type="button" x-on:click="close()" class="absolute top-6 right-6 grid size-14 place-items-center rounded-full bg-white/10 text-white transition-colors hover:bg-brand-700 md:top-10 md:right-10">
                <span class="sr-only">{{ __('site.close') }}</span>
                <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
            @if ($photos->count() > 1)
                <button type="button" x-on:click="previous()" class="absolute left-2 grid size-12 place-items-center rounded-full bg-white/10 text-white transition-colors hover:bg-brand-700 sm:left-8">
                    <span class="sr-only">{{ __('site.albums.previous') }}</span>
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                </button>
            @endif
            <img x-bind:src="current" alt="" class="max-h-[70vh] max-w-full rounded-[2rem] border border-white/10 object-contain shadow-2xl md:rounded-[3rem]">
            <div class="text-center text-white">
                @if ($eventDate)
                    <p class="text-xs font-black tracking-widest text-brand-400 uppercase">{{ $eventDate }}</p>
                @endif
                <p class="mt-3 text-2xl font-black md:text-4xl">{{ $album->title }}</p>
                @if ($photos->count() > 1)
                    <p class="micro-label mt-3 text-white/50 tabular-nums" x-text="`${index + 1} / ${photos.length}`"></p>
                @endif
            </div>
            @if ($photos->count() > 1)
                <button type="button" x-on:click="next()" class="absolute right-2 grid size-12 place-items-center rounded-full bg-white/10 text-white transition-colors hover:bg-brand-700 sm:right-8">
                    <span class="sr-only">{{ __('site.albums.next') }}</span>
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </button>
            @endif
        </div>
    </section>
</x-layouts.site>
