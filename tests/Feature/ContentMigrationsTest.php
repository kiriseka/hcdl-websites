<?php

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\MemberGroup;
use App\Models\Page;
use App\Models\ResearchArea;
use App\Models\SiteSetting;
use Database\Seeders\ContentSeeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

const IMAGES_MIGRATION = '2026_11_06_014542_update_site_images_from_hcd_lab';
const MEMBERS_MIGRATION = '2026_11_06_014543_sync_members_and_alumni_from_wix';

/**
 * Run a data migration's up() against the current test database.
 */
function runMigration(string $name): void
{
    (require database_path("migrations/{$name}.php"))->up();
}

function seedAsset(string $path): string
{
    return File::get(database_path("seeders/assets/{$path}"));
}

beforeEach(function () {
    Storage::fake('public');
});

it('leaves an empty database alone, as on migrate:fresh before seeding', function () {
    runMigration(IMAGES_MIGRATION);
    runMigration(MEMBERS_MIGRATION);

    expect(Member::query()->count())->toBe(0)
        ->and(MemberGroup::query()->count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

it('gives a fresh install the hcd-lab pictures and the Wix members and alumni', function () {
    $this->seed(ContentSeeder::class);

    expect(ResearchArea::query()->orderBy('sort')->pluck('image')->all())
        ->toBe(['research/ui-design.png', 'research/affective-engineering.png', 'research/user-modeling.png'])
        ->and(Storage::disk('public')->get('research/ui-design.png'))->toBe(seedAsset('research/ui-design.png'))
        ->and(Storage::disk('public')->get('site/logo.png'))->toBe(seedAsset('site/logo.png'))
        ->and(Page::query()->where('slug', 'home')->first()->content[0]['data']['background_image'])->toBe('site/hero-background.jpg');

    $this->get('/members')->assertOk()
        ->assertSeeInOrder(['박사과정', 'Frensen Salim', '석박사통합과정', 'Maulana Hamdani', '석사과정', 'Yoon Soyoon', '학부 연구생', 'Kang Donghee', 'Hong Kijun', 'Yang Nabeen'])
        ->assertDontSee(['Lee Sinhyoung', 'Ha Jiwoong']);
    $this->get('/alumni')->assertOk()->assertSee(['Ha Jiwoong', 'Mobile Banking Applications', 'Son Juhyun']);

    // No longer listed on Wix: kept in the database, but hidden.
    expect(Member::query()->where('slug', 'lee-sinhyoung')->first()->is_visible)->toBeFalse();

    expect(Member::query()->where('slug', 'sangwoo-bahn')->first()->sections)->toBe(require database_path('seeders/data/director.php'));
});

it('brings the hcd-lab pictures to a site seeded before they were bundled', function () {
    $this->seed(ContentSeeder::class);

    $home = Page::query()->where('slug', 'home')->first();
    $content = $home->content;
    unset($content[0]['data']['background_image']);
    $home->update(['content' => $content]);
    $custom = ResearchArea::factory()->create(['image' => 'research/custom.png']);

    runMigration(IMAGES_MIGRATION);

    $hashed = fn (string $name, string $extension): string => '/^'.preg_quote($name, '/').'-[0-9a-f]{8}\.'.$extension.'$/';
    $images = ResearchArea::query()->whereKeyNot($custom->id)->orderBy('sort')->pluck('image');

    expect($images[0])->toMatch($hashed('research/ui-design', 'png'))
        ->and($images[1])->toMatch($hashed('research/affective-engineering', 'png'))
        ->and($images[2])->toMatch($hashed('research/user-modeling', 'png'))
        ->and(Storage::disk('public')->get($images[0]))->toBe(seedAsset('research/ui-design.png'))
        ->and($custom->fresh()->image)->toBe('research/custom.png');

    $hero = $home->fresh()->content[0]['data'];
    expect($hero['image'])->toMatch($hashed('site/logo', 'png'))
        ->and($hero['background_image'])->toMatch($hashed('site/hero-background', 'jpg'))
        ->and(Storage::disk('public')->get($hero['background_image']))->toBe(seedAsset('site/hero-background.jpg'))
        ->and(SiteSetting::get('logo'))->toBe($hero['image']);

    $about = Page::query()->where('slug', 'about')->first()->content[0]['data']['image'];
    expect($about)->toMatch($hashed('research/overview', 'png'));
    $this->get('/about')->assertOk()->assertSee(Storage::disk('public')->url($about));
});

it('brings existing members and alumni in line with the Wix pages, leaving the professor alone', function () {
    $this->seed(ContentSeeder::class);

    $professor = Member::query()->where('slug', 'sangwoo-bahn')->first();
    $professorBefore = $professor->getAttributes();

    // The state of a site seeded before the update.
    Member::query()->where('slug', 'kim-jihee')->first()->update(['name' => ['en' => 'Edited in admin']]);
    Member::query()->where('slug', 'kang-donghee')->delete();
    Member::query()->where('slug', 'ha-jiwoong')->first()->update(['status' => MemberStatus::Current, 'graduation_year' => null, 'sections' => []]);
    MemberGroup::query()->where('name->en', 'Integrated M.S.-Ph.D. Students')->delete();
    MemberGroup::query()->where('name->en', 'Ph.D. Students')->first()->update(['name' => ['ko' => '옛 이름', 'en' => 'Ph.D. Students']]);
    Member::query()->where('slug', 'lee-sinhyoung')->first()->update(['is_visible' => true, 'name' => ['en' => 'Old name']]);
    $guest = Member::factory()->create(['slug' => 'zz-guest', 'name' => ['en' => 'ZZ Guest']]);
    $guestBefore = $guest->fresh()->getAttributes();

    runMigration(MEMBERS_MIGRATION);

    expect(Member::query()->where('slug', 'kim-jihee')->first()->name)->toBe('Kim Jihee')
        ->and(Member::query()->where('slug', 'ha-jiwoong')->first())
        ->status->toBe(MemberStatus::Alumni)
        ->graduation_year->toBe(2021)
        ->and(Member::query()->where('slug', 'lee-sinhyoung')->first())
        ->is_visible->toBeFalse()
        ->name->toBe('Lee Sinhyoung')
        ->and($guest->fresh()->getAttributes())->toBe($guestBefore)
        ->and($professor->fresh()->getAttributes())->toBe($professorBefore);

    $kang = Member::query()->where('slug', 'kang-donghee')->first();
    expect($kang->photo)->toMatch('/^members\/kang-donghee-[0-9a-f]{8}\.jpg$/')
        ->and(Storage::disk('public')->get($kang->photo))->toBe(seedAsset('members/kang-donghee.jpg'));

    $groups = MemberGroup::query()->orderBy('sort')->get()->map(fn (MemberGroup $group): string => $group->getTranslation('name', 'en'));
    expect($groups->all())->toBe(['Director', 'Ph.D. Students', 'Integrated M.S.-Ph.D. Students', 'Post-M.S. Researchers', 'M.S. Students', 'Undergraduate Students'])
        ->and(Member::query()->where('slug', 'maulana-hamdani')->first()->group->getTranslation('name', 'ko'))->toBe('석박사통합과정')
        ->and(Member::query()->where('slug', 'frensen-salim')->first()->group->getTranslation('name', 'ko'))->toBe('박사과정');

    $this->get('/members')->assertOk()
        ->assertSeeInOrder(['Frensen Salim', 'Maulana Hamdani', 'Yoon Soyoon', 'Kang Donghee', 'Hong Kijun', 'Yang Nabeen'])
        ->assertDontSee(['Lee Sinhyoung', 'Ha Jiwoong']);
    $this->get('/alumni')->assertOk()->assertSee(['Ha Jiwoong', 'Kim Jihee']);
});
