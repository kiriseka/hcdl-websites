<?php

use App\Enums\NewsType;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\NewsPosts\Pages\CreateNewsPost;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Support\Localized;
use Database\Seeders\RolesAndPermissionsSeeder as Roles;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
});

it('loads and saves both languages of a page title', function () {
    $page = Page::factory()->create(['title' => ['ko' => '소개', 'en' => 'About'], 'slug' => 'about']);

    Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
        ->assertSchemaStateSet(['title' => ['ko' => '소개', 'en' => 'About']])
        ->fillForm(['title' => ['ko' => '연구실 소개', 'en' => 'About the lab']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($page->fresh()->getTranslations('title'))->toBe(['ko' => '연구실 소개', 'en' => 'About the lab']);
});

it('requires a title in at least one language', function () {
    Livewire::test(CreatePage::class)
        ->fillForm(['title' => ['ko' => '', 'en' => ''], 'slug' => 'empty'])
        ->call('create')
        ->assertHasFormErrors(['title.ko' => 'required_without_all', 'title.en' => 'required_without_all']);

    Livewire::test(CreatePage::class)
        ->fillForm(['title' => ['ko' => '', 'en' => 'Only English'], 'slug' => 'only-english'])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Page::query()->where('slug', 'only-english')->exists())->toBeTrue();
});

it('generates a slug from the English title when left empty', function () {
    Livewire::test(CreatePage::class)
        ->fillForm(['title' => ['ko' => '세미나', 'en' => 'Lab Seminars']])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Page::query()->where('slug', 'lab-seminars')->exists())->toBeTrue();
});

it('rejects reserved slugs and the admin path', function (string $slug) {
    $slug = $slug === 'the admin path' ? config('admin.path') : $slug;

    Livewire::test(CreatePage::class)
        ->fillForm(['title' => ['en' => 'Clash'], 'slug' => $slug])
        ->call('create')
        ->assertHasFormErrors(['slug']);
})->with(['locale', 'storage', 'the admin path']);

it('saves site settings and refreshes the cached values', function () {
    expect(SiteSetting::get('short_name'))->toBeNull();

    Livewire::test(ManageSiteSettings::class)
        ->fillForm(['short_name' => 'HCDL', 'lab_name' => ['ko' => '인간중심설계연구실', 'en' => 'Human-Centered Design Lab']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(SiteSetting::get('short_name'))->toBe('HCDL');

    app()->setLocale('en');
    expect(SiteSetting::text('lab_name'))->toBe('Human-Centered Design Lab');
});

it('picks the current locale and falls back to any filled one', function () {
    app()->setLocale('ko');

    expect(Localized::pick(['ko' => '한국어', 'en' => 'English']))->toBe('한국어')
        ->and(Localized::pick(['ko' => '', 'en' => 'English']))->toBe('English')
        ->and(Localized::pick(['en' => 'English']))->toBe('English')
        ->and(Localized::pick('plain text'))->toBe('plain text')
        ->and(Localized::pick(null))->toBeNull();
});

it('treats the empty paragraph of an untouched rich editor as missing and falls back to the other language', function () {
    expect(Localized::pick(['ko' => '<p></p>', 'en' => '<p>English</p>'], 'ko'))->toBe('<p>English</p>')
        ->and(Localized::pick(['ko' => '<p>&nbsp;</p>', 'en' => null], 'ko'))->toBeNull()
        ->and(Localized::pick(['ko' => '<p><img src="/a.png"></p>', 'en' => '<p>English</p>'], 'ko'))->toBe('<p><img src="/a.png"></p>');
});

it('saves an untouched rich editor as empty so the site shows the written language instead', function () {
    Livewire::test(CreateNewsPost::class)
        ->fillForm([
            'title' => ['ko' => '한국어 소식'],
            'body' => ['ko' => '<p>한국어 본문</p>', 'en' => '<p></p>'],
            'type' => NewsType::News->value,
            'published_at' => now()->subDay()->toDateTimeString(),
            'slug' => 'korean-only',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(NewsPost::query()->where('slug', 'korean-only')->firstOrFail()->getTranslations('body'))->toBe(['ko' => '<p>한국어 본문</p>']);

    $this->get(route('locale.switch', 'en'));
    $this->get(route('news.show', 'korean-only'))->assertOk()->assertSee('한국어 본문');
});

it('shows older posts whose other language was saved as an empty paragraph', function () {
    NewsPost::factory()->create(['slug' => 'older', 'body' => ['ko' => '<p>예전 본문</p>', 'en' => '<p></p>']]);

    $this->get(route('locale.switch', 'en'));
    $this->get(route('news.show', 'older'))->assertOk()->assertSee('예전 본문');
});

it('rejects a required rich text left empty in both languages', function () {
    Livewire::test(CreatePage::class)
        ->fillForm([
            'title' => ['en' => 'Empty text block'],
            'slug' => 'empty-text-block',
            'content' => [['type' => 'rich_text', 'data' => ['body' => ['ko' => '<p></p>', 'en' => '<p></p>'], 'width' => 'narrow']]],
        ])
        ->call('create')
        ->assertHasFormErrors();
});
