<section class="py-12 sm:py-16">
    <div class="container-page grid items-center gap-10 md:grid-cols-2 lg:gap-16">
        <figure @class(['md:order-last' => ($data['image_position'] ?? 'right') === 'right'])>
            <img
                src="{{ media_url($data['image'] ?? null) }}"
                alt="{{ localized($data['image_alt'] ?? null) ?? localized($data['heading'] ?? null) }}"
                loading="lazy"
                class="w-full rounded-2xl bg-white object-contain ring-1 ring-ink-200/70"
            >
        </figure>
        <div>
            <x-site.section-heading :heading="localized($data['heading'] ?? null)" class="mb-5!" />
            <x-site.rich :html="localized($data['body'] ?? null)" />
        </div>
    </div>
</section>
