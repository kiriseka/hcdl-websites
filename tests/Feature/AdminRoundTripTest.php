<?php

use App\Enums\MemberStatus;
use App\Enums\MenuItemType;
use App\Enums\NewsType;
use App\Filament\Pages\EditMyProfile;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Albums\Pages\EditAlbum;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\NewsPosts\Pages\CreateNewsPost;
use App\Filament\Resources\NewsPosts\Pages\EditNewsPost;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\ProjectGroups\Pages\CreateProjectGroup;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\PublicationCategories\Pages\CreatePublicationCategory;
use App\Filament\Resources\Publications\Pages\CreatePublication;
use App\Filament\Resources\Publications\Pages\EditPublication;
use App\Filament\Resources\ResearchAreas\Pages\CreateResearchArea;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\Album;
use App\Models\Member;
use App\Models\MemberGroup;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\ProjectGroup;
use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\ResearchArea;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder as Roles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

/**
 * What an editor saves in the admin must come back unchanged when the record is reopened, and must show
 * on the public site in both languages.
 */
beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
});

/**
 * A published page at /{slug} made of the given page-builder blocks.
 *
 * @param  list<array{type: string, data: array<string, mixed>}>  $blocks
 */
function blockPage(string $slug, array $blocks): Page
{
    return Page::factory()->create(['slug' => $slug, 'is_published' => true, 'show_banner' => false, 'content' => $blocks]);
}

/**
 * Switch the visitor's language, then visit the URL.
 */
function visitIn(string $locale, string $url): TestResponse
{
    test()->get(route('locale.switch', $locale));

    return test()->get($url);
}

function publicUrl(?string $path): string
{
    return Storage::disk('public')->url($path);
}

it('round-trips every member field to the profile page and the member list', function () {
    $group = MemberGroup::factory()->create(['name' => ['ko' => 'ZZ 박사과정', 'en' => 'ZZ Ph.D.']]);
    $form = [
        'name' => ['ko' => 'ZZ 홍길동', 'en' => 'ZZ Gildong Hong'],
        'position' => ['ko' => 'ZZ 박사과정생', 'en' => 'ZZ Doctoral student'],
        'affiliation' => ['ko' => 'ZZ 경희대학교', 'en' => 'ZZ Kyung Hee University'],
        'interests' => ['ko' => 'ZZ 인간공학, 감성공학', 'en' => 'ZZ Ergonomics, Affective engineering'],
        'email' => 'zz-one@example.com, zz-two@example.com',
        'phone' => '031-000-0000',
        'sections' => ['a' => [
            'heading' => ['ko' => 'ZZ 학력', 'en' => 'ZZ Education'],
            'body' => ['ko' => '<p>ZZ 한국 본문</p>', 'en' => '<p>ZZ English body</p>'],
        ]],
        'links' => [['label' => 'ZZ Scholar', 'url' => 'https://scholar.example.com/zz']],
        'status' => MemberStatus::Current->value,
        'member_group_id' => $group->id,
        'graduation_year' => 2030,
        'is_visible' => true,
        'slug' => 'zz-member',
        'photo' => UploadedFile::fake()->image('zz.jpg', 300, 400),
    ];

    Livewire::test(CreateMember::class)->fillForm($form)->call('create')->assertHasNoFormErrors();

    $member = Member::query()->where('slug', 'zz-member')->firstOrFail();

    Livewire::test(EditMember::class, ['record' => $member->getRouteKey()])
        ->assertSchemaStateSet([
            'name' => $form['name'],
            'position' => $form['position'],
            'email' => $form['email'],
            'phone' => $form['phone'],
            'member_group_id' => $group->id,
            'graduation_year' => 2030,
        ]);

    expect($member->links)->toBe([['label' => 'ZZ Scholar', 'url' => 'https://scholar.example.com/zz']])
        ->and($member->sections[0]['body']['en'])->toContain('ZZ English body');
    Storage::disk('public')->assertExists($member->photo);

    foreach (['ko', 'en'] as $locale) {
        visitIn($locale, route('members.show', $member))
            ->assertOk()
            ->assertSee([
                $form['name'][$locale], $form['position'][$locale], $form['affiliation'][$locale],
                $form['interests'][$locale], $form['sections']['a']['heading'][$locale],
                $locale === 'ko' ? 'ZZ 한국 본문' : 'ZZ English body',
                'zz-one@example.com', 'zz-two@example.com', '031-000-0000', 'tel:0310000000',
                'ZZ Scholar', 'https://scholar.example.com/zz', publicUrl($member->photo), $group->getTranslation('name', $locale),
            ]);
    }

    blockPage('zz-members', [['type' => 'member_list', 'data' => ['status' => 'current', 'layout' => 'cards']]]);
    blockPage('zz-detailed', [['type' => 'member_list', 'data' => ['status' => 'current', 'layout' => 'detailed']]]);

    visitIn('en', '/zz-members')->assertOk()->assertSee(['ZZ Gildong Hong', 'ZZ Doctoral student', 'ZZ Ph.D.', 'zz-one@example.com', publicUrl($member->photo)]);
    visitIn('ko', '/zz-detailed')->assertOk()->assertSee(['ZZ 홍길동', 'ZZ 학력', 'ZZ 한국 본문', 'ZZ 인간공학']);
});

