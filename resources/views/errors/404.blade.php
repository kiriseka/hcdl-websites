<x-layouts.site title="404">
    <section class="container-page grid min-h-[60vh] place-items-center py-20 text-center">
        <div>
            <p class="font-mono text-sm font-semibold text-brand-700">404</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-ink-950 sm:text-4xl">
                {{ app()->getLocale() === 'ko' ? '페이지를 찾을 수 없습니다' : 'Page not found' }}
            </h1>
            <p class="mt-4 text-ink-600">
                {{ app()->getLocale() === 'ko' ? '주소가 바뀌었거나 삭제된 페이지입니다.' : 'The page may have moved or no longer exists.' }}
            </p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-8">{{ __('site.home') }}</a>
        </div>
    </section>
</x-layouts.site>
