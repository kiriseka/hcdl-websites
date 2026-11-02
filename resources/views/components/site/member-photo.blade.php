@props(['member'])

@if ($photo = media_url($member->photo))
    <img src="{{ $photo }}" alt="{{ $member->name }}" loading="lazy" {{ $attributes->class('object-cover') }}>
@else
    <div {{ $attributes->class('grid place-items-center bg-gradient-to-br from-ink-100 to-ink-200 text-2xl font-semibold text-ink-400') }} aria-hidden="true">
        {{ Str::of($member->name)->explode(' ')->map(fn ($part) => Str::substr($part, 0, 1))->take(2)->implode('') }}
    </div>
@endif
