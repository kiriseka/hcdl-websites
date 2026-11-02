@php
    use App\Models\MenuItem;
    use App\Models\SiteSetting;

    $menu = MenuItem::tree();
    $labName = SiteSetting::text('lab_name', config('app.name'));
    $shortName = SiteSetting::get('short_name') ?: config('app.name');
    $logoMark = media_url(SiteSetting::get('logo_mark'));
@endphp

{{-- "contents" keeps the header sticky while letting the mobile drawer sit outside its backdrop-blur,
     which would otherwise become the containing block of the fixed drawer. --}}
<div
    x-data="{ mobileOpen: false }"
    x-effect="document.body.classList.toggle('overflow-hidden', mobileOpen)"
    x-on:keydown.escape.window="mobileOpen = false"
    x-on:resize.window="if (window.innerWidth >= 1024) mobileOpen = false"
    class="contents"
>
<header class="sticky top-0 z-40 border-b border-ink-200/70 bg-paper/90 backdrop-blur supports-[backdrop-filter]:bg-paper/75">
    <div class="container-page flex h-16 items-center justify-between gap-6 lg:h-[4.5rem]">
        <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-3" aria-label="{{ $labName }}">
            @if ($logoMark)
                <img src="{{ $logoMark }}" alt="" class="size-10 shrink-0 object-contain lg:size-11">
            @else
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-700 text-sm font-bold text-white">{{ Str::substr($shortName, 0, 2) }}</span>
            @endif
            <span class="min-w-0 leading-tight">
                <span class="block text-lg font-extrabold tracking-tight text-ink-950">{{ $shortName }}</span>
                <span class="block truncate text-xs text-ink-500 max-sm:max-w-[11rem]">{{ $labName }}</span>
            </span>
        </a>

        {{-- Desktop navigation --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($menu as $item)
                @if ($item->children->isNotEmpty())
                    <div
                        x-data="{ open: false }"
                        x-on:mouseenter="open = true"
                        x-on:mouseleave="open = false"
                        x-on:focusout="if (! $el.contains($event.relatedTarget)) open = false"
                        class="relative"
                    >
                        <button
                            type="button"
                            x-on:click="open = ! open"
                            x-bind:aria-expanded="open"
                            @class([
                                'flex items-center gap-1 rounded-full px-3.5 py-2 text-[0.95rem] font-medium transition',
                                'text-brand-700' => $item->isActive(),
                                'text-ink-700 hover:bg-ink-100 hover:text-ink-950' => ! $item->isActive(),
                            ])
                        >
                            {{ $item->label }}
                            <svg class="size-4 transition" x-bind:class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div
                            x-cloak
                            x-show="open"
                            x-transition:enter="transition duration-150 ease-out"
                            x-transition:enter-start="translate-y-1 opacity-0"
                            x-transition:leave="transition duration-100 ease-in"
                            x-transition:leave-end="translate-y-1 opacity-0"
                            class="absolute top-full left-1/2 w-60 -translate-x-1/2 pt-2"
                        >
                            <div class="rounded-2xl bg-white p-2 shadow-xl ring-1 shadow-ink-950/5 ring-ink-200/70">
                                @foreach ($item->children as $child)
                                    @if ($href = $child->href())
                                        <a
                                            href="{{ $href }}"
                                            @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif
                                            @class([
                                                'block rounded-xl px-3.5 py-2.5 text-sm transition',
                                                'bg-brand-50 font-semibold text-brand-800' => $child->isActive(),
                                                'text-ink-700 hover:bg-ink-50 hover:text-ink-950' => ! $child->isActive(),
                                            ])
                                        >{{ $child->label }}</a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @elseif ($href = $item->href())
                    <a
                        href="{{ $href }}"
                        @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif
                        @if ($item->isActive()) aria-current="page" @endif
                        @class([
                            'rounded-full px-3.5 py-2 text-[0.95rem] font-medium transition',
                            'text-brand-700' => $item->isActive(),
                            'text-ink-700 hover:bg-ink-100 hover:text-ink-950' => ! $item->isActive(),
                        ])
                    >{{ $item->label }}</a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <x-site.language-switch class="hidden sm:flex" />

            <button
                type="button"
                class="grid size-10 place-items-center rounded-full text-ink-800 ring-1 ring-ink-200 transition hover:bg-ink-100 lg:hidden"
                x-on:click="mobileOpen = ! mobileOpen"
                x-bind:aria-expanded="mobileOpen"
                aria-controls="mobile-menu"
            >
                <span class="sr-only" x-text="mobileOpen ? @js(__('site.close')) : @js(__('site.menu'))">{{ __('site.menu') }}</span>
                <svg x-show="! mobileOpen" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                <svg x-cloak x-show="mobileOpen" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
</header>

    {{-- Mobile navigation --}}
    <div
        id="mobile-menu"
        x-cloak
        x-show="mobileOpen"
        x-transition.opacity.duration.150ms
        class="fixed inset-x-0 top-16 bottom-0 z-40 overflow-y-auto border-t border-ink-200/70 bg-paper lg:hidden"
    >
        <nav class="container-page flex flex-col gap-1 py-4" aria-label="Main">
            @foreach ($menu as $item)
                @if ($item->children->isNotEmpty())
                    <div x-data="{ open: @js($item->isActive()) }" class="border-b border-ink-100">
                        <button
                            type="button"
                            x-on:click="open = ! open"
                            x-bind:aria-expanded="open"
                            @class(['flex w-full items-center justify-between py-3.5 text-left text-lg font-semibold', 'text-brand-700' => $item->isActive(), 'text-ink-900' => ! $item->isActive()])
                        >
                            {{ $item->label }}
                            <svg class="size-5 text-ink-400 transition" x-bind:class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div x-show="open" x-transition.opacity class="flex flex-col gap-0.5 pb-3 pl-3">
                            @foreach ($item->children as $child)
                                @if ($href = $child->href())
                                    <a
                                        href="{{ $href }}"
                                        @if ($child->open_in_new_tab) target="_blank" rel="noopener" @endif
                                        @class(['rounded-lg px-3 py-2.5 text-base', 'bg-brand-50 font-semibold text-brand-800' => $child->isActive(), 'text-ink-600' => ! $child->isActive()])
                                    >{{ $child->label }}</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @elseif ($href = $item->href())
                    <a
                        href="{{ $href }}"
                        @if ($item->open_in_new_tab) target="_blank" rel="noopener" @endif
                        @class(['border-b border-ink-100 py-3.5 text-lg font-semibold', 'text-brand-700' => $item->isActive(), 'text-ink-900' => ! $item->isActive()])
                    >{{ $item->label }}</a>
                @endif
            @endforeach

            <div class="flex items-center justify-between pt-6">
                <span class="text-sm text-ink-500">{{ __('site.language') }}</span>
                <x-site.language-switch />
            </div>
        </nav>
    </div>
</div>
