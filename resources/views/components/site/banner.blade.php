@props(['title', 'eyebrow' => null, 'subtitle' => null, 'image' => null, 'accent' => false])

@php
    // Page titles get the design's two-tone treatment: the last word is set in crimson.
    $titleText = (string) $title;
    $splitsTitle = $accent && str_contains(trim($titleText), ' ');
@endphp

<section class="relative isolate overflow-hidden border-b border-ink-100 bg-white">
    @if ($image)
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 size-full scale-105 object-cover opacity-20 saturate-[1.2]">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-white/30 via-white/60 to-white" aria-hidden="true"></div>
    @endif
    <div class="absolute inset-0 -z-10 bg-grid opacity-60 [mask-image:linear-gradient(to_bottom,black,transparent)]" aria-hidden="true"></div>
    <div class="absolute -top-24 -right-24 -z-10 size-96 rounded-full bg-brand-700/10 blur-[120px]" aria-hidden="true"></div>

    <div class="container-page py-14 sm:py-20 lg:py-24">
        @if ($eyebrow)
            <p class="flex items-center gap-3 text-xs font-black tracking-[0.3em] text-brand-700 uppercase">
                <span class="h-0.5 w-8 bg-brand-700" aria-hidden="true"></span>
                {{ $eyebrow }}
            </p>
        @endif
        <h1 @class(['max-w-5xl text-4xl font-black tracking-tight text-balance text-ink-900 sm:text-5xl lg:text-6xl', 'mt-5' => $eyebrow])>
            @if ($splitsTitle)
                {{ Str::beforeLast(trim($titleText), ' ') }} <span class="text-brand-700">{{ Str::afterLast(trim($titleText), ' ') }}</span>
            @else
                {{ $titleText }}
            @endif
        </h1>
        @if ($subtitle)
            <p class="mt-5 max-w-3xl text-base font-bold text-pretty text-ink-400 sm:text-lg">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
