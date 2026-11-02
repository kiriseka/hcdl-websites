<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the first super admin from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     */
    public function run(): void
    {
        ['name' => $name, 'email' => $email, 'password' => $password] = config('admin.seed_admin');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD are not set; skipping the admin account. Create one later with `php artisan make:filament-user` and `php artisan shield:super-admin`.');

            return;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => $password],
        );

        $user->assignRole(RolesAndPermissionsSeeder::SUPER_ADMIN);
    }
}
