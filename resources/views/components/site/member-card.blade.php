@props(['member'])

<article class="group relative flex flex-col bg-ink-950 ring-1 ring-ink-800 transition-colors duration-300 hover:bg-ink-900">
    <div class="aspect-[4/5] overflow-hidden bg-white/5">
        <x-site.member-photo :member="$member" class="size-full opacity-90 transition duration-700 group-hover:scale-105 group-hover:opacity-100" />
    </div>
    <div class="flex flex-1 flex-col p-5 sm:p-8">
        <h4 class="text-lg font-black text-white sm:text-xl">
            <a href="{{ route('members.show', $member) }}" class="after:absolute after:inset-0">{{ $member->name }}</a>
        </h4>
        @if ($member->position)
            <p class="micro-label mt-1.5 text-brand-400">{{ $member->position }}</p>
        @endif

        @if ($member->interests || $member->email)
            <div class="mt-6 space-y-4 border-t border-white/10 pt-6">
                @if ($member->interests)
                    <div class="space-y-1">
                        <p class="text-[9px] font-black tracking-widest text-white/30 uppercase">{{ __('site.members.interests') }}</p>
                        <p class="text-xs font-bold text-white/70">{{ $member->interests }}</p>
                    </div>
                @endif
                @if ($email = $member->emailAddresses()[0] ?? null)
                    <div class="space-y-1">
                        <p class="text-[9px] font-black tracking-widest text-white/30 uppercase">{{ __('site.members.email') }}</p>
                        <a href="mailto:{{ $email }}" class="relative z-10 block truncate text-xs font-bold text-white/50 transition-colors hover:text-white">{{ $email }}</a>
                    </div>
                @endif
            </div>
        @endif
    </div>
</article>
