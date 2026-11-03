<x-layouts.site :title="$post->title" :description="$post->excerpt" :image="media_url($post->cover)">
    <x-site.banner :title="$post->title" :eyebrow="$post->type->getLabel()">
        @if ($post->published_at)
            <p class="micro-label mt-6 text-ink-400">
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat(app()->getLocale() === 'ko' ? 'Y년 n월 j일' : 'F j, Y') }}</time>
            </p>
        @endif
    </x-site.banner>

    <article class="py-16 sm:py-24">
        <div class="container-page max-w-3xl!">
            @if ($cover = media_url($post->cover))
                <img src="{{ $cover }}" alt="" class="mb-12 w-full rounded-[2.5rem] border border-ink-100 object-cover shadow-sm">
            @endif

            @if ($post->excerpt)
                <p class="mb-10 text-lg leading-relaxed font-bold text-ink-500 sm:text-xl">{{ $post->excerpt }}</p>
            @endif

            <x-site.rich :html="localized($post->getTranslations('body'))" class="sm:prose-lg" />
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-ink-100 bg-ink-50 py-24 sm:py-32">
            <div class="container-page">
                <x-site.section-heading :heading="__('site.news.more_posts')" align="center" />
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $relatedPost)
                        <x-site.news-card :post="$relatedPost" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
