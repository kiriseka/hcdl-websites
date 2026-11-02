@php
    $detailed = ($data['layout'] ?? 'cards') === 'detailed';
    $showGroupHeadings = ($data['group_headings'] ?? true) && $groups->count() > 0;
@endphp

<section class="py-12 sm:py-16">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" />

        @forelse ($groups as $members)
            <div @class(['mt-14 first:mt-0'])>
                @if ($showGroupHeadings && $members->first()->group)
                    <div class="mb-6 flex items-center gap-4">
                        <h3 class="text-lg font-bold tracking-tight text-ink-950 sm:text-xl">{{ $members->first()->group->name }}</h3>
                        <span class="h-px flex-1 bg-ink-200" aria-hidden="true"></span>
                        <span class="text-sm text-ink-400 tabular-nums">{{ $members->count() }}</span>
                    </div>
                @endif

                @if ($detailed)
                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($members as $member)
                            <x-site.member-row :member="$member" />
                        @endforeach
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-4 sm:gap-5 md:grid-cols-3 xl:grid-cols-4">
                        @foreach ($members as $member)
                            <x-site.member-card :member="$member" />
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p class="text-ink-500">{{ __('site.members.empty') }}</p>
        @endforelse
    </div>
</section>
