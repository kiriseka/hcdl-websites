@if ($stats->isNotEmpty())
    <section class="relative isolate overflow-hidden bg-ink-950 py-20 text-white sm:py-24">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-invert" aria-hidden="true"></div>
        <div class="absolute top-1/2 left-1/2 -z-10 h-full w-full -translate-x-1/2 -translate-y-1/2 bg-gradient-to-br from-brand-700/20 via-transparent to-transparent blur-[160px]" aria-hidden="true"></div>

        <div class="container-page" data-reveal>
            @if ($heading = localized($data['heading'] ?? null))
                <h2 class="mb-14 text-center text-xl font-black tracking-[0.2em] text-white uppercase md:text-2xl">{{ $heading }}</h2>
            @endif
            <dl @class([
                'grid grid-cols-2 gap-px',
                'lg:grid-cols-3' => $stats->count() === 3,
                'lg:grid-cols-4' => $stats->count() >= 4,
            ])>
                @foreach ($stats as $stat)
                    <div class="flex flex-col-reverse gap-3 bg-ink-950 p-5 ring-1 ring-ink-800 transition-colors hover:bg-white/5 sm:p-10">
                        <dt class="micro-label text-white/40">{{ $stat['label'] }}</dt>
                        <dd class="text-[clamp(1.5rem,8.5vw,2.25rem)] font-black tracking-tight tabular-nums [overflow-wrap:normal] sm:text-5xl lg:text-[clamp(2.5rem,4.2vw,3.75rem)]">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
@endif
