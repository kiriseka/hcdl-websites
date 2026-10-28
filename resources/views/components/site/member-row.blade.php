@props(['member'])

<article class="card flex flex-col gap-5 p-5 sm:flex-row sm:gap-7 sm:p-6">
    <a href="{{ route('members.show', $member) }}" class="block w-28 shrink-0 overflow-hidden rounded-xl bg-ink-100 sm:w-36">
        <x-site.member-photo :member="$member" class="aspect-[3/4] w-full" />
    </a>
    <div class="min-w-0 flex-1">
        <h4 class="text-xl font-bold tracking-tight text-ink-950">
            <a href="{{ route('members.show', $member) }}" class="hover:text-brand-700">{{ $member->name }}</a>
        </h4>
        <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-ink-500">
            @if ($member->position)
                <span class="text-brand-700">{{ $member->position }}</span>
            @endif
            @if ($member->graduation_year)
                <span>{{ __('site.members.graduated', ['year' => $member->graduation_year]) }}</span>
            @endif
            @if ($email = $member->emailAddresses()[0] ?? null)
                <a href="mailto:{{ $email }}" class="hover:text-brand-700">{{ $email }}</a>
            @endif
        </div>
        @if ($member->interests)
            <p class="mt-4 text-xs font-semibold tracking-wide text-ink-400 uppercase">{{ __('site.members.interests') }}</p>
            <p class="mt-1 text-sm text-ink-700">{{ $member->interests }}</p>
        @endif
        @foreach ($member->sections ?? [] as $section)
            <div class="mt-4">
                <p class="text-xs font-semibold tracking-wide text-ink-400 uppercase">{{ localized($section['heading'] ?? null) }}</p>
                <x-site.rich :html="localized($section['body'] ?? null)" class="prose-sm mt-1" />
            </div>
        @endforeach
    </div>
</article>
