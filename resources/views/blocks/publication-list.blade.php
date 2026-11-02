@php
    $showSearch = $data['show_search'] ?? true;
@endphp

<section class="py-12 sm:py-16" x-data="publicationFilter">
    <div class="container-page max-w-5xl!">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" />

        @if ($showSearch)
            <div class="sticky top-[4.5rem] z-10 -mx-4 mb-8 bg-paper/90 px-4 py-3 backdrop-blur sm:mx-0 sm:rounded-2xl sm:px-0 lg:top-[5rem]">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative flex-1">
                        <span class="sr-only">{{ __('site.publications.search') }}</span>
                        <svg class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-ink-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd"/></svg>
                        <input
                            type="search"
                            x-model.debounce.150ms="query"
                            placeholder="{{ __('site.publications.search') }}"
                            class="w-full rounded-full border-0 bg-white py-3 pr-4 pl-11 text-sm shadow-sm ring-1 ring-ink-200 placeholder:text-ink-400 focus:ring-2 focus:ring-brand-600 focus:outline-none"
                        >
                    </label>
                    <label class="sm:w-44">
                        <span class="sr-only">{{ __('site.publications.all_years') }}</span>
                        <select x-model="year" class="w-full rounded-full border-0 bg-white px-4 py-3 text-sm shadow-sm ring-1 ring-ink-200 focus:ring-2 focus:ring-brand-600 focus:outline-none">
                            <option value="">{{ __('site.publications.all_years') }}</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>
        @endif

        @if ($categories->count() > 1)
            <nav class="mb-10 flex flex-wrap gap-2" aria-label="Categories">
                @foreach ($categories as $category)
                    <a href="#publications-{{ $category->id }}" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:text-brand-700 hover:ring-brand-200">
                        {{ $category->name }} <span class="text-ink-400">{{ $category->publications->count() }}</span>
                    </a>
                @endforeach
            </nav>
        @endif

        <div class="space-y-14">
            @foreach ($categories as $category)
                <div id="publications-{{ $category->id }}">
                    <div class="mb-5 flex items-center gap-4">
                        <h3 class="text-lg font-bold tracking-tight text-ink-950 sm:text-xl">{{ $category->name }}</h3>
                        <span class="h-px flex-1 bg-ink-200" aria-hidden="true"></span>
                        <span class="text-sm text-ink-400">{{ trans_choice('site.publications.count', $category->publications->count()) }}</span>
                    </div>

                    <ol class="divide-y divide-ink-200/70 overflow-hidden rounded-2xl bg-white ring-1 ring-ink-200/70">
                        @foreach ($category->publications as $publication)
                            <li
                                class="flex gap-4 p-4 sm:gap-5 sm:p-5"
                                data-year="{{ $publication->year }}"
                                data-search="{{ Str::lower(strip_tags($publication->citation)) }}"
                                x-show="matches($el)"
                            >
                                <span class="w-8 shrink-0 pt-0.5 text-right font-mono text-sm font-semibold text-ink-400 tabular-nums">{{ $category->publications->count() - $loop->index }}</span>
                                <div class="min-w-0 flex-1">
                                    <div class="text-[0.95rem] leading-relaxed text-ink-800 [&_a]:text-brand-700 [&_a]:underline [&_em]:text-ink-950 [&_i]:text-ink-950">
                                        {!! str($publication->citation)->sanitizeHtml() !!}
                                    </div>
                                    @if ($publication->link_url || $publication->file)
                                        <div class="mt-2 flex gap-2">
                                            @if ($publication->link_url)
                                                <a href="{{ $publication->link_url }}" target="_blank" rel="noopener" class="rounded-full bg-ink-100 px-2.5 py-0.5 text-xs font-semibold text-ink-700 hover:bg-brand-50 hover:text-brand-800">{{ __('site.publications.link') }} ↗</a>
                                            @endif
                                            @if ($publication->file)
                                                <a href="{{ media_url($publication->file) }}" target="_blank" rel="noopener" class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-800 hover:bg-brand-100">{{ __('site.publications.pdf') }}</a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                @if ($publication->year)
                                    <span class="hidden shrink-0 pt-0.5 text-sm font-medium text-ink-400 tabular-nums sm:block">{{ $publication->year }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>

        @if ($showSearch)
            <div x-cloak x-show="(query !== '' || year !== '') && ! hasResults()" class="mt-8 rounded-2xl bg-white p-8 text-center ring-1 ring-ink-200/70">
                <p class="text-ink-600">{{ __('site.publications.no_results') }}</p>
                <button type="button" x-on:click="reset()" class="btn btn-secondary mt-4">{{ __('site.publications.reset') }}</button>
            </div>
        @endif
    </div>
</section>
