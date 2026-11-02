<?php

use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Support\Facades\Storage;

it('serves the login page only under the secret admin path', function () {
    expect(config('admin.path'))->toBe('test-staff-area');

    $this->get(adminUrl('/login'))
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('does not expose any guessable login or admin routes', function (string $url) {
    $this->get($url)->assertNotFound();
})->with(['/admin', '/admin/login', '/login', '/register', '/dashboard', '/wp-admin']);

it('sends guests from the panel to its login page', function () {
    $this->get(adminUrl())->assertRedirect(adminUrl('/login'));
});

it('never links to the admin panel from the public site', function () {
    Storage::fake('public');
    $this->seed(ContentSeeder::class);

    foreach (['/', '/about', '/members', '/contact'] as $url) {
        $this->get($url)->assertOk()->assertDontSee(config('admin.path'));
    }
});

it('refuses accounts without a role', function () {
    $this->actingAs(User::factory()->create())
        ->get(adminUrl())
        ->assertForbidden();
});
