@props(['blocks' => []])

@php
    use App\Filament\Blocks\PageBlocks;
@endphp

@foreach ($blocks ?? [] as $block)
    @if ($blockClass = PageBlocks::find($block['type'] ?? ''))
        @include($blockClass::view(), $blockClass::viewData($block['data'] ?? []))
    @endif
@endforeach
