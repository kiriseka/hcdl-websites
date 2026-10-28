<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public const SUPER_ADMIN = 'super_admin';

    public const ADMIN = 'admin';

    public const EDITOR = 'editor';

    public const MEMBER = 'member';

    /**
     * Models whose content editors may manage.
     *
     * @var list<string>
     */
    private const CONTENT_MODELS = [
        'Page', 'MenuItem', 'NewsPost', 'Member', 'MemberGroup', 'ResearchArea',
        'Project', 'ProjectGroup', 'Publication', 'PublicationCategory', 'Album',
    ];

    /**
     * Create the four default roles. Super admins pass every check through a gate, admins get
     * everything but role management, editors get the site content, and members only their own profile.
     */
    public function run(): void
    {
        Artisan::call('shield:generate', ['--all' => true, '--panel' => 'admin', '--option' => 'permissions']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findOrCreate(self::SUPER_ADMIN, 'web');

        Role::findOrCreate(self::ADMIN, 'web')->syncPermissions(
            Permission::query()->get()->reject(fn (Permission $permission): bool => Str::endsWith($permission->name, ':Role')),
        );

        Role::findOrCreate(self::EDITOR, 'web')->syncPermissions(
            Permission::query()->get()->filter(fn (Permission $permission): bool => in_array(Str::after($permission->name, ':'), self::CONTENT_MODELS, true)),
        );

        Role::findOrCreate(self::MEMBER, 'web')->syncPermissions([]);
    }
}
