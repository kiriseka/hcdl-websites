@php
    $image = media_url($data['image'] ?? null);
@endphp

<section class="relative isolate overflow-hidden bg-white py-20 sm:py-28">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-dots opacity-20" aria-hidden="true"></div>

    <div
        data-reveal
        @class([
            'container-page flex flex-col items-center gap-12 lg:gap-24',
            'lg:flex-row-reverse' => ($data['image_position'] ?? 'right') === 'right',
            'lg:flex-row' => ($data['image_position'] ?? 'right') !== 'right',
        ])
    >
        @if ($image)
            <figure class="w-full lg:w-1/2">
                <img
                    src="{{ $image }}"
                    alt="{{ localized($data['image_alt'] ?? null) ?? localized($data['heading'] ?? null) }}"
                    loading="lazy"
                    class="block h-auto w-full object-contain"
                >
            </figure>
        @endif
        <div @class(['w-full', 'lg:w-1/2' => $image, 'max-w-3xl' => ! $image])>
            <div class="mb-10 h-0.5 w-12 bg-brand-700" aria-hidden="true"></div>
            @if ($heading = localized($data['heading'] ?? null))
                <h2 class="mb-8 text-2xl leading-tight font-black text-ink-900 md:text-3xl">{{ $heading }}</h2>
            @endif
            <x-site.rich :html="localized($data['body'] ?? null)" class="prose-lg md:prose-xl prose-p:font-medium prose-p:text-ink-500" />
        </div>
    </div>
</section>
