@props(['html'])

@if (filled($html))
    <div {{ $attributes->class('rich-text') }}>{!! str(\App\Support\Highlight::html($html))->sanitizeHtml() !!}</div>
@endif
