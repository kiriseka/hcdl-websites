@props(['member'])

@php
    // The interests and the profile sections are laid out as cells, split across two columns.
    $cells = collect($member->interests ? [['heading' => __('site.members.interests'), 'text' => $member->interests]] : [])
        ->concat(collect($member->sections ?? [])->map(fn (array $section): array => [
            'heading' => localized($section['heading'] ?? null),
            'html' => localized($section['body'] ?? null),
        ]));
    $columns = $cells->split(2)->filter(fn ($column) => $column->isNotEmpty());
@endphp

<div @class(['panel-dark flex flex-col lg:flex-row', 'mx-auto max-w-sm' => $columns->isEmpty()]) data-reveal>
    <aside @class(['flex flex-col', 'border-b border-white/10 lg:w-[24%] lg:shrink-0 lg:border-r lg:border-b-0' => $columns->isNotEmpty()])>
        <div class="aspect-[4/5] shrink-0 overflow-hidden bg-white/5">
            <x-site.member-photo :member="$member" class="size-full" />
        </div>
        <div class="space-y-6 p-8">
            <div>
                <h2 class="text-2xl font-black text-white">{{ $member->name }}</h2>
                @if ($member->position)
                    <p class="micro-label mt-1.5 text-brand-400">{{ $member->position }}</p>
                @endif
                @if ($member->group)
                    <p class="mt-1 text-[10px] font-bold tracking-widest text-white/40 uppercase">{{ $member->group->name }}</p>
                @endif
                @if ($member->affiliation)
                    <p class="mt-3 text-xs font-bold whitespace-pre-line text-white/50">{{ $member->affiliation }}</p>
                @endif
            </div>

            @if ($member->email || $member->phone)
                <dl class="space-y-3 border-t border-white/10 pt-6 text-xs font-bold text-white/70">
                    @if ($member->phone)
                        <div class="flex items-center gap-3">
                            <dt>
                                <span class="sr-only">{{ __('site.members.phone') }}</span>
                                <svg class="size-3.5 text-white/30" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                            </dt>
                            <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}" class="transition-colors hover:text-white">{{ $member->phone }}</a></dd>
                        </div>
                    @endif
                    @foreach ($member->emailAddresses() as $address)
                        <div class="flex items-center gap-3">
                            <dt>
                                <span class="sr-only">{{ __('site.members.email') }}</span>
                                <svg class="size-3.5 text-white/30" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                            </dt>
                            <dd class="min-w-0"><a href="mailto:{{ $address }}" class="block truncate transition-colors hover:text-white">{{ $address }}</a></dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            @if (filled($member->links))
                <div class="flex flex-wrap gap-2">
                    @foreach ($member->links as $link)
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="rounded-full border border-white/10 px-3 py-1 text-[10px] font-black tracking-widest text-white/70 uppercase transition-colors hover:border-brand-500 hover:text-white">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    @foreach ($columns as $column)
        <div @class([
            'min-w-0 flex-1 divide-y divide-white/10',
            'border-b border-white/10 lg:border-r lg:border-b-0' => ! $loop->last,
        ])>
            @foreach ($column as $cell)
                <section class="space-y-4 p-8">
                    <h3 class="text-xs font-black tracking-widest text-white/50 uppercase">{{ $cell['heading'] }}</h3>
                    @isset($cell['text'])
                        <p class="text-sm leading-relaxed font-bold text-white/90">{{ $cell['text'] }}</p>
                    @else
                        <x-site.rich :html="$cell['html']" class="rich-text-invert" />
                    @endisset
                </section>
            @endforeach
        </div>
    @endforeach
</div>
