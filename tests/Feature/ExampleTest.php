<?php

use Database\Seeders\ContentSeeder;
use Illuminate\Support\Facades\Storage;

it('returns a successful response', function () {
    Storage::fake('public');
    $this->seed(ContentSeeder::class);

    $response = $this->get('/');

    $response->assertStatus(200);
});
