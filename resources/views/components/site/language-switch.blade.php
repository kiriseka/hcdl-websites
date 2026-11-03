@php
    use App\Support\Localized;
@endphp

<div {{ $attributes->class('items-center rounded-full bg-white/60 p-1 text-[10px] font-black tracking-widest ring-1 ring-ink-200') }} role="group" aria-label="{{ __('site.language') }}">
    @foreach (Localized::locales() as $locale => $label)
        <a
            href="{{ route('locale.switch', $locale) }}"
            hreflang="{{ $locale }}"
            lang="{{ $locale }}"
            title="{{ $label }}"
            @if (app()->getLocale() === $locale) aria-current="true" @endif
            @class([
                'rounded-full px-2.5 py-1 uppercase transition-colors',
                'bg-ink-900 text-white' => app()->getLocale() === $locale,
                'text-ink-500 hover:text-brand-700' => app()->getLocale() !== $locale,
            ])
        >{{ $locale }}</a>
    @endforeach
</div>
