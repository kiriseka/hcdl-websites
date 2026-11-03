@php
    $columns = [2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4'][(int) ($data['columns'] ?? 3)] ?? 'lg:grid-cols-3';
@endphp

<section class="py-20 sm:py-28">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" :intro="localized($data['intro'] ?? null)" align="center" />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:gap-8 {{ $columns }}" data-reveal>
            @foreach ($data['items'] ?? [] as $item)
                <article class="group card card-hover relative flex flex-col overflow-hidden rounded-[2.5rem]">
                    @if ($image = media_url($item['image'] ?? null))
                        <div class="aspect-[16/10] overflow-hidden bg-ink-100">
                            <img src="{{ $image }}" alt="" loading="lazy" class="size-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-8">
                        <h3 class="text-xl leading-tight font-black tracking-tight text-ink-900 transition-colors group-hover:text-brand-700">
                            @if (filled($item['url'] ?? null))
                                <a href="{{ $item['url'] }}" class="after:absolute after:inset-0">{{ localized($item['title'] ?? null) }}</a>
                            @else
                                {{ localized($item['title'] ?? null) }}
                            @endif
                        </h3>
                        @if ($text = localized($item['text'] ?? null))
                            <p class="mt-3 text-sm leading-relaxed font-medium whitespace-pre-line text-ink-500">{{ $text }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
