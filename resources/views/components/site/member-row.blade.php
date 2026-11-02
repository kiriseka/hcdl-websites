@props(['member'])

<article class="card group relative flex flex-col overflow-hidden">
    <div class="h-24 bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900" aria-hidden="true">
        <div class="size-full bg-[radial-gradient(circle_at_20%_20%,rgb(255_255_255/0.12),transparent_55%)]"></div>
    </div>

    <div class="-mt-16 flex flex-col items-center px-6 text-center">
        <a href="{{ route('members.show', $member) }}" class="block size-32 overflow-hidden rounded-full bg-ink-100 shadow-lg ring-4 shadow-ink-950/10 ring-white">
            <x-site.member-photo :member="$member" class="size-full object-top transition duration-500 group-hover:scale-105" />
        </a>

        <h4 class="mt-4 text-xl font-bold tracking-tight text-ink-950">
            <a href="{{ route('members.show', $member) }}" class="hover:text-brand-700">{{ $member->name }}</a>
        </h4>

        @if ($member->position)
            <p class="mt-1 text-sm font-medium text-brand-700">{{ $member->position }}</p>
        @endif

        <div class="mt-3 flex flex-wrap items-center justify-center gap-2 text-sm">
            @if ($member->graduation_year)
                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800 tabular-nums">{{ __('site.members.graduated', ['year' => $member->graduation_year]) }}</span>
            @endif
            @if ($email = $member->emailAddresses()[0] ?? null)
                <a href="mailto:{{ $email }}" class="inline-flex max-w-full items-center gap-1.5 rounded-full bg-ink-100 px-3 py-1 text-xs text-ink-600 hover:bg-brand-50 hover:text-brand-800">
                    <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    <span class="truncate">{{ $email }}</span>
                </a>
            @endif
        </div>

        @if ($member->interests)
            <div class="mt-4 flex flex-wrap justify-center gap-1.5">
                @foreach (preg_split('/\s*[,·]\s*/u', $member->interests, -1, PREG_SPLIT_NO_EMPTY) as $interest)
                    <span class="rounded-md border border-ink-200 px-2 py-0.5 text-xs text-ink-600">{{ $interest }}</span>
                @endforeach
            </div>
        @endif
    </div>

    @if (filled($member->sections))
        <div class="mt-6 flex-1 space-y-5 border-t border-ink-100 bg-ink-50/60 px-6 py-5">
            @foreach ($member->sections as $section)
                <div>
                    <p class="text-xs font-semibold tracking-wide text-ink-400 uppercase">{{ localized($section['heading'] ?? null) }}</p>
                    <x-site.rich :html="localized($section['body'] ?? null)" class="prose-sm mt-1.5" />
                </div>
            @endforeach
        </div>
    @else
        <div class="pb-6"></div>
    @endif
</article>
