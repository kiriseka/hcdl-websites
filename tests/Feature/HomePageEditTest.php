<?php

use App\Filament\Resources\Pages\Pages\EditPage;
use App\Models\Page;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesAndPermissionsSeeder as Roles;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('saves the home page without asking for a slug', function () {
    Storage::fake('public');
    $this->seed(ContentSeeder::class);
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    $home = Page::query()->where('slug', Page::HOME_SLUG)->firstOrFail();

    Livewire::test(EditPage::class, ['record' => $home->getRouteKey()])
        ->fillForm(['title' => ['ko' => '새 홈', 'en' => 'New home']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($home->fresh())
        ->slug->toBe(Page::HOME_SLUG)
        ->getTranslation('title', 'en')->toBe('New home');
});

it('still blocks reserved slugs on other pages', function () {
    Storage::fake('public');
    $this->seed(ContentSeeder::class);
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    $about = Page::query()->where('slug', 'about')->firstOrFail();

    Livewire::test(EditPage::class, ['record' => $about->getRouteKey()])
        ->fillForm(['slug' => 'login'])
        ->call('save')
        ->assertHasFormErrors(['slug']);
});
