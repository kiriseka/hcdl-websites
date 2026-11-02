<x-layouts.site :title="$member->name" :description="$member->interests" :image="media_url($member->photo)">
    <x-site.banner :title="$member->name" :eyebrow="$member->group?->name" :subtitle="$member->position" />

    <section class="py-12 sm:py-16">
        <div class="container-page">
            <x-site.member-profile :member="$member" />
        </div>
    </section>
</x-layouts.site>
