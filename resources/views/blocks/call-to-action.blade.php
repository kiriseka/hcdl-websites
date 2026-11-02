<section class="py-12 sm:py-16">
    <div class="container-page">
        <div class="relative isolate overflow-hidden rounded-3xl bg-brand-700 px-6 py-10 text-white sm:px-12 sm:py-14">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(40rem_20rem_at_100%_0%,rgb(255_255_255/0.16),transparent_60%)]" aria-hidden="true"></div>
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold tracking-tight text-balance sm:text-3xl">{{ localized($data['heading'] ?? null) }}</h2>
                    @if ($text = localized($data['text'] ?? null))
                        <p class="mt-3 text-brand-100">{{ $text }}</p>
                    @endif
                </div>
                @if (filled($data['button_url'] ?? null) && ($label = localized($data['button_label'] ?? null)))
                    <a href="{{ $data['button_url'] }}" class="btn shrink-0 bg-white px-6 py-3 text-base text-brand-800 hover:bg-brand-50">{{ $label }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
