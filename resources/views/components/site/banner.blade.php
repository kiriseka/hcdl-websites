@props(['title', 'eyebrow' => null, 'subtitle' => null, 'image' => null])

<section class="relative isolate overflow-hidden bg-ink-950 text-white">
    @if ($image)
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 size-full object-cover opacity-35">
    @endif
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(60rem_30rem_at_100%_0%,rgb(149_55_53/0.55),transparent_70%)]" aria-hidden="true"></div>
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,rgb(255_255_255/0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgb(255_255_255/0.05)_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] [mask-image:linear-gradient(to_bottom,black,transparent)]" aria-hidden="true"></div>

    <div class="container-page py-12 sm:py-16 lg:py-20">
        @if ($eyebrow)
            <p class="text-xs font-semibold tracking-[0.18em] text-brand-300 uppercase">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 max-w-4xl text-3xl font-bold tracking-tight text-balance sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-base text-pretty text-ink-300 sm:text-lg">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
