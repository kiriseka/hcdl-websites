@php
    use App\Models\MenuItem;
    use App\Models\SiteSetting;

    $labName = SiteSetting::text('lab_name', config('app.name'));
    $shortName = SiteSetting::get('short_name') ?: config('app.name');
    $logoMark = media_url(SiteSetting::get('logo_mark'));
    $address = SiteSetting::text('address');
    $phone = SiteSetting::get('phone');
    $email = SiteSetting::get('email');
    $socialLinks = SiteSetting::get('social_links', []);
@endphp

<footer class="mt-auto bg-ink-950 text-ink-300">
    <div class="container-page grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-5">
            <div class="flex items-center gap-3">
                @if ($logoMark)
                    <span class="grid size-12 place-items-center rounded-xl bg-white p-1.5">
                        <img src="{{ $logoMark }}" alt="" class="size-full object-contain">
                    </span>
                @endif
                <div class="leading-tight">
                    <p class="text-lg font-bold text-white">{{ $shortName }}</p>
                    <p class="text-sm text-ink-400">{{ $labName }}</p>
                </div>
            </div>
            @if ($department = SiteSetting::text('department'))
                <p class="mt-5 text-sm">{{ $department }}</p>
            @endif
            @if ($university = SiteSetting::text('university'))
                <p class="text-sm">{{ $university }}</p>
            @endif
            @if ($note = SiteSetting::text('footer_note'))
                <p class="mt-4 max-w-md text-sm text-ink-400">{{ $note }}</p>
            @endif
        </div>

        <div class="lg:col-span-4">
            <h2 class="text-sm font-semibold tracking-wide text-white">{{ __('site.footer.contact') }}</h2>
            <dl class="mt-4 space-y-3 text-sm">
                @if ($address)
                    <div class="flex gap-3">
                        <dt class="sr-only">{{ __('site.contact.address') }}</dt>
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                        <dd class="whitespace-pre-line">{{ $address }}</dd>
                    </div>
                @endif
                @if ($phone)
                    <div class="flex gap-3">
                        <dt class="sr-only">{{ __('site.contact.phone') }}</dt>
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                        <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="hover:text-white">{{ $phone }}</a></dd>
                    </div>
                @endif
                @if ($email)
                    <div class="flex gap-3">
                        <dt class="sr-only">{{ __('site.contact.email') }}</dt>
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        <dd><a href="mailto:{{ $email }}" class="hover:text-white">{{ $email }}</a></dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="lg:col-span-3">
            <h2 class="text-sm font-semibold tracking-wide text-white">{{ __('site.footer.explore') }}</h2>
            <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm lg:grid-cols-1">
                @foreach (MenuItem::tree() as $item)
                    @if ($href = $item->href())
                        <li><a href="{{ $href }}" class="hover:text-white">{{ $item->label }}</a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-3 py-6 text-xs text-ink-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $labName }}. {{ __('site.footer.rights') }}</p>
            @if (filled($socialLinks))
                <ul class="flex flex-wrap gap-x-5 gap-y-2">
                    @foreach ($socialLinks as $link)
                        <li><a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="hover:text-white">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
