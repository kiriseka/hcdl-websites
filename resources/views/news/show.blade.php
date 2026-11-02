<x-layouts.site :title="$post->title" :description="$post->excerpt" :image="media_url($post->cover)">
    <x-site.banner :title="$post->title" :eyebrow="$post->type->getLabel()">
        @if ($post->published_at)
            <p class="mt-5 text-sm text-ink-400">
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat(app()->getLocale() === 'ko' ? 'Y년 n월 j일' : 'F j, Y') }}</time>
            </p>
        @endif
    </x-site.banner>

    <article class="py-12 sm:py-16">
        <div class="container-page max-w-3xl!">
            @if ($cover = media_url($post->cover))
                <img src="{{ $cover }}" alt="" class="mb-10 w-full rounded-2xl object-cover ring-1 ring-ink-200/70">
            @endif

            @if ($post->excerpt)
                <p class="mb-8 text-lg leading-relaxed font-medium text-ink-700 sm:text-xl">{{ $post->excerpt }}</p>
            @endif

            <x-site.rich :html="$post->body" class="sm:prose-lg" />
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-ink-200/70 py-12 sm:py-16">
            <div class="container-page">
                <x-site.section-heading :heading="__('site.news.more_posts')" />
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $relatedPost)
                        <x-site.news-card :post="$relatedPost" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