it('round-trips a news post to the post page and the news list', function () {
    $form = [
        'title' => ['ko' => 'ZZ 소식 제목', 'en' => 'ZZ News title'],
        'excerpt' => ['ko' => 'ZZ 요약', 'en' => 'ZZ Summary'],
        'body' => ['ko' => '<p>ZZ <strong>본문</strong></p>', 'en' => '<p>ZZ <strong>Body</strong></p>'],
        'type' => NewsType::Notice->value,
        'published_at' => '2026-03-05 10:00:00',
        'is_published' => true,
        'is_pinned' => true,
        'slug' => 'zz-news',
        'cover' => UploadedFile::fake()->image('cover.jpg', 800, 500),
    ];

    Livewire::test(CreateNewsPost::class)->fillForm($form)->call('create')->assertHasNoFormErrors();

    $post = NewsPost::query()->where('slug', 'zz-news')->firstOrFail();
    $newer = NewsPost::factory()->create(['title' => ['en' => 'ZZ Newer unpinned'], 'published_at' => '2026-04-01', 'is_pinned' => false]);

    Livewire::test(EditNewsPost::class, ['record' => $post->getRouteKey()])
        ->assertSchemaStateSet(['title' => $form['title'], 'excerpt' => $form['excerpt'], 'type' => NewsType::Notice, 'is_pinned' => true]);

    visitIn('ko', route('news.show', $post))->assertOk()
        ->assertSee(['ZZ 소식 제목', 'ZZ 요약', '<strong>본문</strong>', '2026년 3월 5일', NewsType::Notice->getLabel(), publicUrl($post->cover)], false);
    visitIn('en', route('news.show', $post))->assertOk()
        ->assertSee(['ZZ News title', 'ZZ Summary', '<strong>Body</strong>', 'March 5, 2026'], false);

    blockPage('zz-news-list', [['type' => 'news_list', 'data' => ['limit' => 0]]]);

    visitIn('en', '/zz-news-list')->assertOk()
        ->assertSee(['ZZ News title', 'ZZ Summary', publicUrl($post->cover)])
        ->assertSeeInOrder(['ZZ News title', 'ZZ Newer unpinned']);

    $newer->update(['is_published' => false]);
    $this->get('/zz-news-list')->assertDontSee('ZZ Newer unpinned');
});

