<section class="py-12 sm:py-16">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" :more-url="$data['more_url'] ?? null" />

        @if ($albums->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <x-site.album-card :album="$album" />
                @endforeach
            </div>

            @if ($albums instanceof \Illuminate\Contracts\Pagination\Paginator && $albums->hasPages())
                <div class="mt-10">{{ $albums->links() }}</div>
            @endif
        @else
            <p class="text-ink-500">{{ __('site.albums.empty') }}</p>
        @endif
    </div>
</section>
