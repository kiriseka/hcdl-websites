<section class="relative isolate overflow-hidden bg-white py-20 sm:py-28">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-grid opacity-40" aria-hidden="true"></div>

    <div class="container-page max-w-5xl!">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" align="center" />

        @if ($groups->count() > 1)
            <nav class="mb-16 flex flex-wrap justify-center gap-2" aria-label="Periods">
                @foreach ($groups as $group)
                    <a href="#projects-{{ $group->id }}" class="rounded-full border border-ink-200 bg-white px-4 py-2 text-xs font-bold text-ink-600 transition-colors hover:border-brand-700/30 hover:text-brand-700">
                        {{ Str::limit($group->title, 48) }}
                    </a>
                @endforeach
            </nav>
        @endif

        <div class="space-y-20">
            @foreach ($groups as $group)
                <div id="projects-{{ $group->id }}">
                    <div class="mb-8 flex items-start gap-4">
                        <span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-brand-700 text-xs font-black text-white tabular-nums">{{ $group->projects->count() }}</span>
                        <h3 class="text-xl leading-snug font-black tracking-tight text-ink-900 sm:text-2xl">{{ $group->title }}</h3>
                    </div>

                    <ol class="relative ml-4 space-y-6 border-l-2 border-ink-100 py-4 pl-10 md:ml-8 md:pl-16">
                        @foreach ($group->projects as $project)
                            <li class="group relative" data-reveal>
                                <span class="absolute top-8 -left-[51px] z-10 size-5 rounded-full border-4 border-brand-700 bg-white transition-transform group-hover:scale-125 md:-left-[75px]" aria-hidden="true"></span>

                                <div class="card card-hover flex flex-col-reverse gap-6 rounded-[2.5rem] p-6 sm:p-10 md:flex-row md:items-start md:justify-between md:gap-10">
                                    <div class="min-w-0 flex-1 space-y-5">
                                        @if ($project->period || $project->number)
                                            <div class="flex flex-wrap items-center gap-3">
                                                @if ($project->period)
                                                    <span class="pill tabular-nums">{{ $project->period }}</span>
                                                @endif
                                                @if ($project->number)
                                                    <span class="text-[11px] font-black text-ink-300 tabular-nums transition-colors group-hover:text-brand-700">#{{ $project->number }}</span>
                                                @endif
                                            </div>
                                        @endif

                                        <p class="text-lg leading-tight font-black text-ink-900 transition-colors group-hover:text-brand-700 sm:text-xl md:text-2xl">{{ $project->title }}</p>

                                        @if ($project->description)
                                            <div x-data="{ open: false, clamped: false }" x-init="$nextTick(() => clamped = $refs.text.scrollHeight > $refs.text.clientHeight + 1)">
                                                <p x-ref="text" :class="open ? '' : 'line-clamp-3'" class="max-w-3xl text-sm leading-relaxed font-bold whitespace-pre-line text-ink-500">{{ $project->description }}</p>
                                                <button type="button" x-cloak x-show="clamped || open" x-on:click="open = ! open" class="micro-label mt-2 text-brand-700 hover:text-brand-900" x-text="open ? @js(__('site.show_less')) : @js(__('site.read_more'))"></button>
                                            </div>
                                        @endif

                                        @if ($project->sponsor)
                                            <p class="micro-label flex items-center gap-2 text-ink-400">
                                                <svg class="size-3.5 shrink-0 text-brand-700/40" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                                                {{ $project->sponsor }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($logo = media_url($project->logo))
                                        <div class="flex shrink-0 items-center transition-transform group-hover:scale-105 md:w-40 md:justify-center md:p-2">
                                            <img src="{{ $logo }}" alt="{{ $project->sponsor }}" loading="lazy" class="h-10 w-auto max-w-[10rem] object-contain md:h-auto md:max-h-24 md:w-full">
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>
    </div>
</section>
