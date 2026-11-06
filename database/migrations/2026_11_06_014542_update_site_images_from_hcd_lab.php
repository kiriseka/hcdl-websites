<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Brings the pictures of the hcd-lab design (nacong/hcd-lab) to sites seeded before they were bundled:
 * the redrawn research and About diagrams, the sharper logo and the home hero photo.
 *
 * Fresh installs (migrate:fresh --seed) already get them from ContentSeeder, and on an empty database this
 * migration changes nothing. Only references that still point at the originally seeded files are replaced, so
 * anything an editor uploaded is left alone. The new files get content-hashed names, so cached copies of the
 * old images are not served.
 */
return new class extends Migration
{
    /**
     * Seeded research-area images, each replaced by the bundled seed asset of the same name.
     */
    private const RESEARCH_IMAGES = ['research/ui-design.png', 'research/affective-engineering.png', 'research/user-modeling.png'];

    private const ABOUT_IMAGE = 'research/overview.png';

    private const LOGO = 'site/logo.png';

    private const HERO_BACKGROUND = 'site/hero-background.jpg';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('research_areas')
            ->whereIn('image', self::RESEARCH_IMAGES)
            ->get(['id', 'image'])
            ->each(fn (object $area) => DB::table('research_areas')->where('id', $area->id)->update(['image' => $this->publish($area->image)]));

        DB::table('pages')->get(['id', 'slug', 'content'])->each(function (object $page): void {
            $blocks = json_decode((string) $page->content, true);

            if (! is_array($blocks)) {
                return;
            }

            $updated = array_map(fn (array $block): array => $this->updateBlock($block, $page->slug === 'home'), $blocks);

            if ($updated !== $blocks) {
                DB::table('pages')->where('id', $page->id)->update(['content' => json_encode($updated)]);
            }
        });

        $settings = DB::table('site_settings')->first(['id', 'data']);
        $data = json_decode((string) $settings?->data, true);

        if (is_array($data) && ($data['logo'] ?? null) === self::LOGO) {
            $data['logo'] = $this->publish(self::LOGO);
            DB::table('site_settings')->where('id', $settings->id)->update(['data' => json_encode($data)]);
            Cache::forget(SiteSetting::CACHE_KEY);
        }
    }

    /**
     * Reverse the migrations.
     *
     * The previous files are still on the disk; pointing back at them is left to the admin panel.
     */
    public function down(): void
    {
        //
    }

    /**
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    private function updateBlock(array $block, bool $onHomePage): array
    {
        $type = $block['type'] ?? null;

        if ($type === 'image_text' && ($block['data']['image'] ?? null) === self::ABOUT_IMAGE) {
            $block['data']['image'] = $this->publish(self::ABOUT_IMAGE);
        }

        if ($type === 'hero' && $onHomePage) {
            if (($block['data']['image'] ?? null) === self::LOGO) {
                $block['data']['image'] = $this->publish(self::LOGO);
            }

            if (blank($block['data']['background_image'] ?? null)) {
                $block['data']['background_image'] = $this->publish(self::HERO_BACKGROUND);
            }
        }

        return $block;
    }

    /**
     * Copy a bundled seed asset to the public disk under a content-hashed name and return its path.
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
