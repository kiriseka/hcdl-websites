<section class="py-12 sm:py-16">
    <div class="container-page max-w-5xl!">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" />

        @if ($groups->count() > 1)
            <nav class="mb-10 flex flex-wrap gap-2" aria-label="Periods">
                @foreach ($groups as $group)
                    <a href="#projects-{{ $group->id }}" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:text-brand-700 hover:ring-brand-200">
                        {{ Str::limit($group->title, 48) }}
                    </a>
                @endforeach
            </nav>
        @endif

        <div class="space-y-14">
            @foreach ($groups as $group)
                <div id="projects-{{ $group->id }}">
                    <div class="mb-6 flex items-start gap-3">
                        <span class="mt-1 grid size-7 shrink-0 place-items-center rounded-full bg-brand-700 text-xs font-bold text-white tabular-nums">{{ $group->projects->count() }}</span>
                        <h3 class="text-lg leading-snug font-bold tracking-tight text-ink-950 sm:text-xl">{{ $group->title }}</h3>
                    </div>

                    <ol class="relative ml-3.5 space-y-3 border-l-2 border-ink-200 pl-6 sm:pl-8">
                        @foreach ($group->projects as $project)
                            <li class="relative">
                                <span class="absolute top-5 -left-[calc(1.5rem+5px)] size-2 rounded-full bg-brand-500 ring-4 ring-paper sm:-left-[calc(2rem+5px)]" aria-hidden="true"></span>
                                <div class="card flex gap-4 p-4 sm:p-5">
                                    @if ($project->number)
                                        <span class="w-8 shrink-0 pt-0.5 font-mono text-sm font-semibold text-ink-400 tabular-nums">{{ $project->number }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="leading-snug font-semibold text-ink-900">{{ $project->title }}</p>
                                        @if ($project->sponsor || $project->period)
                                            <p class="mt-1.5 flex flex-wrap gap-x-3 gap-y-1 text-sm text-ink-500">
                                                @if ($project->sponsor)
                                                    <span>{{ $project->sponsor }}</span>
                                                @endif
                                                @if ($project->period)
                                                    <span class="font-medium text-brand-700 tabular-nums">{{ $project->period }}</span>
                                                @endif
                                            </p>
                                        @endif
                                        @if ($project->description)
                                            <div x-data="{ open: false, clamped: false }" x-init="$nextTick(() => clamped = $refs.text.scrollHeight > $refs.text.clientHeight + 1)" class="mt-3 rounded-lg border-l-2 border-brand-300 bg-brand-50/50 px-3.5 py-2.5">
                                                <p class="text-[11px] font-semibold tracking-wide text-brand-800 uppercase">{{ __('site.projects.about') }}</p>
                                                <p x-ref="text" :class="open ? '' : 'line-clamp-3'" class="mt-1 text-sm leading-relaxed whitespace-pre-line text-ink-700">{{ $project->description }}</p>
                                                <button type="button" x-cloak x-show="clamped || open" x-on:click="open = ! open" class="mt-1 text-xs font-semibold text-brand-700 hover:text-brand-900" x-text="open ? @js(__('site.show_less')) : @js(__('site.read_more'))"></button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>
    </div>
</section>
