@php
    $photos = collect($album->photos ?? [])->map(fn (string $path): string => media_url($path))->values();
@endphp

<x-layouts.site :title="$album->title" :description="$album->description" :image="media_url($album->coverPath())">
    <x-site.banner
        :title="$album->title"
        :eyebrow="$album->event_date?->translatedFormat(app()->getLocale() === 'ko' ? 'Y년 n월 j일' : 'F j, Y')"
        :subtitle="$album->description"
    >
        <p class="mt-5 text-sm text-ink-400">{{ trans_choice('site.albums.photos', $photos->count()) }}</p>
    </x-site.banner>

    <section
        class="py-12 sm:py-16"
        x-data="lightbox(@js($photos))"
        x-on:keydown.window="onKeydown($event)"
    >
        <div class="container-page">
            <div class="columns-2 gap-3 sm:gap-4 md:columns-3 xl:columns-4">
                @foreach ($photos as $photo)
                    <button
                        type="button"
                        x-on:click="open({{ $loop->index }})"
                        class="group mb-3 block w-full overflow-hidden rounded-xl bg-ink-100 ring-1 ring-ink-200/70 sm:mb-4"
                    >
                        <img src="{{ $photo }}" alt="{{ $album->title }} — {{ $loop->iteration }}" loading="lazy" class="w-full transition duration-500 group-hover:scale-[1.03]">
                    </button>
                @endforeach
            </div>

            <div class="mt-12">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-secondary">← {{ __('site.back') }}</a>
            </div>
        </div>

        <div
            x-cloak
            x-show="isOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-ink-950/95"
            x-on:touchstart="onTouchStart($event)"
            x-on:touchend="onTouchEnd($event)"
            role="dialog"
            aria-modal="true"
        >
            <button type="button" x-on:click="close()" class="absolute top-4 right-4 grid size-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20">
                <span class="sr-only">{{ __('site.close') }}</span>
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
            <button type="button" x-on:click="previous()" class="absolute left-2 grid size-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20 sm:left-6">
                <span class="sr-only">{{ __('site.albums.previous') }}</span>
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
            </button>
            <img x-bind:src="current" alt="" class="max-h-[85vh] max-w-[92vw] rounded-lg object-contain shadow-2xl">
            <button type="button" x-on:click="next()" class="absolute right-2 grid size-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20 sm:right-6">
                <span class="sr-only">{{ __('site.albums.next') }}</span>
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </button>
            <p class="absolute bottom-5 text-sm text-white/70 tabular-nums" x-text="`${index + 1} / ${photos.length}`"></p>
        </div>
    </section>
</x-layouts.site>
