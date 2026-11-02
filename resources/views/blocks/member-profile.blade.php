@if ($member)
    <section class="py-12 sm:py-16">
        <div class="container-page">
            <x-site.member-profile :member="$member" />
        </div>
    </section>
@endif
