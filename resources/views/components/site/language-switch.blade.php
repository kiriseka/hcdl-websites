@php
    use App\Support\Localized;
@endphp

<div {{ $attributes->class('items-center rounded-full bg-ink-100 p-1 text-xs font-semibold') }} role="group" aria-label="{{ __('site.language') }}">
    @foreach (Localized::locales() as $locale => $label)
        <a
            href="{{ route('locale.switch', $locale) }}"
            hreflang="{{ $locale }}"
            lang="{{ $locale }}"
            title="{{ $label }}"
            @if (app()->getLocale() === $locale) aria-current="true" @endif
            @class([
                'rounded-full px-2.5 py-1 uppercase transition',
                'bg-white text-ink-950 shadow-sm' => app()->getLocale() === $locale,
                'text-ink-500 hover:text-ink-900' => app()->getLocale() !== $locale,
            ])
        >{{ $locale }}</a>
    @endforeach
</div>
