<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Brings existing sites in line with the current members and alumni on the lab's Wix pages, as recorded in
 * database/seeders/data/members.php (the same file ContentSeeder builds fresh installs from).
 *
 * Every student and alumnus in that file is created or overwritten, photo and list order included. The
 * professor (the "director" group) is left exactly as it is. People seeded earlier who are no longer listed on
 * Wix are hidden, not deleted; anyone else added in the admin panel is untouched. On an empty database
 * (migrate:fresh --seed) this does nothing and the seeder creates everyone.
 */
return new class extends Migration
{
    /**
     * Seeded earlier, but no longer on the Wix members or alumni pages.
     */
    private const NO_LONGER_LISTED = ['lee-sinhyoung'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::table('members')->doesntExist()) {
            return;
        }

        $data = require database_path('seeders/data/members.php');
        $groupIds = $this->ensureGroups($data['groups']);

        foreach ($data['members'] as $index => $member) {
            if ($member['group'] === 'director') {
                continue;
            }

            $values = [
                'status' => $member['status'],
                'member_group_id' => $member['group'] ? $groupIds[$member['group']] : null,
                'name' => $this->json($member['name']),
                'position' => $this->json($member['position'] ?? null),
                'affiliation' => $this->json($member['affiliation'] ?? null),
                'photo' => $this->publish($member['photo']),
                'email' => $member['email'] ?? null,
                'phone' => $member['phone'] ?? null,
                'interests' => $this->json($member['interests'] ?? null),
                'graduation_year' => $member['graduation_year'] ?? null,
                'sections' => $this->json($member['sections'] ?? []),
                'is_visible' => true,
                'sort' => $index + 1,
                'updated_at' => now(),
            ];

            if (DB::table('members')->where('slug', $member['slug'])->exists()) {
                DB::table('members')->where('slug', $member['slug'])->update($values);
            } else {
                DB::table('members')->insert([
                    ...$values,
                    'slug' => $member['slug'],
                    'links' => $this->json([]),
                    'created_at' => now(),
                ]);
            }
        }

        DB::table('members')->whereIn('slug', self::NO_LONGER_LISTED)->update(['is_visible' => false, 'updated_at' => now()]);
    }

    /**
     * Reverse the migrations.
     *
     * The previous member details are not kept; correct them in the admin panel if needed.
     */
    public function down(): void
    {
        //
    }

    /**
     * Find each group by its English name, adding missing ones right after the group listed before them.
     *
     * @param  array<string, array<string, string>>  $groups
     * @return array<string, int>
     */
    private function ensureGroups(array $groups): array
    {
        $ids = [];
        $previousId = null;

        foreach ($groups as $key => $name) {
            $id = DB::table('member_groups')->where('name->en', $name['en'])->value('id');

            if ($id === null) {
                $after = $previousId
                    ? (int) DB::table('member_groups')->where('id', $previousId)->value('sort')
                    : (int) DB::table('member_groups')->max('sort');

                DB::table('member_groups')->where('sort', '>', $after)->increment('sort');
                $id = DB::table('member_groups')->insertGetId([
                    'name' => $this->json($name),
                    'sort' => $after + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $ids[$key] = $previousId = $id;
        }

        return $ids;
    }

    /**
     * @param  array<mixed>|null  $value
     */
    private function json(?array $value): ?string
    {
        return $value === null ? null : json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Copy a bundled seed photo to the public disk under a content-hashed name and return its path.
     */
    private function publish(string $asset): string
    {
        $contents = File::get(database_path("seeders/assets/{$asset}"));
        $info = pathinfo($asset);
        $path = "{$info['dirname']}/{$info['filename']}-".substr(sha1($contents), 0, 8).".{$info['extension']}";

        Storage::disk('public')->put($path, $contents);

        return $path;
    }
};
