@php
    use App\Models\MenuItem;
    use App\Models\SiteSetting;

    $labName = SiteSetting::text('lab_name', config('app.name'));
    $shortName = SiteSetting::get('short_name') ?: config('app.name');
    $university = SiteSetting::text('university');
    $address = SiteSetting::text('address');
    $phone = SiteSetting::get('phone');
    $email = SiteSetting::get('email');
    $socialLinks = SiteSetting::get('social_links', []);
@endphp

<footer class="mt-auto border-t border-ink-900 bg-ink-950 text-ink-300">
    <div class="container-page grid grid-cols-1 gap-12 py-20 sm:grid-cols-2 lg:grid-cols-12 lg:gap-10 lg:py-24">
        <div class="lg:col-span-4">
            <p class="text-2xl font-black tracking-tight text-white">{{ $shortName }}</p>
            <p class="mt-1 text-sm font-bold text-ink-500">{{ $labName }}</p>
            @if ($department = SiteSetting::text('department'))
                <p class="mt-6 text-sm font-medium text-ink-400">{{ $department }}</p>
            @endif
            @if ($university)
                <p class="text-sm font-medium text-ink-400">{{ $university }}</p>
            @endif
            @if ($note = SiteSetting::text('footer_note'))
                <p class="mt-4 max-w-sm text-sm text-ink-500">{{ $note }}</p>
            @endif
        </div>

        @if ($address)
            <div class="space-y-6 lg:col-span-3">
                <h2 class="inline-flex rounded-full bg-brand-700/10 px-3 py-1 text-[10px] font-bold tracking-widest text-brand-400 uppercase">{{ __('site.contact.address') }}</h2>
                <div class="flex items-start gap-4">
                    <svg class="mt-1 size-6 shrink-0 text-ink-700" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <p class="leading-relaxed font-medium whitespace-pre-line text-ink-400">{{ $address }}</p>
                </div>
            </div>
        @endif

        @if ($phone || $email)
            <div class="space-y-6 lg:col-span-3">
                <h2 class="inline-flex rounded-full bg-brand-700/10 px-3 py-1 text-[10px] font-bold tracking-widest text-brand-400 uppercase">{{ __('site.footer.contact') }}</h2>
                @if ($phone)
                    <div class="flex items-center gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-ink-900">
                            <svg class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                        </span>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-2xl font-bold tracking-tight text-white transition-colors hover:text-brand-400">
                            <span class="sr-only">{{ __('site.contact.phone') }}:</span> {{ $phone }}
                        </a>
                    </div>
                @endif
                @if ($email)
                    <div class="flex items-center gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-ink-900">
                            <svg class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        </span>
                        <a href="mailto:{{ $email }}" class="min-w-0 truncate text-lg font-bold tracking-tight text-white transition-colors hover:text-brand-400">
                            <span class="sr-only">{{ __('site.contact.email') }}:</span> {{ $email }}
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <div class="space-y-6 lg:col-span-2">
            <h2 class="inline-flex rounded-full bg-brand-700/10 px-3 py-1 text-[10px] font-bold tracking-widest text-brand-400 uppercase">{{ __('site.footer.explore') }}</h2>
            <ul class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm font-medium lg:grid-cols-1">
                @foreach (MenuItem::tree() as $item)
                    @if ($href = $item->href())
                        <li><a href="{{ $href }}" class="text-ink-400 transition-colors hover:text-white">{{ $item->label }}</a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    <div class="container-page">
        <div class="flex flex-col gap-4 border-t border-white/5 py-8 text-[11px] font-bold tracking-widest text-ink-600 uppercase md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ now()->year }} {{ $shortName }} {{ $university }}</p>
            @if (filled($socialLinks))
                <ul class="flex flex-wrap gap-x-6 gap-y-2">
                    @foreach ($socialLinks as $link)
                        <li><a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="transition-colors hover:text-white">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
            <p>{{ $labName }}</p>
        </div>
    </div>
</footer>
