@props(['html'])

@if (filled($html))
    <div {{ $attributes->class('rich-text') }}>{!! str($html)->sanitizeHtml() !!}</div>
@endif