it('round-trips an album with its photos, cover and date', function () {
    Livewire::test(CreateAlbum::class)
        ->fillForm([
            'title' => ['ko' => 'ZZ 앨범', 'en' => 'ZZ Album'],
            'description' => ['ko' => 'ZZ 앨범 설명', 'en' => 'ZZ Album description'],
            'event_date' => '2025-11-14',
            'is_published' => true,
            'slug' => 'zz-album',
            'photos' => [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.jpg')],
            'cover' => UploadedFile::fake()->image('cover.jpg'),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $album = Album::query()->where('slug', 'zz-album')->firstOrFail();

    expect($album->photos)->toHaveCount(2);

    Livewire::test(EditAlbum::class, ['record' => $album->getRouteKey()])
        ->assertSchemaStateSet(['title' => ['ko' => 'ZZ 앨범', 'en' => 'ZZ Album'], 'is_published' => true]);

    visitIn('ko', route('albums.show', $album))->assertOk()
        ->assertSee(['ZZ 앨범', 'ZZ 앨범 설명', '2025년 11월 14일', publicUrl($album->photos[0]), publicUrl($album->photos[1])]);
    visitIn('en', route('albums.show', $album))->assertOk()->assertSee(['ZZ Album', 'ZZ Album description', 'November 14, 2025']);

    blockPage('zz-albums', [['type' => 'album_grid', 'data' => ['limit' => 0]]]);

    visitIn('en', '/zz-albums')->assertOk()->assertSee(['ZZ Album', publicUrl($album->cover), route('albums.show', $album)]);
});

it('round-trips a project and its period to the project timeline', function () {
    Livewire::test(CreateProjectGroup::class)
        ->fillForm(['title' => ['ko' => 'ZZ 기간', 'en' => 'ZZ Period']])
        ->call('create')
        ->assertHasNoFormErrors();

    $group = ProjectGroup::query()->latest('id')->firstOrFail();
    $form = [
        'project_group_id' => $group->id,
        'number' => 7,
        'title' => ['ko' => 'ZZ 과제', 'en' => 'ZZ Project'],
        'sponsor' => ['ko' => 'ZZ 후원', 'en' => 'ZZ Sponsor'],
        'period' => '2024-2026',
        'description' => ['ko' => 'ZZ 과제 설명', 'en' => 'ZZ Project explanation'],
        'is_visible' => true,
        'logo' => UploadedFile::fake()->image('logo.png', 200, 80),
    ];

    Livewire::test(CreateProject::class)->fillForm($form)->call('create')->assertHasNoFormErrors();

    $project = Project::query()->latest('id')->firstOrFail();

    Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
        ->assertSchemaStateSet(['title' => $form['title'], 'sponsor' => $form['sponsor'], 'period' => '2024-2026', 'number' => 7]);

    blockPage('zz-projects', [['type' => 'project_list', 'data' => []]]);

    foreach (['ko', 'en'] as $locale) {
        visitIn($locale, '/zz-projects')->assertOk()->assertSee([
            $group->getTranslation('title', $locale), $form['title'][$locale], $form['sponsor'][$locale],
            $form['description'][$locale], '2024-2026', '#7', publicUrl($project->logo),
        ]);
    }

    $project->update(['is_visible' => false]);
    $this->get('/zz-projects')->assertOk()->assertDontSee('ZZ Project');
});

it('round-trips a publication and its category to the publication list', function () {
    Livewire::test(CreatePublicationCategory::class)
        ->fillForm(['name' => ['ko' => 'ZZ 분류', 'en' => 'ZZ Category']])
        ->call('create')
        ->assertHasNoFormErrors();

    $category = PublicationCategory::query()->latest('id')->firstOrFail();

    Livewire::test(CreatePublication::class)
        ->fillForm([
            'publication_category_id' => $category->id,
            'year' => 2025,
            'title' => 'ZZ Title & more',
            'authors' => 'ZZ Author, B., & Bahn, S.',
            'venue' => 'ZZ Journal & Review',
            'volume' => '12(3)',
            'pages' => '45-67',
            'location' => 'ZZ City, Korea',
            'link_url' => 'https://doi.org/10.0/zz-link',
            'file' => UploadedFile::fake()->create('paper.pdf', 50, 'application/pdf'),
            'sort' => 0,
            'is_visible' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $publication = Publication::query()->latest('id')->firstOrFail();

    Livewire::test(EditPublication::class, ['record' => $publication->getRouteKey()])
        ->assertSchemaStateSet([
            'year' => 2025, 'title' => 'ZZ Title & more', 'venue' => 'ZZ Journal & Review',
            'link_url' => 'https://doi.org/10.0/zz-link', 'publication_category_id' => $category->id,
        ]);

    blockPage('zz-papers', [['type' => 'publication_list', 'data' => ['show_search' => true]]]);

    visitIn('ko', '/zz-papers')->assertOk()
        ->assertSee(['ZZ 분류', 'ZZ Title & more', 'ZZ Author, B., & Bahn, S.', 'ZZ Journal & Review', 'Vol. 12(3)', 'pp. 45-67', 'ZZ City, Korea', '2025', 'https://doi.org/10.0/zz-link', publicUrl($publication->file)]);
    visitIn('en', '/zz-papers')->assertOk()->assertSee('ZZ Category');

    // The client-side search compares against plain text, so it gets the decoded parts in lower case.
    $this->get('/zz-papers')->assertSee('data-search="zz author, b., &amp; bahn, s. zz title &amp; more zz journal &amp; review zz city, korea"', false);
});

it('round-trips a research area to the research block', function () {
    Livewire::test(CreateResearchArea::class)
        ->fillForm([
            'title' => ['ko' => 'ZZ 연구 분야', 'en' => 'ZZ Research area'],
            'description' => ['ko' => 'ZZ 연구 설명', 'en' => 'ZZ Research description'],
            'image' => UploadedFile::fake()->image('area.png'),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $area = ResearchArea::query()->latest('id')->firstOrFail();

    blockPage('zz-research', [['type' => 'research_areas', 'data' => [
        'eyebrow' => ['ko' => 'ZZ 눈썹', 'en' => 'ZZ Eyebrow'],
        'heading' => ['ko' => 'ZZ 제목', 'en' => 'ZZ Heading'],
        'intro' => ['ko' => 'ZZ 소개', 'en' => 'ZZ Intro'],
    ]]]);

    visitIn('ko', '/zz-research')->assertOk()->assertSee(['ZZ 눈썹', 'ZZ 제목', 'ZZ 소개', 'ZZ 연구 분야', 'ZZ 연구 설명', publicUrl($area->image)]);
    visitIn('en', '/zz-research')->assertOk()->assertSee(['ZZ Eyebrow', 'ZZ Heading', 'ZZ Intro', 'ZZ Research area', 'ZZ Research description']);
});

it('round-trips a page with its banner and search description', function () {
    Livewire::test(CreatePage::class)
        ->fillForm([
            'title' => ['ko' => 'ZZ 페이지 제목', 'en' => 'ZZ Page title'],
            'slug' => 'zz-page',
            'is_published' => true,
            'show_banner' => true,
            'subtitle' => ['ko' => 'ZZ 부제목', 'en' => 'ZZ Subtitle'],
            'banner_image' => UploadedFile::fake()->image('banner.jpg'),
            'meta_description' => ['ko' => 'ZZ 검색 설명', 'en' => 'ZZ Search description'],
            'content' => [['type' => 'rich_text', 'data' => ['body' => ['ko' => '<p>ZZ 페이지 본문</p>', 'en' => '<p>ZZ Page body</p>'], 'width' => 'narrow']]],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $page = Page::query()->where('slug', 'zz-page')->firstOrFail();

    Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
        ->assertSchemaStateSet(['title' => ['ko' => 'ZZ 페이지 제목', 'en' => 'ZZ Page title'], 'slug' => 'zz-page', 'show_banner' => true]);

    visitIn('ko', '/zz-page')->assertOk()
        ->assertSeeText(['ZZ 페이지 제목', 'ZZ 부제목', 'ZZ 페이지 본문'])
        ->assertSee(['content="ZZ 검색 설명"', publicUrl($page->banner_image)], false);
    visitIn('en', '/zz-page')->assertOk()->assertSeeText(['ZZ Page title', 'ZZ Subtitle', 'ZZ Page body'])->assertSee('content="ZZ Search description"', false);

    $page->update(['show_banner' => false]);
    $this->get('/zz-page')->assertOk()->assertDontSee('ZZ Subtitle');

    $page->update(['is_published' => false]);
    $this->get('/zz-page')->assertNotFound();
});

it('round-trips menu items to the header navigation', function () {
    $page = blockPage('zz-target', []);

    Livewire::test(CreateMenuItem::class)
        ->fillForm(['label' => ['ko' => 'ZZ 외부', 'en' => 'ZZ External'], 'type' => MenuItemType::Url->value, 'url' => 'https://example.com/zz', 'open_in_new_tab' => true, 'is_visible' => true])
        ->call('create')
        ->assertHasNoFormErrors();

    Livewire::test(CreateMenuItem::class)
        ->fillForm(['label' => ['ko' => 'ZZ 페이지', 'en' => 'ZZ Page link'], 'type' => MenuItemType::Page->value, 'page_id' => $page->id, 'is_visible' => true])
        ->call('create')
        ->assertHasNoFormErrors();

    Livewire::test(CreateMenuItem::class)
        ->fillForm(['label' => ['ko' => 'ZZ 숨김', 'en' => 'ZZ Hidden'], 'type' => MenuItemType::Url->value, 'url' => '/zz-hidden', 'is_visible' => false])
        ->call('create')
        ->assertHasNoFormErrors();

    visitIn('ko', '/zz-target')->assertOk()
        ->assertSee(['ZZ 외부', 'href="https://example.com/zz"', 'target="_blank"', 'ZZ 페이지', 'href="'.url('/zz-target').'"'], false)
        ->assertDontSee('ZZ 숨김');
    visitIn('en', '/zz-target')->assertOk()->assertSee(['ZZ External', 'ZZ Page link']);
});

it('creates an account that can sign in with its role', function () {
    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'ZZ Editor', 'email' => 'zz-editor@example.com', 'password' => 'a-long-password', 'roles' => [Role::findByName(Roles::EDITOR)->id]])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::query()->where('email', 'zz-editor@example.com')->firstOrFail();

    expect($user->hasRole(Roles::EDITOR))->toBeTrue()
        ->and(Auth::validate(['email' => 'zz-editor@example.com', 'password' => 'a-long-password']))->toBeTrue();

    $this->actingAs($user)->get(adminUrl())->assertOk();
});

it('round-trips the site settings to the header, footer, contact block and meta tags', function () {
    $images = fn (): array => [
        'logo' => UploadedFile::fake()->image('logo.png', 600, 160),
        'logo_mark' => UploadedFile::fake()->image('mark.png', 64, 64),
    ];

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'short_name' => 'ZZHCDL',
            'lab_name' => ['ko' => 'ZZ 연구실', 'en' => 'ZZ Lab'],
            'tagline' => ['ko' => 'ZZ 태그라인', 'en' => 'ZZ Tagline'],
            'university' => ['ko' => 'ZZ 대학교', 'en' => 'ZZ University'],
            'department' => ['ko' => 'ZZ 학과', 'en' => 'ZZ Department'],
            ...$images(),
            'favicon' => UploadedFile::fake()->image('favicon.png', 32, 32),
            'address' => ['ko' => 'ZZ 주소', 'en' => 'ZZ Address'],
            'phone' => '02-123-4567',
            'email' => 'zz-lab@example.com',
            'map_embed_url' => 'https://maps.google.com/maps?q=zz&output=embed',
            'footer_note' => ['ko' => 'ZZ 푸터', 'en' => 'ZZ Footer note'],
            'social_links' => [['label' => 'ZZ YouTube', 'url' => 'https://youtube.com/zz']],
            'seo_description' => ['ko' => 'ZZ 사이트 설명', 'en' => 'ZZ Site description'],
            'share_image' => UploadedFile::fake()->image('share.jpg', 1200, 630),
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = SiteSetting::current()->data;

    Livewire::test(ManageSiteSettings::class)->assertSchemaStateSet([
        'short_name' => 'ZZHCDL', 'phone' => '02-123-4567', 'email' => 'zz-lab@example.com',
    ]);

    expect($settings['social_links'])->toBe([['label' => 'ZZ YouTube', 'url' => 'https://youtube.com/zz']]);

    blockPage('zz-contact', [['type' => 'contact', 'data' => ['show_map' => true]]]);

    foreach (['ko', 'en'] as $locale) {
        $ko = $locale === 'ko';

        visitIn($locale, '/zz-contact')->assertOk()
            ->assertSee([
                $ko ? 'ZZ 연구실' : 'ZZ Lab', $ko ? 'ZZ 대학교' : 'ZZ University', $ko ? 'ZZ 학과' : 'ZZ Department',
                $ko ? 'ZZ 주소' : 'ZZ Address', $ko ? 'ZZ 푸터' : 'ZZ Footer note', 'ZZHCDL', '02-123-4567', 'zz-lab@example.com',
                'ZZ YouTube', 'https://youtube.com/zz', 'https://maps.google.com/maps?q=zz&amp;output=embed',
                'content="'.($ko ? 'ZZ 사이트 설명' : 'ZZ Site description').'"',
                publicUrl($settings['logo']), '<link rel="icon" href="'.publicUrl($settings['favicon']).'">',
                '<meta property="og:image" content="'.publicUrl($settings['share_image']).'">',
            ], false);
    }

    // Without a favicon or a sharing image, the small logo and the full logo stand in.
    SiteSetting::current()->update(['data' => [...$settings, 'favicon' => null, 'share_image' => null]]);
    Cache::flush();

    $this->get('/zz-contact')->assertOk()->assertSee([
        '<link rel="icon" href="'.publicUrl($settings['logo_mark']).'">',
        '<meta property="og:image" content="'.publicUrl($settings['logo']).'">',
    ], false);
});

it('renders every value an editor can enter in each page-builder block', function (string $type, Closure $data, array $expected) {
    blockPage('zz-block', [['type' => $type, 'data' => $data()]]);

    foreach (['ko', 'en'] as $locale) {
        visitIn($locale, '/zz-block')->assertOk()->assertSee($expected[$locale] ?? $expected['both'] ?? [], false)->assertSee($expected['both'] ?? [], false);
    }
})->with([
    'hero' => ['hero', fn () => [
        'eyebrow' => ['ko' => 'ZZ 눈썹', 'en' => 'ZZ Eyebrow'],
        'heading' => ['ko' => 'ZZ 히어로', 'en' => 'ZZ Hero'],
        'text' => ['ko' => 'ZZ 히어로 문구', 'en' => 'ZZ Hero text'],
        'image' => 'blocks/zz-logo.png',
        'background_image' => 'blocks/zz-background.jpg',
        'buttons' => [
            ['label' => ['ko' => 'ZZ 버튼1', 'en' => 'ZZ Button one'], 'url' => '/zz-one', 'style' => 'primary'],
            ['label' => ['ko' => 'ZZ 버튼2', 'en' => 'ZZ Button two'], 'url' => '/zz-two', 'style' => 'secondary'],
        ],
    ], [
        'ko' => ['ZZ 눈썹', 'ZZ 히어로', 'ZZ 히어로 문구', 'ZZ 버튼1', 'ZZ 버튼2'],
        'en' => ['ZZ Eyebrow', 'ZZ Hero', 'ZZ Hero text', 'ZZ Button one', 'ZZ Button two'],
        'both' => ['/storage/blocks/zz-logo.png', '/storage/blocks/zz-background.jpg', 'href="/zz-one"', 'href="/zz-two"', 'btn-primary', 'btn-secondary'],
    ]],
    'rich text' => ['rich_text', fn () => [
        'heading' => ['ko' => 'ZZ 글 제목', 'en' => 'ZZ Text heading'],
        'body' => ['ko' => '<p>ZZ <em>글</em></p>', 'en' => '<p>ZZ <em>text</em></p>'],
        'width' => 'wide',
    ], ['ko' => ['ZZ 글 제목', '<em>글</em>'], 'en' => ['ZZ Text heading', '<em>text</em>']]],
    'image and text' => ['image_text', fn () => [
        'heading' => ['ko' => 'ZZ 이미지 글', 'en' => 'ZZ Image text'],
        'body' => ['ko' => '<p>ZZ 이미지 본문</p>', 'en' => '<p>ZZ Image body</p>'],
        'image' => 'blocks/zz-side.png',
        'image_alt' => ['ko' => 'ZZ 대체 텍스트', 'en' => 'ZZ Alt text'],
        'image_position' => 'left',
    ], [
        'ko' => ['ZZ 이미지 글', 'ZZ 이미지 본문', 'alt="ZZ 대체 텍스트"'],
        'en' => ['ZZ Image text', 'ZZ Image body', 'alt="ZZ Alt text"'],
        'both' => ['/storage/blocks/zz-side.png', 'lg:flex-row'],
    ]],
    'image' => ['image', fn () => [
        'image' => 'blocks/zz-wide.jpg',
        'caption' => ['ko' => 'ZZ 캡션', 'en' => 'ZZ Caption'],
        'width' => 'narrow',
    ], ['ko' => ['ZZ 캡션'], 'en' => ['ZZ Caption'], 'both' => ['/storage/blocks/zz-wide.jpg', 'max-w-3xl']]],
    'cards' => ['cards', fn () => [
        'heading' => ['ko' => 'ZZ 카드 제목', 'en' => 'ZZ Cards heading'],
        'intro' => ['ko' => 'ZZ 카드 소개', 'en' => 'ZZ Cards intro'],
        'columns' => 4,
        'items' => [
            ['image' => 'blocks/zz-card.jpg', 'title' => ['ko' => 'ZZ 카드', 'en' => 'ZZ Card'], 'text' => ['ko' => 'ZZ 카드 글', 'en' => 'ZZ Card text'], 'url' => '/zz-card'],
        ],
    ], [
        'ko' => ['ZZ 카드 제목', 'ZZ 카드 소개', 'ZZ 카드', 'ZZ 카드 글'],
        'en' => ['ZZ Cards heading', 'ZZ Cards intro', 'ZZ Card', 'ZZ Card text'],
        'both' => ['/storage/blocks/zz-card.jpg', 'href="/zz-card"', 'lg:grid-cols-4'],
    ]],
    'call to action' => ['call_to_action', fn () => [
        'heading' => ['ko' => 'ZZ 행동', 'en' => 'ZZ Action'],
        'text' => ['ko' => 'ZZ 행동 글', 'en' => 'ZZ Action text'],
        'button_label' => ['ko' => 'ZZ 지원', 'en' => 'ZZ Apply'],
        'button_url' => '/zz-apply',
    ], ['ko' => ['ZZ 행동', 'ZZ 행동 글', 'ZZ 지원'], 'en' => ['ZZ Action', 'ZZ Action text', 'ZZ Apply'], 'both' => ['href="/zz-apply"']]],
    'stats' => ['stats', fn () => [
        'heading' => ['ko' => 'ZZ 숫자', 'en' => 'ZZ Numbers'],
        'automatic' => ['publications'],
        'extra' => [['value' => '20+', 'label' => ['ko' => 'ZZ 기업', 'en' => 'ZZ Partners']]],
    ], ['ko' => ['ZZ 숫자', 'ZZ 기업', '논문 및 발표'], 'en' => ['ZZ Numbers', 'ZZ Partners', 'Publications'], 'both' => ['20+']]],
    // The "view all" link only shows once there is something to list.
    'news list' => ['news_list', fn () => NewsPost::factory()->create()->exists ? [
        'heading' => ['ko' => 'ZZ 소식들', 'en' => 'ZZ Latest news'],
        'limit' => 3,
        'more_url' => '/zz-all-news',
    ] : [], ['ko' => ['ZZ 소식들'], 'en' => ['ZZ Latest news'], 'both' => ['href="/zz-all-news"']]],
    'album grid' => ['album_grid', fn () => Album::factory()->create()->exists ? [
        'heading' => ['ko' => 'ZZ 앨범들', 'en' => 'ZZ Albums'],
        'limit' => 3,
        'more_url' => '/zz-all-albums',
    ] : [], ['ko' => ['ZZ 앨범들'], 'en' => ['ZZ Albums'], 'both' => ['href="/zz-all-albums"']]],
    'contact' => ['contact', fn () => [
        'heading' => ['ko' => 'ZZ 오시는 길', 'en' => 'ZZ Find us'],
        'intro' => ['ko' => 'ZZ 연락 소개', 'en' => 'ZZ Contact intro'],
        'show_map' => false,
    ], ['ko' => ['ZZ 오시는 길', 'ZZ 연락 소개'], 'en' => ['ZZ Find us', 'ZZ Contact intro']]],
    'member list' => ['member_list', fn () => ['heading' => ['ko' => 'ZZ 구성원들', 'en' => 'ZZ People']], ['ko' => ['ZZ 구성원들'], 'en' => ['ZZ People']]],
    'project list' => ['project_list', fn () => ['heading' => ['ko' => 'ZZ 과제들', 'en' => 'ZZ Projects']], ['ko' => [], 'en' => []]],
    'publication list' => ['publication_list', fn () => ['heading' => ['ko' => 'ZZ 논문들', 'en' => 'ZZ Papers']], ['ko' => [], 'en' => []]],
]);

it('saves a member\'s own profile edits to their public page', function () {
    $user = userWithRole(Roles::MEMBER);
    $member = Member::factory()->create(['slug' => 'zz-self', 'user_id' => $user->id, 'name' => ['en' => 'ZZ Self']]);

    $this->actingAs($user);

    Livewire::test(EditMyProfile::class)
        ->fillForm(['interests' => ['ko' => 'ZZ 내 관심사', 'en' => 'ZZ My interests'], 'phone' => '010-0000-0000'])
        ->call('save')
        ->assertHasNoFormErrors();

    visitIn('ko', route('members.show', $member))->assertOk()->assertSee(['ZZ 내 관심사', '010-0000-0000']);
    visitIn('en', route('members.show', $member))->assertOk()->assertSee('ZZ My interests');
});
