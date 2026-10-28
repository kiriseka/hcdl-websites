<section class="py-12 sm:py-16">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" :more-url="$data['more_url'] ?? null" />

        @if ($posts->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-site.news-card :post="$post" />
                @endforeach
            </div>

            @if ($posts instanceof \Illuminate\Contracts\Pagination\Paginator && $posts->hasPages())
                <div class="mt-10">{{ $posts->links() }}</div>
            @endif
        @else
            <p class="text-ink-500">{{ __('site.news.empty') }}</p>
        @endif
    </div>
</section>
