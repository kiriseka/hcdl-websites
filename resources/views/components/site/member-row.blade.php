@props(['member'])

<article class="group relative flex flex-col bg-ink-950 p-6 ring-1 ring-ink-800 transition-colors duration-300 hover:bg-ink-900 sm:p-8">
    <div class="flex items-center gap-5">
        <a href="{{ route('members.show', $member) }}" class="block size-20 shrink-0 overflow-hidden rounded-full bg-white/5 ring-1 ring-white/10 sm:size-24">
            <x-site.member-photo :member="$member" class="size-full object-top transition duration-700 group-hover:scale-105" />
        </a>
        <div class="min-w-0">
            <h4 class="text-xl font-black text-white">
                <a href="{{ route('members.show', $member) }}" class="transition-colors hover:text-brand-400">{{ $member->name }}</a>
            </h4>
            @if ($member->position)
                <p class="micro-label mt-1.5 text-brand-400">{{ $member->position }}</p>
            @endif
        </div>
    </div>

    @if ($member->graduation_year || $member->email)
        <div class="mt-6 flex flex-wrap items-center gap-2">
            @if ($member->graduation_year)
                <span class="rounded-full border border-brand-500/20 bg-brand-700/15 px-3 py-1 text-[10px] font-black tracking-widest text-brand-300 uppercase tabular-nums">{{ __('site.members.graduated', ['year' => $member->graduation_year]) }}</span>
            @endif
            @if ($email = $member->emailAddresses()[0] ?? null)
                <a href="mailto:{{ $email }}" class="inline-flex max-w-full items-center gap-1.5 rounded-full border border-white/10 px-3 py-1 text-[11px] font-bold text-white/50 transition-colors hover:text-white">
                    <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    <span class="truncate">{{ $email }}</span>
                </a>
            @endif
        </div>
    @endif

    @if ($member->interests)
        <div class="mt-4 flex flex-wrap gap-1.5">
            @foreach (preg_split('/\s*[,·]\s*/u', $member->interests, -1, PREG_SPLIT_NO_EMPTY) as $interest)
                <span class="rounded-md border border-white/10 px-2 py-0.5 text-[11px] font-bold text-white/60">{{ $interest }}</span>
            @endforeach
        </div>
    @endif

    @if (filled($member->sections))
        <div class="mt-6 flex-1 space-y-5 border-t border-white/10 pt-6">
            @foreach ($member->sections as $section)
                <div>
                    <p class="micro-label text-white/40">{{ localized($section['heading'] ?? null) }}</p>
                    <x-site.rich :html="localized($section['body'] ?? null)" class="rich-text-invert mt-2" />
                </div>
            @endforeach
        </div>
    @endif
</article>
