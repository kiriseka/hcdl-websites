@php
    use App\Models\SiteSetting;

    $address = SiteSetting::text('address');
    $phone = SiteSetting::get('phone');
    $email = SiteSetting::get('email');
    $mapUrl = SiteSetting::get('map_embed_url');
    $showMap = ($data['show_map'] ?? true) && filled($mapUrl);
    $heading = localized($data['heading'] ?? null);
    $cardCount = collect([$address, $phone, $email])->filter()->count();
@endphp

<section class="relative isolate overflow-hidden bg-ink-950 py-24 sm:py-32">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-grid-invert" aria-hidden="true"></div>
    <div class="absolute -bottom-40 left-1/2 -z-10 size-[40rem] -translate-x-1/2 rounded-full bg-brand-700/15 blur-[160px]" aria-hidden="true"></div>

    <div class="container-page max-w-5xl!">
        <x-site.section-heading
            :eyebrow="$heading ? __('site.contact.eyebrow') : null"
            :heading="$heading"
            :intro="localized($data['intro'] ?? null)"
            align="center"
            dark
        />

        <div @class([
            'grid grid-cols-1 gap-6 text-center',
            'md:grid-cols-2' => $cardCount === 2,
            'md:grid-cols-3' => $cardCount >= 3,
        ]) data-reveal>
            @if ($address)
                <div class="flex flex-col items-center rounded-[2.5rem] border border-white/10 bg-white/5 p-10 backdrop-blur-xl transition-colors hover:bg-white/10">
                    <svg class="mb-6 size-8 text-brand-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <h3 class="micro-label text-white/40">{{ __('site.contact.address') }}</h3>
                    <p class="mt-3 text-sm leading-relaxed font-bold whitespace-pre-line text-white">{{ $address }}</p>
                    <a href="https://map.naver.com/p/search/{{ rawurlencode(SiteSetting::get('address.ko') ?? $address) }}" target="_blank" rel="noopener" class="micro-label mt-5 text-brand-400 transition-colors hover:text-white">{{ __('site.contact.directions') }} →</a>
                </div>
            @endif
            @if ($phone)
                <div class="flex flex-col items-center rounded-[2.5rem] border border-white/10 bg-white/5 p-10 backdrop-blur-xl transition-colors hover:bg-white/10">
                    <svg class="mb-6 size-8 text-brand-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                    <h3 class="micro-label text-white/40">{{ __('site.contact.phone') }}</h3>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="mt-3 text-lg font-bold tracking-tight text-white transition-colors hover:text-brand-400">{{ $phone }}</a>
                </div>
            @endif
            @if ($email)
                <div class="flex flex-col items-center rounded-[2.5rem] border border-white/10 bg-white/5 p-10 backdrop-blur-xl transition-colors hover:bg-white/10">
                    <svg class="mb-6 size-8 text-brand-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    <h3 class="micro-label text-white/40">{{ __('site.contact.email') }}</h3>
                    <a href="mailto:{{ $email }}" class="mt-3 max-w-full truncate text-lg font-bold tracking-tight text-white transition-colors hover:text-brand-400">{{ $email }}</a>
                </div>
            @endif
        </div>

        @if ($email)
            <div class="mt-14 text-center">
                <a href="mailto:{{ $email }}" class="btn btn-light">{{ __('site.contact.send_email') }}</a>
            </div>
        @endif

        @if ($showMap)
            <div class="mt-16 overflow-hidden rounded-[2.5rem] border border-white/10 bg-white/5" data-reveal>
                <iframe src="{{ $mapUrl }}" class="aspect-[4/3] w-full border-0 sm:aspect-[16/9]" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Map"></iframe>
            </div>
        @endif
    </div>
</section>
