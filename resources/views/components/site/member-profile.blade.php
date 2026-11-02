@props(['member'])

<div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
    <aside class="lg:col-span-4">
        <div class="card overflow-hidden lg:sticky lg:top-24">
            <div class="aspect-[4/5] bg-ink-100">
                <x-site.member-photo :member="$member" class="size-full" />
            </div>
            <div class="space-y-4 p-6">
                <div>
                    @if ($member->group)
                        <p class="eyebrow">{{ $member->group->name }}</p>
                    @endif
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-950">{{ $member->name }}</h2>
                    @if ($member->position)
                        <p class="mt-1 font-medium text-brand-700">{{ $member->position }}</p>
                    @endif
                </div>
                @if ($member->affiliation)
                    <p class="text-sm whitespace-pre-line text-ink-600">{{ $member->affiliation }}</p>
                @endif
                <dl class="space-y-2 border-t border-ink-100 pt-4 text-sm">
                    @if ($member->email)
                        <div class="flex gap-3">
                            <dt class="w-14 shrink-0 text-ink-400">{{ __('site.members.email') }}</dt>
                            <dd class="min-w-0 space-y-0.5">
                                @foreach ($member->emailAddresses() as $address)
                                    <a href="mailto:{{ $address }}" class="block truncate text-ink-800 hover:text-brand-700">{{ $address }}</a>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                    @if ($member->phone)
                        <div class="flex gap-3">
                            <dt class="w-14 shrink-0 text-ink-400">{{ __('site.members.phone') }}</dt>
                            <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}" class="text-ink-800 hover:text-brand-700">{{ $member->phone }}</a></dd>
                        </div>
                    @endif
                </dl>
                @if (filled($member->links))
                    <div class="flex flex-wrap gap-2">
                        @foreach ($member->links as $link)
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="rounded-full bg-ink-100 px-3 py-1 text-xs font-medium text-ink-700 hover:bg-brand-50 hover:text-brand-800">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </aside>

    <div class="space-y-10 lg:col-span-8">
        @if ($member->interests)
            <section>
                <h3 class="eyebrow">{{ __('site.members.interests') }}</h3>
                <p class="mt-3 text-lg text-ink-800">{{ $member->interests }}</p>
            </section>
        @endif

        @foreach ($member->sections ?? [] as $section)
            <section class="border-t border-ink-200/70 pt-8 first:border-t-0 first:pt-0">
                <h3 class="text-xl font-bold tracking-tight text-ink-950">{{ localized($section['heading'] ?? null) }}</h3>
                <x-site.rich :html="localized($section['body'] ?? null)" class="mt-4" />
            </section>
        @endforeach
    </div>
</div>
