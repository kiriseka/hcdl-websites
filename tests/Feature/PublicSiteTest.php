<?php

use App\Models\Album;
use App\Models\Member;
use App\Models\NewsPost;
use App\Models\Page;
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
