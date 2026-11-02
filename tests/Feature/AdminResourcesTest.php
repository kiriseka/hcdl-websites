<?php

use App\Filament\Resources\ProjectGroups\Pages\EditProjectGroup;
use App\Filament\Resources\ProjectGroups\Pages\ListProjectGroups;
use App\Filament\Resources\PublicationCategories\Pages\EditPublicationCategory;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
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
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Storage::fake('public');
});

it('renders the list, create and edit screens of every resource', function (string $path, string $model) {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    $record = $model::factory()->create();

    $this->get(adminUrl($path))->assertOk();
    $this->get(adminUrl("{$path}/create"))->assertOk();
    $this->get(adminUrl("{$path}/{$record->getRouteKey()}/edit"))->assertOk();
})->with([
    'pages' => ['/pages', Page::class],
    'menu' => ['/menu-items', MenuItem::class],
    'news' => ['/news-posts', NewsPost::class],
    'members' => ['/members', Member::class],
    'member groups' => ['/member-groups', MemberGroup::class],
    'research areas' => ['/research-areas', ResearchArea::class],
    'projects' => ['/projects', Project::class],
    'project periods' => ['/project-groups', ProjectGroup::class],
    'publications' => ['/publications', Publication::class],
    'publication categories' => ['/publication-categories', PublicationCategory::class],
    'albums' => ['/albums', Album::class],
    'accounts' => ['/users', User::class],
]);

it('keeps admins from changing super admin accounts', function () {
    $admin = userWithRole(Roles::ADMIN);
    $superAdmin = tap(User::factory()->create())->assignRole(Roles::SUPER_ADMIN);
    $editor = tap(User::factory()->create())->assignRole(Roles::EDITOR);

    $this->actingAs($admin);

    $this->get(adminUrl("/users/{$superAdmin->getRouteKey()}/edit"))->assertForbidden();
    $this->get(adminUrl("/users/{$editor->getRouteKey()}/edit"))->assertOk();

    Livewire::test(ListUsers::class)
        ->assertActionHidden(TestAction::make(DeleteAction::class)->table($superAdmin))
        ->assertActionVisible(TestAction::make(DeleteAction::class)->table($editor));
});

it('does not let admins grant the super admin role', function () {
    $this->actingAs(userWithRole(Roles::ADMIN));
    $editor = tap(User::factory()->create())->assignRole(Roles::EDITOR);

    Livewire::test(EditUser::class, ['record' => $editor->getRouteKey()])
        ->fillForm(['roles' => [Role::findByName(Roles::SUPER_ADMIN)->id]])
        ->call('save');

    expect($editor->fresh()->hasRole(Roles::SUPER_ADMIN))->toBeFalse();
});

it('lets super admins manage other super admins but not delete themselves', function () {
    $self = userWithRole(Roles::SUPER_ADMIN);
    $other = tap(User::factory()->create())->assignRole(Roles::SUPER_ADMIN);

    $this->actingAs($self);

    $this->get(adminUrl("/users/{$other->getRouteKey()}/edit"))->assertOk();

    Livewire::test(EditUser::class, ['record' => $self->getRouteKey()])
        ->assertActionHidden(DeleteAction::class);

    Livewire::test(EditUser::class, ['record' => $other->getRouteKey()])
        ->assertActionVisible(DeleteAction::class);
});

it('blocks deleting a project period or publication category that still has items', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    $usedGroup = Project::factory()->create()->group;
    $emptyGroup = ProjectGroup::factory()->create();
    $usedCategory = Publication::factory()->create()->category;

    Livewire::test(EditProjectGroup::class, ['record' => $usedGroup->getRouteKey()])
        ->assertActionDisabled(DeleteAction::class);

    Livewire::test(EditPublicationCategory::class, ['record' => $usedCategory->getRouteKey()])
        ->assertActionDisabled(DeleteAction::class);

    Livewire::test(ListProjectGroups::class)
        ->assertActionDisabled(TestAction::make(DeleteAction::class)->table($usedGroup))
        ->assertActionEnabled(TestAction::make(DeleteAction::class)->table($emptyGroup));

    expect($usedGroup->fresh())->not->toBeNull();
});

it('paginates the news list and album grid independently on one page', function () {
    NewsPost::factory()->count(10)->create(['is_published' => true, 'published_at' => now()->subDay()]);
    Album::factory()->count(13)->create(['is_published' => true]);

    Page::factory()->create([
        'slug' => 'everything',
        'is_published' => true,
        'content' => [
            ['type' => 'news_list', 'data' => ['limit' => 0]],
            ['type' => 'album_grid', 'data' => ['limit' => 0]],
        ],
    ]);

    $this->get('/everything')
        ->assertOk()
        ->assertSee('news_page')
        ->assertSee('albums_page');
});
