@php
    $width = $data['width'] ?? 'wide';
@endphp

<section @class(['py-10 sm:py-14', 'container-page' => $width !== 'full'])>
    <figure @class(['mx-auto', 'max-w-3xl' => $width === 'narrow'])>
        <img
            src="{{ media_url($data['image'] ?? null) }}"
            alt="{{ localized($data['caption'] ?? null) }}"
            loading="lazy"
            @class(['w-full object-cover', 'rounded-2xl ring-1 ring-ink-200/70' => $width !== 'full'])
        >
        @if ($caption = localized($data['caption'] ?? null))
            <figcaption @class(['mt-3 text-center text-sm text-ink-500', 'container-page' => $width === 'full'])>{{ $caption }}</figcaption>
        @endif
    </figure>
</section>
