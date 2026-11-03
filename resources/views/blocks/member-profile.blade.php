@if ($member)
    <section class="relative isolate overflow-hidden bg-ink-950 py-16 sm:py-24">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-invert" aria-hidden="true"></div>
        <div class="absolute top-1/2 left-1/2 -z-10 h-full w-full -translate-x-1/2 -translate-y-1/2 bg-gradient-to-br from-brand-700/15 via-transparent to-transparent blur-[160px]" aria-hidden="true"></div>

        <div class="container-page">
            <x-site.member-profile :member="$member" />
        </div>
    </section>
@endif
