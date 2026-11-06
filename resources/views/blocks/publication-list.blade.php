@php
    $showSearch = $data['show_search'] ?? true;
    $showSidebar = $showSearch || $categories->count() > 1;
@endphp

<section class="bg-ink-50 py-16 sm:py-20" x-data="publicationFilter">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" />

        <div class="flex flex-col gap-12 lg:flex-row">
            @if ($showSidebar)
                <aside class="lg:w-80 lg:shrink-0">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        @if ($showSearch)
                            <div class="space-y-3">
                                <label class="relative block">
                                    <span class="sr-only">{{ __('site.publications.search') }}</span>
                                    <svg class="pointer-events-none absolute top-1/2 left-5 size-4 -translate-y-1/2 text-ink-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd"/></svg>
                                    <input
                                        type="search"
                                        x-model.debounce.150ms="query"
                                        placeholder="{{ __('site.publications.search') }}"
                                        class="w-full rounded-2xl border border-ink-200 bg-white py-4 pr-4 pl-12 text-sm font-medium placeholder:text-ink-400 focus:border-brand-700/40 focus:ring-2 focus:ring-brand-700/20 focus:outline-none"
                                    >
                                </label>
                                <label class="block">
                                    <span class="sr-only">{{ __('site.publications.all_years') }}</span>
                                    <select x-model="year" class="w-full rounded-2xl border border-ink-200 bg-white px-5 py-4 text-sm font-bold text-ink-700 focus:border-brand-700/40 focus:ring-2 focus:ring-brand-700/20 focus:outline-none">
                                        <option value="">{{ __('site.publications.all_years') }}</option>
                                        @foreach ($years as $year)
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                        @endif

                        @if ($categories->count() > 1)
                            <nav class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-1" aria-label="Categories">
                                @foreach ($categories as $category)
                                    <button
                                        type="button"
                                        x-on:click="select('publications-{{ $category->id }}')"
                                        x-bind:aria-pressed="(active === 'publications-{{ $category->id }}').toString()"
                                        class="group flex w-full items-center justify-between gap-4 rounded-2xl border border-ink-200 bg-white p-5 text-left text-ink-500 transition-all duration-300 hover:border-brand-700/30 hover:shadow-lg"
                                        x-bind:class="active === 'publications-{{ $category->id }}' && 'border-ink-900! bg-ink-900! text-white! shadow-xl! shadow-ink-900/20 lg:translate-x-2'"
                                        x-show="hasResultsIn(document.getElementById('publications-{{ $category->id }}'))"
                                    >
                                        <span class="flex min-w-0 items-center gap-4">
                                            <svg
                                                class="size-5 shrink-0 text-ink-300 transition-colors group-hover:text-brand-700"
                                                x-bind:class="active === 'publications-{{ $category->id }}' && 'text-brand-500!'"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"
                                            ><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                                            <span class="text-[11px] leading-tight font-black tracking-widest uppercase">{{ $category->name }}</span>
                                        </span>
                                        <span
                                            class="shrink-0 rounded-lg bg-ink-50 px-2 py-1 text-[10px] font-black text-ink-400 tabular-nums"
                                            x-bind:class="active === 'publications-{{ $category->id }}' && 'bg-white/10! text-white!'"
                                        >{{ $category->publications->count() }}</span>
                                    </button>
                                @endforeach
                            </nav>
                        @endif

                        <p class="flex items-center gap-4 text-[10px] font-black tracking-widest text-ink-400 uppercase">
                            <span class="h-px w-12 bg-ink-200" aria-hidden="true"></span>
                            {{ trans_choice('site.publications.count', $categories->sum(fn ($category) => $category->publications->count())) }}
                        </p>
                    </div>
                </aside>
            @endif

            <div class="min-w-0 flex-1 scroll-mt-28 space-y-20" x-ref="list">
                @foreach ($categories as $category)
                    <div
                        id="publications-{{ $category->id }}"
                        data-category
                        x-show="isFiltering() ? hasResultsIn($el) : active === $el.id"
                        @unless ($loop->first) x-cloak @endunless
                    >
                        <div class="mb-10 flex items-center gap-6">
                            <span class="grid size-16 shrink-0 place-items-center rounded-[2rem] border border-ink-200 bg-white text-brand-700 shadow-sm">
                                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                            </span>
                            <div>
                                <h3 class="text-2xl font-black tracking-tight text-ink-900 uppercase md:text-3xl">{{ $category->name }}</h3>
                                <p class="mt-1 text-[10px] font-black tracking-[0.3em] text-brand-700 uppercase">{{ trans_choice('site.publications.count', $category->publications->count()) }}</p>
                            </div>
                        </div>

                        <ol class="grid grid-cols-1 gap-4">
                            @foreach ($category->publications as $publication)
                                <li
                                    class="group flex flex-col gap-4 rounded-[2rem] border border-ink-200 bg-white p-6 transition-all duration-500 hover:border-brand-700/10 hover:shadow-2xl hover:shadow-ink-900/5 sm:p-8 md:flex-row md:gap-8 md:rounded-[3rem] md:p-10"
                                    data-year="{{ $publication->year }}"
                                    data-search="{{ $publication->searchText() }}"
                                    x-show="matches($el)"
                                >
                                    <div class="shrink-0 md:w-16">
                                        <span class="text-[10px] font-black tracking-widest text-ink-200 uppercase tabular-nums transition-colors group-hover:text-brand-700">#{{ $category->publications->count() - $loop->index }}</span>
                                    </div>

                                    <div class="min-w-0 flex-1 space-y-4 md:space-y-6">
                                        <div class="flex flex-wrap items-center gap-3">
                                            @if ($publication->hasDetails() && $publication->venue)
                                                <span class="rounded-xl border border-brand-700/10 bg-brand-700/5 px-4 py-1.5 text-[10px] font-black text-brand-700">{{ $publication->venue }}</span>
                                            @endif
                                            @if ($publication->year)
                                                <span class="rounded-xl border border-ink-100 bg-ink-50 px-3 py-1.5 text-[10px] font-black text-ink-400 tabular-nums">{{ $publication->year }}</span>
                                            @endif
                                            @if ($publication->hasDetails() && ($publication->volume || $publication->pages))
                                                <span class="text-[10px] font-bold text-ink-300 uppercase tabular-nums">
                                                    {{ collect([
                                                        $publication->volume ? __('site.publications.volume', ['volume' => $publication->volume]) : null,
                                                        $publication->pages ? __('site.publications.pages', ['pages' => $publication->pages]) : null,
                                                    ])->filter()->implode(' / ') }}
                                                </span>
                                            @endif
                                            @if ($publication->hasDetails() && $publication->location)
                                                <span class="text-[10px] font-bold text-ink-300 italic">{{ $publication->location }}</span>
                                            @endif
                                        </div>

                                        @if ($publication->hasDetails())
                                            <h4 class="text-lg leading-tight font-black text-ink-900 transition-colors group-hover:text-brand-700 sm:text-xl md:text-2xl">{{ $publication->title }}</h4>
                                            @if ($publication->authors)
                                                <p class="text-[13px] leading-relaxed font-bold text-ink-500">{{ $publication->authors }}</p>
                                            @endif
                                        @else
                                            <div class="citation">{!! str($publication->citation)->sanitizeHtml() !!}</div>
                                        @endif

                                        @if ($publication->link_url || $publication->file)
                                            <div class="flex flex-wrap gap-2">
                                                @if ($publication->link_url)
                                                    <a href="{{ $publication->link_url }}" target="_blank" rel="noopener" class="rounded-full bg-ink-900 px-4 py-1.5 text-[10px] font-black tracking-widest text-white uppercase transition-colors hover:bg-brand-700">{{ __('site.publications.link') }} ↗</a>
                                                @endif
                                                @if ($publication->file)
                                                    <a href="{{ media_url($publication->file) }}" target="_blank" rel="noopener" class="pill transition-colors hover:bg-brand-700 hover:text-white">{{ __('site.publications.pdf') }}</a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach

                @if ($showSearch)
                    <div x-cloak x-show="isFiltering() && ! hasResults()" class="rounded-[2rem] border border-ink-200 bg-white p-10 text-center">
                        <p class="font-bold text-ink-500">{{ __('site.publications.no_results') }}</p>
                        <button type="button" x-on:click="reset()" class="btn btn-primary mt-6">{{ __('site.publications.reset') }}</button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
