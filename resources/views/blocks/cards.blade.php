@php
    $columns = [2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4'][(int) ($data['columns'] ?? 3)] ?? 'lg:grid-cols-3';
@endphp

<section class="py-12 sm:py-16">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" :intro="localized($data['intro'] ?? null)" />

        <div class="grid gap-5 sm:grid-cols-2 {{ $columns }}">
            @foreach ($data['items'] ?? [] as $item)
                <article class="group card relative flex flex-col overflow-hidden hover:shadow-lg hover:shadow-ink-950/5">
                    @if ($image = media_url($item['image'] ?? null))
                        <div class="aspect-[16/10] overflow-hidden bg-ink-100">
                            <img src="{{ $image }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-lg font-bold tracking-tight text-ink-950">
                            @if (filled($item['url'] ?? null))
                                <a href="{{ $item['url'] }}" class="after:absolute after:inset-0">{{ localized($item['title'] ?? null) }}</a>
                            @else
                                {{ localized($item['title'] ?? null) }}
                            @endif
                        </h3>
                        @if ($text = localized($item['text'] ?? null))
                            <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-ink-600">{{ $text }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
