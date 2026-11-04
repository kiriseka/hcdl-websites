@props(['post'])

<article class="group card card-hover relative flex flex-col overflow-hidden">
    <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-brand-800 via-brand-700 to-ink-900">
        @if ($cover = media_url($post->cover))
            <img src="{{ $cover }}" alt="" loading="lazy" class="size-full object-cover transition-transform duration-1000 group-hover:scale-110">
        @else
            <div class="absolute inset-0 bg-grid-invert" aria-hidden="true"></div>
            <span class="absolute bottom-6 left-7 text-3xl font-black tracking-tight text-white/90">{{ $post->type->getLabel() }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-6 sm:p-8">
        <div class="flex flex-wrap items-center gap-2">
            <span @class([
                'rounded-full border px-3 py-1 text-[10px] font-black tracking-widest uppercase',
                'border-amber-200 bg-amber-50 text-amber-800' => $post->type === \App\Enums\NewsType::Notice,
                'border-brand-700/10 bg-brand-700/5 text-brand-700' => $post->type !== \App\Enums\NewsType::Notice,
            ])>{{ $post->type->getLabel() }}</span>
            @if ($post->is_pinned)
                <span class="rounded-full bg-ink-900 px-3 py-1 text-[10px] font-black tracking-widest text-white uppercase">{{ __('site.news.pinned') }}</span>
            @endif
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}" class="micro-label ml-1 text-ink-400 tabular-nums">{{ $post->published_at->translatedFormat(app()->getLocale() === 'ko' ? 'Y. n. j.' : 'M j, Y') }}</time>
            @endif
        </div>
        <h3 class="mt-5 text-xl leading-tight font-black tracking-tight text-balance text-ink-900 transition-colors group-hover:text-brand-700">
            <a href="{{ route('news.show', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
        </h3>
        @if ($post->excerpt)
            <p class="mt-3 line-clamp-3 text-sm leading-relaxed font-medium text-ink-500">{{ $post->excerpt }}</p>
        @endif
    </div>
</article>
