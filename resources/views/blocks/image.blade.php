@php
    $width = $data['width'] ?? 'wide';
@endphp

<section @class(['py-12 sm:py-16', 'container-page' => $width !== 'full'])>
    <figure @class(['mx-auto', 'max-w-3xl' => $width === 'narrow']) data-reveal>
        <img
            src="{{ media_url($data['image'] ?? null) }}"
            alt="{{ localized($data['caption'] ?? null) }}"
            loading="lazy"
            @class(['w-full object-cover', 'rounded-[2.5rem] border border-ink-100 shadow-sm' => $width !== 'full'])
        >
        @if ($caption = localized($data['caption'] ?? null))
            <figcaption @class(['micro-label mt-5 text-center text-ink-400', 'container-page' => $width === 'full'])>{{ $caption }}</figcaption>
        @endif
    </figure>
</section>
