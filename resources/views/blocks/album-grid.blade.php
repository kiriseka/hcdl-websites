<section class="bg-white py-24 sm:py-32">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" align="center" />

        @if ($albums->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8" data-reveal>
                @foreach ($albums as $album)
                    <x-site.album-card :album="$album" />
                @endforeach
            </div>

            @if ($albums instanceof \Illuminate\Contracts\Pagination\Paginator && $albums->hasPages())
                <div class="mt-14">{{ $albums->links() }}</div>
            @endif

            @if (filled($data['more_url'] ?? null))
                <div class="mt-16 text-center">
                    <a href="{{ $data['more_url'] }}" class="btn btn-primary group">
                        {{ __('site.view_all') }}
                        <svg class="size-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            @endif
        @else
            <p class="text-center font-medium text-ink-500">{{ __('site.albums.empty') }}</p>
        @endif
    </div>
</section>
