<?php

use App\Enums\MemberStatus;
use App\Enums\MenuItemType;
use App\Enums\NewsType;
use App\Filament\Blocks\PageBlocks;
use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Albums\Pages\EditAlbum;
use App\Filament\Resources\MemberGroups\Pages\CreateMemberGroup;
use App\Filament\Resources\MemberGroups\Pages\EditMemberGroup;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Filament\Resources\NewsPosts\Pages\CreateNewsPost;
use App\Filament\Resources\NewsPosts\Pages\EditNewsPost;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\ProjectGroups\Pages\CreateProjectGroup;
use App\Filament\Resources\ProjectGroups\Pages\EditProjectGroup;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\PublicationCategories\Pages\CreatePublicationCategory;
use App\Filament\Resources\PublicationCategories\Pages\EditPublicationCategory;
use App\Filament\Resources\Publications\Pages\CreatePublication;
use App\Filament\Resources\Publications\Pages\EditPublication;
use App\Filament\Resources\ResearchAreas\Pages\CreateResearchArea;
use App\Filament\Resources\ResearchAreas\Pages\EditResearchArea;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Album;
use App\Models\Member;
use App\Models\MemberGroup;
use App\Models\MenuItem;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\ProjectGroup;
use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\ResearchArea;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder as Roles;
use Filament\Actions\DeleteAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
});

it('creates, edits and deletes a record through every resource', function (string $create, string $edit, string $model, Closure $data) {
    Livewire::test($create)
        ->fillForm($data())
        ->call('create')
        ->assertHasNoFormErrors();

    $record = $model::query()->latest('id')->firstOrFail();

    Livewire::test($edit, ['record' => $record->getRouteKey()])
        ->call('save')
        ->assertHasNoFormErrors()
        ->callAction(DeleteAction::class);

    expect($model::query()->whereKey($record->getKey())->exists())->toBeFalse();
})->with([
    'page' => [CreatePage::class, EditPage::class, Page::class, fn () => ['title' => ['en' => 'ZZ Test page']]],
    'menu item' => [CreateMenuItem::class, EditMenuItem::class, MenuItem::class, fn () => [
        'label' => ['en' => 'ZZ Test'], 'type' => MenuItemType::Url->value, 'url' => '/about',
    ]],
    'news post' => [CreateNewsPost::class, EditNewsPost::class, NewsPost::class, fn () => [
        'title' => ['ko' => 'ZZ 테스트'], 'type' => NewsType::Notice->value, 'published_at' => now()->toDateTimeString(),
    ]],
    'member' => [CreateMember::class, EditMember::class, Member::class, fn () => [
        'name' => ['en' => 'ZZ Test'], 'status' => MemberStatus::Alumni->value, 'email' => 'a@example.com, b@example.com',
        'links' => [['label' => 'Scholar', 'url' => 'https://scholar.google.com']],
    ]],
    'member group' => [CreateMemberGroup::class, EditMemberGroup::class, MemberGroup::class, fn () => ['name' => ['en' => 'ZZ Test']]],
    'research area' => [CreateResearchArea::class, EditResearchArea::class, ResearchArea::class, fn () => ['title' => ['en' => 'ZZ Test']]],
    'project' => [CreateProject::class, EditProject::class, Project::class, fn () => [
        'project_group_id' => ProjectGroup::factory()->create()->id, 'title' => ['en' => 'ZZ Test'],
    ]],
    'project period' => [CreateProjectGroup::class, EditProjectGroup::class, ProjectGroup::class, fn () => ['title' => ['en' => 'ZZ Test']]],
    'publication' => [CreatePublication::class, EditPublication::class, Publication::class, fn () => [
        'publication_category_id' => PublicationCategory::factory()->create()->id,
        'title' => 'ZZ Test paper', 'authors' => 'Test, A., & Bahn, S.', 'venue' => 'ZZ Journal', 'volume' => '1(2)', 'pages' => '3-4',
    ]],
    'publication category' => [CreatePublicationCategory::class, EditPublicationCategory::class, PublicationCategory::class, fn () => ['name' => ['en' => 'ZZ Test']]],
    'album' => [CreateAlbum::class, EditAlbum::class, Album::class, fn () => ['title' => ['en' => 'ZZ Test album']]],
    'account' => [CreateUser::class, EditUser::class, User::class, fn () => [
        'name' => 'ZZ Test', 'email' => 'zz-test@example.com', 'password' => 'a-long-password',
    ]],
]);

it('stores an uploaded sponsor logo with a project and lists it', function () {
    Livewire::test(CreateProject::class)
        ->fillForm([
            'project_group_id' => ProjectGroup::factory()->create()->id,
            'title' => ['en' => 'ZZ Test'],
            'logo' => UploadedFile::fake()->image('sponsor.png', 200, 80),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $logo = Project::query()->latest('id')->firstOrFail()->logo;

    expect($logo)->toStartWith('projects/');
    Storage::disk('public')->assertExists($logo);

    $this->get(adminUrl('/projects'))->assertOk()->assertSee(Storage::disk('public')->url($logo));
});

it('requires repeater headings in at least one language', function () {
    $section = fn (array $heading): array => ['heading' => $heading, 'body' => ['en' => '<p>Text</p>']];

    Livewire::test(CreateMember::class)
        ->fillForm(['name' => ['en' => 'ZZ Test'], 'sections' => ['a' => $section(['ko' => '', 'en' => ''])]])
        ->call('create')
        ->assertHasFormErrors(['sections.a.heading.ko' => 'required_without_all']);

    Livewire::test(CreateMember::class)
        ->fillForm(['name' => ['en' => 'ZZ Test'], 'sections' => ['a' => $section(['ko' => '학력', 'en' => ''])]])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Member::query()->latest('id')->first()->sections[0]['heading']['ko'])->toBe('학력');
});

it('renders every page-builder block, even with its optional fields left empty', function (string $type) {
    Page::factory()->create([
        'slug' => 'blocks',
        'is_published' => true,
        'content' => [['type' => $type, 'data' => []]],
    ]);

    $this->get('/blocks')->assertOk();
})->with(fn (): array => array_map(fn (string $block): string => $block::name(), PageBlocks::all()));
