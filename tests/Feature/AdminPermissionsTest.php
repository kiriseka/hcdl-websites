<?php

use App\Filament\Pages\EditMyProfile;
use App\Models\Member;
use Database\Seeders\RolesAndPermissionsSeeder as Roles;
use Livewire\Livewire;

it('lets super admins manage roles and accounts', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    $this->get(adminUrl('/shield/roles'))->assertOk();
    $this->get(adminUrl('/users'))->assertOk();
    $this->get(adminUrl('/site-settings'))->assertOk();
});

it('lets admins manage accounts and settings but not roles', function () {
    $this->actingAs(userWithRole(Roles::ADMIN));

    $this->get(adminUrl('/users'))->assertOk();
    $this->get(adminUrl('/site-settings'))->assertOk();
    $this->get(adminUrl('/pages'))->assertOk();
    $this->get(adminUrl('/shield/roles'))->assertForbidden();
});

it('limits editors to site content', function () {
    $this->actingAs(userWithRole(Roles::EDITOR));

    foreach (['/pages', '/menu-items', '/news-posts', '/members', '/publications', '/projects', '/albums'] as $path) {
        $this->get(adminUrl($path))->assertOk();
    }

    $this->get(adminUrl('/users'))->assertForbidden();
    $this->get(adminUrl('/site-settings'))->assertForbidden();
    $this->get(adminUrl('/shield/roles'))->assertForbidden();
});

it('lets members edit only their own profile', function () {
    $user = userWithRole(Roles::MEMBER);
    $own = Member::factory()->create(['user_id' => $user->id]);
    $other = Member::factory()->create();

    $this->actingAs($user);

    $this->get(adminUrl('/my-profile'))->assertOk();
    $this->get(adminUrl('/pages'))->assertForbidden();
    $this->get(adminUrl('/members'))->assertForbidden();
    $this->get(adminUrl("/members/{$other->getRouteKey()}/edit"))->assertForbidden();

    Livewire::test(EditMyProfile::class)
        ->fillForm(['name' => ['ko' => '새 이름', 'en' => 'New Name'], 'interests' => ['en' => 'Haptics']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($own->fresh())
        ->getTranslation('name', 'ko')->toBe('새 이름')
        ->getTranslation('name', 'en')->toBe('New Name')
        ->and($other->fresh()->getTranslation('name', 'en'))->not->toBe('New Name');
});

it('accepts several comma-separated email addresses on a profile', function () {
    $user = userWithRole(Roles::MEMBER);
    $member = Member::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    Livewire::test(EditMyProfile::class)
        ->fillForm(['email' => 'sbahn@khu.ac.kr, panlot@gmail.com'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($member->fresh()->emailAddresses())->toBe(['sbahn@khu.ac.kr', 'panlot@gmail.com']);

    Livewire::test(EditMyProfile::class)
        ->fillForm(['email' => 'not an email'])
        ->call('save')
        ->assertHasFormErrors(['email']);
});

it('hides "My profile" from accounts without a member profile', function () {
    $this->actingAs(userWithRole(Roles::EDITOR));

    $this->get(adminUrl('/my-profile'))->assertForbidden();
});
