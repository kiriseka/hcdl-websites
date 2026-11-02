@php
    $background = media_url($data['background_image'] ?? null);
    $image = media_url($data['image'] ?? null);
@endphp

<section class="relative isolate overflow-hidden {{ $background ? 'bg-ink-950 text-white' : '' }}">
    @if ($background)
        <img src="{{ $background }}" alt="" class="absolute inset-0 -z-20 size-full object-cover opacity-40">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-950 via-ink-950/80 to-transparent" aria-hidden="true"></div>
    @else
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(50rem_28rem_at_90%_-10%,rgb(149_55_53/0.14),transparent_70%),radial-gradient(40rem_24rem_at_-10%_110%,rgb(149_55_53/0.08),transparent_70%)]" aria-hidden="true"></div>
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(rgb(31_29_27/0.07)_1px,transparent_1px)] bg-[size:22px_22px] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)]" aria-hidden="true"></div>
    @endif

    <div class="container-page grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-12 lg:gap-10 lg:py-28">
        <div @class(['lg:col-span-7' => $image, 'lg:col-span-12 max-w-3xl' => ! $image])>
            @if ($eyebrow = localized($data['eyebrow'] ?? null))
                <p @class([
                    'inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold tracking-wide',
                    'bg-white/10 text-white ring-1 ring-white/20' => $background,
                    'bg-white text-brand-800 shadow-sm ring-1 ring-brand-100' => ! $background,
                ])>
                    <span class="size-1.5 rounded-full bg-brand-500" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 @class([
                'mt-5 text-4xl leading-[1.1] font-extrabold tracking-tight text-balance sm:text-5xl lg:text-6xl',
                'text-ink-950' => ! $background,
            ])>{{ localized($data['heading'] ?? null) }}</h1>
            @if ($text = localized($data['text'] ?? null))
                <p @class(['mt-6 max-w-2xl text-lg leading-relaxed text-pretty sm:text-xl', 'text-ink-200' => $background, 'text-ink-600' => ! $background])>{{ $text }}</p>
            @endif
            @if (filled($data['buttons'] ?? null))
                <div class="mt-9 flex flex-wrap gap-3">
                    @foreach ($data['buttons'] as $button)
                        <a href="{{ $button['url'] }}" @class(['btn px-6 py-3 text-base', 'btn-primary' => ($button['style'] ?? 'primary') === 'primary', 'btn-secondary' => ($button['style'] ?? 'primary') !== 'primary'])>
                            {{ localized($button['label'] ?? null) }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($image)
            <div class="lg:col-span-5">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <div class="absolute -inset-4 -z-10 rounded-[2.5rem] bg-gradient-to-br from-brand-100 via-white to-ink-100 blur-2xl" aria-hidden="true"></div>
                    <div class="rounded-[2rem] bg-white p-6 shadow-2xl ring-1 shadow-ink-950/10 ring-ink-200/70 sm:p-10">
                        <img src="{{ $image }}" alt="{{ localized($data['heading'] ?? null) }}" class="mx-auto w-full object-contain">
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
