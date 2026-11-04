@props(['title' => null, 'description' => null, 'image' => null])

@php
    use App\Models\SiteSetting;

    $labName = SiteSetting::text('lab_name', config('app.name'));
    $shortName = SiteSetting::get('short_name') ?: config('app.name');
    $documentTitle = $title ? "{$title} | {$shortName}" : ($shortName === $labName ? $labName : "{$labName} | {$shortName}");
    $description ??= SiteSetting::text('seo_description') ?? SiteSetting::text('tagline');
    $shareImage = $image ?? media_url(SiteSetting::get('share_image')) ?? media_url(SiteSetting::get('logo'));
    $favicon = media_url(SiteSetting::get('favicon')) ?? media_url(SiteSetting::get('logo_mark'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $documentTitle }}</title>
    @if ($description)
        <meta name="description" content="{{ Str::limit(strip_tags($description), 300) }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $labName }}">
    <meta property="og:title" content="{{ $documentTitle }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($description)
        <meta property="og:description" content="{{ Str::limit(strip_tags($description), 300) }}">
    @endif
    @if ($shareImage)
        <meta property="og:image" content="{{ $shareImage }}">
    @endif
    <meta name="theme-color" content="#a22e32">
    @if ($favicon)
        <link rel="icon" href="{{ $favicon }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only z-50 rounded-full bg-brand-700 px-4 py-2 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
        {{ __('site.skip_to_content') }}
    </a>

    <x-site.header />

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <x-site.footer />
</body>
</html>
