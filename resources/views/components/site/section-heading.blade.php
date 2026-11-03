@props(['heading' => null, 'eyebrow' => null, 'intro' => null, 'moreUrl' => null, 'align' => 'left', 'dark' => false])

@if ($heading || $eyebrow || $intro)
    <div {{ $attributes->class(['mb-12 flex flex-col gap-6 sm:mb-16', 'sm:flex-row sm:items-end sm:justify-between' => $moreUrl && $align !== 'center', 'items-center text-center' => $align === 'center']) }}>
        <div @class(['max-w-3xl', 'mx-auto' => $align === 'center'])>
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            @if ($heading)
                <h2 @class(['section-title text-balance', 'mt-4' => $eyebrow, 'text-white!' => $dark])>{{ $heading }}</h2>
            @endif
            @if ($intro)
                <p @class(['mt-5 text-base font-medium text-pretty sm:text-lg', 'text-ink-500' => ! $dark, 'text-white/50' => $dark])>{{ $intro }}</p>
            @endif
        </div>
        @if ($moreUrl)
            <a href="{{ $moreUrl }}" @class(['btn group shrink-0', 'btn-primary' => ! $dark, 'btn-light' => $dark])>
                {{ __('site.view_all') }}
                <svg class="size-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
            </a>
        @endif
    </div>
@endif
