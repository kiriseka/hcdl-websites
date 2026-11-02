@props(['member'])

<article class="group card relative flex flex-col overflow-hidden hover:-translate-y-0.5 hover:shadow-lg hover:shadow-ink-950/5">
    <div class="aspect-[4/5] overflow-hidden bg-ink-100">
        <x-site.member-photo :member="$member" class="size-full transition duration-500 group-hover:scale-[1.03]" />
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h4 class="text-lg font-bold tracking-tight text-ink-950">
            <a href="{{ route('members.show', $member) }}" class="after:absolute after:inset-0">{{ $member->name }}</a>
        </h4>
        @if ($member->position)
            <p class="mt-0.5 text-sm text-brand-700">{{ $member->position }}</p>
        @endif
        @if ($member->interests)
            <p class="mt-3 text-xs font-semibold tracking-wide text-ink-400 uppercase">{{ __('site.members.interests') }}</p>
            <p class="mt-1 text-sm text-ink-700">{{ $member->interests }}</p>
        @endif
        @if ($email = $member->emailAddresses()[0] ?? null)
            <a href="mailto:{{ $email }}" class="relative z-10 mt-auto inline-flex items-center gap-1.5 truncate pt-4 text-sm text-ink-500 hover:text-brand-700">
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                <span class="truncate">{{ $email }}</span>
            </a>
        @endif
    </div>
</article>
