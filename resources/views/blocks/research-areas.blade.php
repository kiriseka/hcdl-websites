<section class="py-12 sm:py-16">
    <div class="container-page">
        <x-site.section-heading
            :eyebrow="localized($data['eyebrow'] ?? null)"
            :heading="localized($data['heading'] ?? null)"
            :intro="localized($data['intro'] ?? null)"
        />

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($areas as $area)
                <article class="card group flex flex-col overflow-hidden hover:shadow-lg hover:shadow-ink-950/5">
                    @if ($image = media_url($area->image))
                        <div class="grid aspect-[16/10] place-items-center overflow-hidden border-b border-ink-100 bg-white p-6">
                            <img src="{{ $image }}" alt="" loading="lazy" class="max-h-full object-contain">
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-6 sm:p-7">
                        <span class="font-mono text-sm font-semibold text-brand-600">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-2 text-xl font-bold tracking-tight text-ink-950">{{ $area->title }}</h3>
                        @if ($area->description)
                            <p class="mt-3 text-[0.95rem] leading-relaxed whitespace-pre-line text-ink-600">{{ $area->description }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
