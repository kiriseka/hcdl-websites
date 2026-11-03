@php
    $detailed = ($data['layout'] ?? 'cards') === 'detailed';
    $showGroupHeadings = ($data['group_headings'] ?? true) && $groups->count() > 0;
@endphp

<section class="relative isolate overflow-hidden bg-ink-950 py-24 sm:py-32">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-invert" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/2 -z-10 h-full w-full -translate-x-1/2 -translate-y-1/2 bg-gradient-to-br from-brand-700/15 via-transparent to-transparent blur-[160px]" aria-hidden="true"></div>

    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" align="center" dark />

        <div class="space-y-20">
            @forelse ($groups as $members)
                <div data-reveal>
                    @if ($showGroupHeadings && $members->first()->group)
                        <div class="mb-8 flex items-center gap-5">
                            <h3 class="text-sm font-black tracking-[0.3em] text-white uppercase sm:text-base">{{ $members->first()->group->name }}</h3>
                            <span class="h-px flex-1 bg-white/10" aria-hidden="true"></span>
                            <span class="micro-label text-white/40 tabular-nums">{{ $members->count() }}</span>
                        </div>
                    @endif

                    @if ($detailed)
                        <div class="grid gap-px border border-white/10 bg-white/10 md:grid-cols-2 xl:grid-cols-3">
                            @foreach ($members as $member)
                                <x-site.member-row :member="$member" />
                            @endforeach
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-px border border-white/10 bg-white/10 md:grid-cols-3 xl:grid-cols-4">
                            @foreach ($members as $member)
                                <x-site.member-card :member="$member" />
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-center font-medium text-white/50">{{ __('site.members.empty') }}</p>
            @endforelse
        </div>
    </div>
</section>
