@php
    use App\Models\MenuItem;
@endphp

<x-layouts.site
    :title="$page->isHome() ? null : $page->title"
    :description="$page->meta_description"
    :image="media_url($page->banner_image)"
>
    @if ($page->show_banner && ! $page->isHome())
        <x-site.banner
            :title="$page->title"
            :eyebrow="MenuItem::parentLabelFor($page->url())"
            :subtitle="$page->subtitle"
            :image="media_url($page->banner_image)"
            accent
        />
    @endif

    <x-page-blocks :blocks="$page->content" />
</x-layouts.site>
