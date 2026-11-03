<section class="py-16 sm:py-24">
    <div @class(['container-page', 'max-w-4xl!' => ($data['width'] ?? 'narrow') === 'narrow'])>
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" />
        <x-site.rich :html="localized($data['body'] ?? null)" class="sm:prose-lg" />
    </div>
</section>
