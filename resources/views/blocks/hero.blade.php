@php
    use App\Support\Highlight;

    $background = media_url($data['background_image'] ?? null);
    $image = media_url($data['image'] ?? null);
@endphp

<section class="relative isolate flex min-h-[calc(100svh-4rem)] w-full items-center overflow-hidden lg:min-h-[calc(100svh-4.5rem)]">
    <div class="absolute inset-0 -z-10 overflow-hidden bg-white" aria-hidden="true">
        @if ($background)
            <img src="{{ $background }}" alt="" class="size-full scale-105 object-cover opacity-20 saturate-[1.2]">
        @endif
        <div class="absolute inset-0 bg-grid opacity-50"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/20 via-transparent to-white"></div>
        <div class="absolute top-1/4 left-1/4 size-0.5 animate-pulse-slow rounded-full bg-brand-700 shadow-[0_0_10px_2px_rgb(162_46_50/0.3)]"></div>
        <div class="absolute right-1/4 bottom-1/4 size-0.5 animate-pulse-slow rounded-full bg-brand-700 shadow-[0_0_10px_2px_rgb(162_46_50/0.3)] [animation-delay:1s]"></div>
        <div class="absolute top-1/2 right-1/3 size-0.5 animate-pulse-slow rounded-full bg-brand-700 shadow-[0_0_10px_2px_rgb(162_46_50/0.3)] [animation-delay:2s]"></div>
    </div>

    <div class="container-page py-20 text-center" data-reveal>
        @if ($eyebrow = localized($data['eyebrow'] ?? null))
            <p class="pill mx-auto">{{ $eyebrow }}</p>
        @endif

        @if ($image)
            <img
                src="{{ $image }}"
                alt=""
                @class(['mx-auto h-28 w-auto max-w-full object-contain md:h-52', 'mt-10' => $eyebrow])
            >
        @endif

        {{-- With a logo the heading is read by screen readers and search engines only, as the logo already shows it. --}}
        <h1 @class([
            'sr-only' => $image,
            'mx-auto max-w-4xl text-5xl leading-[1.05] font-black tracking-tight text-balance text-ink-900 sm:text-6xl lg:text-7xl' => ! $image,
            'mt-8' => ! $image && $eyebrow,
        ])>{{ localized($data['heading'] ?? null) }}</h1>

        @if ($text = localized($data['text'] ?? null))
            <p @class([
                'mx-auto max-w-4xl text-2xl leading-snug font-black tracking-tight whitespace-pre-line text-ink-900 md:text-3xl',
                'mt-16' => $image,
                'mt-8' => ! $image,
            ])>{{ Highlight::text($text, 'highlight-solid') }}</p>
        @endif

        @if (filled($data['buttons'] ?? null))
            <div class="mt-12 flex flex-wrap justify-center gap-4">
                @foreach ($data['buttons'] as $button)
                    <a href="{{ $button['url'] }}" @class(['btn group', 'btn-primary' => ($button['style'] ?? 'primary') === 'primary', 'btn-secondary' => ($button['style'] ?? 'primary') !== 'primary'])>
                        {{ localized($button['label'] ?? null) }}
                        <svg class="size-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
