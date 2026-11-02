@props(['heading' => null, 'eyebrow' => null, 'intro' => null, 'moreUrl' => null, 'align' => 'left'])

@if ($heading || $eyebrow || $intro)
    <div {{ $attributes->class(['mb-8 flex flex-col gap-4 sm:mb-10', 'sm:flex-row sm:items-end sm:justify-between' => $moreUrl, 'items-center text-center' => $align === 'center']) }}>
        <div @class(['max-w-3xl', 'mx-auto' => $align === 'center'])>
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            @if ($heading)
                <h2 @class(['section-title text-balance', 'mt-2' => $eyebrow])>{{ $heading }}</h2>
            @endif
            @if ($intro)
                <p class="mt-3 text-base text-pretty text-ink-600 sm:text-lg">{{ $intro }}</p>
            @endif
        </div>
        @if ($moreUrl)
            <a href="{{ $moreUrl }}" class="group inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-800">
                {{ __('site.view_all') }}
                <svg class="size-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
            </a>
        @endif
    </div>
@endif
