<?php

use App\Models\Album;
use App\Models\Member;
use App\Models\MemberGroup;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\Publication;
use Database\Seeders\ContentSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed(ContentSeeder::class);
});

it('renders every migrated page', function (string $url) {
    $this->get($url)->assertOk();
})->with([
    '/', '/about', '/professor', '/members', '/alumni', '/projects',
    '/journal-papers', '/conference-proceedings', '/news', '/album', '/contact',
]);

it('renders member, news and album detail pages', function () {
    $this->get(route('members.show', 'sangwoo-bahn'))->assertOk()->assertSee('반상우');
    $this->get(route('news.show', 'new-website'))->assertOk();
    $this->get(route('albums.show', '2018-spring-conference'))->assertOk();
});

it('lists the migrated research output', function () {
    $this->get('/journal-papers')->assertOk()->assertSee('국제 학술지')->assertSee('국내 학술지');
    $this->get('/conference-proceedings')->assertOk()->assertSee('국제 학술대회');
    $this->get('/projects')->assertOk()->assertSee('경희대학교 산업경영공학과');
});

it('hides unpublished and hidden content', function () {
    Page::query()->where('slug', 'about')->update(['is_published' => false]);
    Member::query()->where('slug', 'frensen-salim')->update(['is_visible' => false]);
    NewsPost::query()->update(['is_published' => false]);
    Album::query()->update(['is_published' => false]);

    $this->get('/about')->assertNotFound();
    $this->get(route('members.show', 'frensen-salim'))->assertNotFound();
    $this->get(route('news.show', 'new-website'))->assertNotFound();
    $this->get(route('albums.show', '2018-spring-conference'))->assertNotFound();
});

it('redirects /home to the site root', function () {
    $this->get('/home')->assertRedirect(route('home'));
});

it('returns a styled 404 for unknown pages', function () {
    $this->get('/does-not-exist')->assertNotFound()->assertSee('HCDL');
});

it('shows Korean by default and English after switching', function () {
    $this->get('/about')->assertSee('연구실 소개');

    $this->get(route('locale.switch', 'en'))->assertRedirect();

    $this->get('/about')->assertSee('About')->assertDontSee('연구실 소개');
});

it('falls back to the other language when a translation is missing', function () {
    $this->get(route('locale.switch', 'ko'));

    // Student names were only published in English on the old site.
    $this->get('/members')->assertSee('Frensen Salim');
});

it('ignores unsupported locales', function () {
    $this->get('/locale/fr')->assertNotFound();
});

it('shows newly added member groups on the members page in their set order', function () {
    $integrated = MemberGroup::factory()->create(['name' => ['ko' => '석박사 통합과정', 'en' => 'Integrated M.S.-Ph.D.']]);
    Member::factory()->create(['member_group_id' => $integrated->id, 'name' => ['en' => 'New Student']]);

    $phd = MemberGroup::query()->where('name->en', 'Ph.D. Students')->first();
    $ms = MemberGroup::query()->where('name->en', 'M.S. Students')->first();
    $integrated->update(['sort' => $phd->sort]);
    $phd->update(['sort' => $phd->sort - 1]);

    $this->get('/members')
        ->assertOk()
        ->assertSee('New Student')
        ->assertSeeInOrder([$phd->name, '석박사 통합과정', $ms->name])
        ->assertDontSee(route('members.show', 'sangwoo-bahn'));
});

it('appends new records to the end of the sort order', function () {
    $last = MemberGroup::query()->max('sort');

    expect(MemberGroup::factory()->create()->sort)->toBe($last + 1)
        ->and(MemberGroup::factory()->create(['sort' => 0])->sort)->toBe(0);
});

it('shows the brief explanation of a project', function () {
    Project::query()->first()->update(['description' => ['ko' => '사용자 조사와 사용성 평가를 수행했습니다.']]);

    $this->get('/projects')->assertOk()->assertSee('사용자 조사와 사용성 평가를 수행했습니다.');
});

it('shows the sponsor logo next to a research project', function () {
    $logoUrl = Storage::disk('public')->url('projects/lg-electronics.png');

    expect(Project::query()->where('sponsor->ko', 'LG전자')->first()->logo)->toBe('projects/lg-electronics.png');
    Storage::disk('public')->assertExists('projects/lg-electronics.png');

    $this->get('/projects')->assertOk()->assertSee($logoUrl);
});

it('only matches sponsor logos to the right sponsor', function () {
    expect(Project::query()->where('sponsor->en', 'LG Chemicals, Seoul, Korea')->first()->logo)->toBeNull()
        ->and(Project::query()->where('sponsor->en', 'National Research Foundation of Korea')->first()->logo)->toBe('projects/nrf.png');
});

it('shows the hero background photo on the home page', function () {
    $this->get('/')->assertOk()->assertSee(Storage::disk('public')->url('site/hero-background.jpg'));
});

it('splits every seeded publication into title, authors and venue', function () {
    expect(Publication::query()->whereNull('title')->orWhereNull('venue')->orWhereNull('authors')->count())->toBe(0);

    $this->get('/journal-papers')
        ->assertOk()
        ->assertSee('Real-time motion sickness measurement: Feasibility and application of the real-time motion sickness scale (RMS)')
        ->assertSee('Applied Ergonomics')
        ->assertSee('Vol. 128');
});

it('falls back to the full citation when a publication has no separate title', function () {
    Publication::query()->first()->update(['title' => null, 'citation' => '<p>ZZ Legacy citation (1999). Old paper.</p>']);

    $this->get('/journal-papers')->assertOk()->assertSee('ZZ Legacy citation (1999). Old paper.');
});

it('puts the marked hero phrase in a crimson box and keeps the heading for screen readers', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<mark class="highlight-solid">더 나은 경험</mark>', false)
        ->assertSee('<h1 class="sr-only">인간중심설계연구실</h1>', false);
});

it('highlights marked phrases in research areas and rich text', function () {
    $this->get('/about')
        ->assertOk()
        ->assertSee('<mark class="highlight">사용성 평가 방법론</mark>', false)
        ->assertSee('<mark class="highlight">인지적 특성, 감성적 특성, 행태적 특성</mark>', false)
        ->assertDontSee(['==사용성', '==인지적', '정량화=='], false);

    Page::factory()->create([
        'slug' => 'zz-highlight',
        'is_published' => true,
        'content' => [['type' => 'rich_text', 'data' => ['body' => ['ko' => '<p>Text with ==ZZ marked== words.</p>']]]],
    ]);

    $this->get('/zz-highlight')->assertOk()->assertSee('Text with <mark class="highlight">ZZ marked</mark> words.', false);
});
