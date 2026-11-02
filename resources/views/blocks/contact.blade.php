@php
    use App\Models\SiteSetting;

    $address = SiteSetting::text('address');
    $phone = SiteSetting::get('phone');
    $email = SiteSetting::get('email');
    $mapUrl = SiteSetting::get('map_embed_url');
    $showMap = ($data['show_map'] ?? true) && filled($mapUrl);
@endphp

<section class="py-12 sm:py-16">
    <div class="container-page">
        <x-site.section-heading :heading="localized($data['heading'] ?? null)" :intro="localized($data['intro'] ?? null)" />

        <div @class(['grid gap-6', 'lg:grid-cols-5' => $showMap])>
            <div @class(['grid gap-4', 'lg:col-span-2 content-start' => $showMap, 'sm:grid-cols-3' => ! $showMap])>
                @if ($address)
                    <div class="card p-6">
                        <p class="eyebrow">{{ __('site.contact.address') }}</p>
                        <p class="mt-3 leading-relaxed whitespace-pre-line text-ink-800">{{ $address }}</p>
                        <a href="https://map.naver.com/p/search/{{ rawurlencode(SiteSetting::get('address.ko') ?? $address) }}" target="_blank" rel="noopener" class="mt-4 inline-flex text-sm font-semibold text-brand-700 hover:text-brand-800">{{ __('site.contact.directions') }} →</a>
                    </div>
                @endif
                @if ($phone)
                    <div class="card p-6">
                        <p class="eyebrow">{{ __('site.contact.phone') }}</p>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="mt-3 block text-lg font-semibold text-ink-900 hover:text-brand-700">{{ $phone }}</a>
                    </div>
                @endif
                @if ($email)
                    <div class="card p-6">
                        <p class="eyebrow">{{ __('site.contact.email') }}</p>
                        <a href="mailto:{{ $email }}" class="mt-3 block truncate text-lg font-semibold text-ink-900 hover:text-brand-700">{{ $email }}</a>
                        <a href="mailto:{{ $email }}" class="btn btn-primary mt-4">{{ __('site.contact.send_email') }}</a>
                    </div>
                @endif
            </div>

            @if ($showMap)
                <div class="overflow-hidden rounded-2xl bg-ink-100 ring-1 ring-ink-200/70 lg:col-span-3">
                    <iframe src="{{ $mapUrl }}" class="aspect-[4/3] size-full min-h-80 border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Map"></iframe>
                </div>
            @endif
        </div>
    </div>
</section>
