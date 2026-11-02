@props(['post'])

<article class="group card relative flex flex-col overflow-hidden hover:-translate-y-0.5 hover:shadow-lg hover:shadow-ink-950/5">
    <div class="relative aspect-[16/9] overflow-hidden bg-gradient-to-br from-brand-800 via-brand-700 to-ink-900">
        @if ($cover = media_url($post->cover))
            <img src="{{ $cover }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @else
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgb(255_255_255/0.18),transparent_45%)]" aria-hidden="true"></div>
            <span class="absolute bottom-4 left-5 text-3xl font-extrabold tracking-tight text-white/90">{{ $post->type->getLabel() }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <div class="flex items-center gap-2 text-xs">
            <span @class([
                'rounded-full px-2.5 py-0.5 font-semibold',
                'bg-amber-100 text-amber-800' => $post->type === \App\Enums\NewsType::Notice,
                'bg-brand-50 text-brand-800' => $post->type !== \App\Enums\NewsType::Notice,
            ])>{{ $post->type->getLabel() }}</span>
            @if ($post->is_pinned)
                <span class="rounded-full bg-ink-100 px-2.5 py-0.5 font-semibold text-ink-700">{{ __('site.news.pinned') }}</span>
            @endif
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}" class="text-ink-400">{{ $post->published_at->translatedFormat(app()->getLocale() === 'ko' ? 'Y. n. j.' : 'M j, Y') }}</time>
            @endif
        </div>
        <h3 class="mt-3 text-lg leading-snug font-bold tracking-tight text-ink-950 text-balance">
            <a href="{{ route('news.show', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
        </h3>
        @if ($post->excerpt)
            <p class="mt-2 line-clamp-3 text-sm text-ink-600">{{ $post->excerpt }}</p>
        @endif
    </div>
</article>
