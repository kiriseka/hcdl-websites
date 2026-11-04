<x-layouts.site title="404">
    <section class="relative isolate overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-grid opacity-60" aria-hidden="true"></div>
        <div class="absolute -top-24 -right-24 -z-10 size-96 rounded-full bg-brand-700/10 blur-[120px]" aria-hidden="true"></div>

        <div class="container-page grid min-h-[60vh] place-items-center py-24 text-center">
            <div>
                <p class="eyebrow">404</p>
                <h1 class="mt-5 text-4xl font-black tracking-tight text-ink-900 sm:text-5xl">
                    {{ app()->getLocale() === 'ko' ? '페이지를 찾을 수 없습니다' : 'Page not found' }}
                </h1>
                <p class="mt-5 font-bold text-ink-400">
                    {{ app()->getLocale() === 'ko' ? '주소가 바뀌었거나 삭제된 페이지입니다.' : 'The page may have moved or no longer exists.' }}
                </p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-10">{{ __('site.home') }}</a>
            </div>
        </div>
    </section>
</x-layouts.site>
