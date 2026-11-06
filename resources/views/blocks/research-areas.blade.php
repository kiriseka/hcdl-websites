<section class="relative isolate overflow-hidden border-b border-ink-100 bg-white py-24 sm:py-32">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-dots opacity-25" aria-hidden="true"></div>
    <div class="absolute -top-24 -right-24 -z-10 size-96 rounded-full bg-brand-700/10 blur-[120px]" aria-hidden="true"></div>

    <div class="container-page">
        <x-site.section-heading
            :eyebrow="localized($data['eyebrow'] ?? null)"
            :heading="localized($data['heading'] ?? null)"
            :intro="localized($data['intro'] ?? null)"
            align="center"
            class="mb-20!"
        />

        <div class="space-y-24 lg:space-y-40">
            @foreach ($areas as $area)
                @php($image = media_url($area->image))
                <article
                    data-reveal
                    @class([
                        'flex flex-col items-center gap-12 lg:gap-24',
                        'lg:flex-row' => $loop->odd,
                        'lg:flex-row-reverse' => $loop->even,
                    ])
                >
                    <div @class(['w-full', 'lg:w-1/2' => $image, 'max-w-3xl' => ! $image])>
                        <p class="font-mono text-sm font-black text-brand-700">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <div class="mt-4 mb-10 h-0.5 w-12 bg-brand-700" aria-hidden="true"></div>
                        <h3 class="text-2xl leading-tight font-black text-ink-900 md:text-3xl">{{ $area->title }}</h3>
                        @if ($area->description)
                            <p class="mt-8 text-lg leading-relaxed font-medium whitespace-pre-line text-ink-500 md:text-xl">{{ \App\Support\Highlight::text($area->description) }}</p>
                        @endif
                    </div>

                    @if ($image)
                        <div class="w-full lg:w-1/2">
                            <img src="{{ $image }}" alt="" loading="lazy" class="block h-auto w-full">
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
