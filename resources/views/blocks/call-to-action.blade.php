<section class="py-16 sm:py-24">
    <div class="container-page">
        <div class="relative isolate overflow-hidden rounded-[3rem] bg-ink-950 px-8 py-14 text-white sm:px-16 sm:py-20" data-reveal>
            <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-invert" aria-hidden="true"></div>
            <div class="absolute -top-24 -right-24 -z-10 size-96 rounded-full bg-brand-700/30 blur-[120px]" aria-hidden="true"></div>
            <div class="flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-3xl leading-tight font-black tracking-tight text-balance md:text-5xl">{{ localized($data['heading'] ?? null) }}</h2>
                    @if ($text = localized($data['text'] ?? null))
                        <p class="mt-5 text-lg font-medium text-white/50">{{ $text }}</p>
                    @endif
                </div>
                @if (filled($data['button_url'] ?? null) && ($label = localized($data['button_label'] ?? null)))
                    <a href="{{ $data['button_url'] }}" class="btn btn-light shrink-0">{{ $label }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
