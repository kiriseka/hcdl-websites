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

it('builds HTTPS URLs behind the local Cloudflare tunnel', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
        ->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'hcdl.example.com', 'X-Forwarded-For' => '203.0.113.7'])
        ->get(adminUrl('/login'))
        ->assertOk()
        ->assertSee('https://hcdl.example.com/livewire', escape: false)
        ->assertDontSee('http://hcdl.example.com', escape: false);
});

it('ignores forwarded headers from anyone but the local tunnel', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.20'])
        ->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'evil.example.com'])
        ->get(adminUrl('/login'))
        ->assertOk()
        ->assertDontSee('evil.example.com', escape: false);
});
