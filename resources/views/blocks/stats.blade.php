@if ($stats->isNotEmpty())
    <section class="py-6 sm:py-10">
        <div class="container-page">
            <div class="relative isolate overflow-hidden rounded-3xl bg-ink-950 px-6 py-10 text-white sm:px-10 sm:py-12">
                <div class="absolute inset-0 -z-10 bg-[radial-gradient(40rem_18rem_at_0%_0%,rgb(149_55_53/0.5),transparent_65%)]" aria-hidden="true"></div>
                @if ($heading = localized($data['heading'] ?? null))
                    <h2 class="mb-8 text-xl font-bold tracking-tight sm:text-2xl">{{ $heading }}</h2>
                @endif
                <dl @class([
                    'grid grid-cols-2 gap-x-6 gap-y-8',
                    'lg:grid-cols-3' => $stats->count() === 3,
                    'lg:grid-cols-4' => $stats->count() >= 4,
                ])>
                    @foreach ($stats as $stat)
                        <div class="border-l border-white/15 pl-5">
                            <dt class="text-sm text-ink-400">{{ $stat['label'] }}</dt>
                            <dd class="mt-1 text-4xl font-extrabold tracking-tight tabular-nums sm:text-5xl">{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>
@endif
