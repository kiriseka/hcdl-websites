<?php

namespace Database\Seeders;

use App\Enums\MemberStatus;
use App\Enums\MenuItemType;
use App\Enums\NewsType;
use App\Models\Album;
use App\Models\Member;
use App\Models\MemberGroup;
use App\Models\MenuItem;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\ProjectGroup;
use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\ResearchArea;
use App\Models\SiteSetting;
use App\Support\Citation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The content of the lab's former Wix site, rebuilt as editable pages, menus and records.
 *
 * English and Korean texts that did not exist on the old site are drafts for the lab to review.
 */
class ContentSeeder extends Seeder
{
    /**
     * Bundled sponsor logos (seeders/assets/projects/{key}.png) and the words that identify each sponsor
     * in a project's lowercased, space-free sponsor name.
     *
     * @var array<string, list<string>>
     */
    private const SPONSOR_LOGOS = [
        'lg-electronics' => ['lg전자', '엘지전자', 'lgelectronics'],
        'samsung-electronics' => ['삼성전자', 'samsungelectronics'],
        'hyundai-ngv' => ['ngv'],
        'hyundai-motor' => ['현대자동차', 'hyundaimotor'],
        'nrf' => ['한국연구재단', 'nationalresearchfoundationofkorea'],
        'kats' => ['기술표준원'],
        'mohw' => ['보건복지부'],
        'kaeri' => ['한국원자력연구소'],
        'keit' => ['한국산업기술평가관리원'],
        'seoul-digital-foundation' => ['서울디지털재단'],
        'nfs' => ['국립과학수사연구원'],
    ];

    /** @var array<string, int> */
    private array $memberIds = [];

    /** @var array<string, int> */
    private array $memberGroupIds = [];

    /** @var array<string, int> */
    private array $publicationCategoryIds = [];

    public function run(): void
    {
        if (Page::query()->exists()) {
            $this->command?->warn('Content already exists; skipping the content seeder.');

            return;
        }

        $this->seedSettings();
        $this->seedResearchAreas();
        $this->seedMembers();
        $this->seedProjects();
        $this->seedPublications();
        $this->seedAlbums();
        $this->seedNews();
        $this->seedPagesAndMenu();

        Cache::forget(SiteSetting::CACHE_KEY);
    }

    /**
     * Copy a bundled image to the public disk and return its storage path.
     */
    private function media(string $path): string
    {
        Storage::disk('public')->put($path, File::get(database_path("seeders/assets/{$path}")));

        return $path;
    }

    /**
     * @return array<mixed>
     */
    private function data(string $name): array
    {
        return require database_path("seeders/data/{$name}.php");
    }

    private function seedSettings(): void
    {
        SiteSetting::current()->update(['data' => [
            'short_name' => 'HCDL',
            'lab_name' => ['ko' => '인간중심설계연구실', 'en' => 'Human-Centered Design Lab'],
            'tagline' => [
                'ko' => '사람의 인지·감성·행태를 이해하고, 이를 바탕으로 더 쓰기 좋은 제품과 서비스를 설계합니다.',
                'en' => 'We study how people think, feel and behave when they use products, and turn that understanding into better design.',
            ],
            'university' => ['ko' => '경희대학교', 'en' => 'Kyung Hee University'],
            'department' => ['ko' => '공과대학 산업경영공학과', 'en' => 'Department of Industrial and Management Systems Engineering'],
            'logo' => $this->media('site/logo.png'),
            'logo_mark' => $this->media('site/logo-mark.png'),
            'favicon' => 'site/logo-mark.png',
            'address' => [
                'ko' => "(17104) 경기도 용인시 기흥구 덕영대로 1732\n경희대학교 공과대학 432호",
                'en' => "Room 432, College of Engineering, Kyung Hee University\n1732 Deogyeong-daero, Giheung-gu, Yongin-si, Gyeonggi-do 17104, Korea",
            ],
            'phone' => '031-201-5441',
            'email' => 'sbahn@khu.ac.kr',
            'map_embed_url' => 'https://maps.google.com/maps?q='.rawurlencode('경희대학교 국제캠퍼스 공과대학').'&z=16&output=embed',
            'social_links' => [
                ['label' => 'Kyung Hee University', 'url' => 'https://www.khu.ac.kr'],
            ],
            'seo_description' => [
                'ko' => '경희대학교 산업경영공학과 인간중심설계연구실(HCDL) — HCI, 사용자 인터페이스 설계 및 평가, 감성공학, 사용자 모델링 연구.',
                'en' => 'Human-Centered Design Lab (HCDL), Kyung Hee University — research in HCI, user interface design and evaluation, affective engineering and user modeling.',
            ],
        ]]);
    }

    private function seedResearchAreas(): void
    {
        [, $uiDesign, $affective, $modeling] = $this->data('about');

        $areas = [
            [
                'title' => ['ko' => '사용자 인터페이스 설계 및 평가', 'en' => 'User Interface Design & Evaluation'],
                'description' => [
                    'ko' => $uiDesign,
                    'en' => 'A user interface (UI) is where people and devices meet: it shows the state of a device and gives people the tools to control it. We evaluate the cognitive and information-processing problems people run into when perceiving and using a UI, and develop methods to fix them so products become ==easier and more useful==. Our work focuses on haptic interfaces, GUI usability, multi-modal interfaces and ==usability evaluation methodology==.',
                ],
                'image' => 'research/ui-design.png',
            ],
            [
                'title' => ['ko' => '감성공학', 'en' => 'Affective Engineering'],
                'description' => [
                    'ko' => $affective,
                    'en' => 'Affective engineering analyses, in engineering terms, the feelings people have while using a product, and applies them to design. We ==measure and quantify affective responses==, identify how they relate to a product\'s design attributes, and use those relationships in product design.',
                ],
                'image' => 'research/affective-engineering.png',
            ],
            [
                'title' => ['ko' => '사용자 관찰 및 모델링', 'en' => 'User Observation & Modeling'],
                'description' => [
                    'ko' => $modeling,
                    'en' => 'We observe users with a range of observation and interview techniques and analyse their cognitive and behavioural characteristics. In particular, we analyse observation results and large-scale surveys to uncover their underlying structure, and use in-depth interviews to understand ==users\' expectations and motivations==.',
                ],
                'image' => 'research/user-modeling.png',
            ],
        ];

        foreach ($areas as $sort => $area) {
            ResearchArea::query()->create([...$area, 'image' => $this->media($area['image']), 'sort' => $sort + 1]);
        }
    }

    private function seedMembers(): void
    {
        $data = $this->data('members');
        $directorSections = $this->data('director');

        foreach (array_values($data['groups']) as $sort => $name) {
            $key = array_keys($data['groups'])[$sort];
            $this->memberGroupIds[$key] = MemberGroup::query()->create(['name' => $name, 'sort' => $sort + 1])->id;
        }

        foreach ($data['members'] as $sort => $member) {
            $record = Member::query()->create([
                'slug' => $member['slug'],
                'status' => MemberStatus::from($member['status']),
                'member_group_id' => $member['group'] ? $this->memberGroupIds[$member['group']] : null,
                'name' => $member['name'],
                'position' => $member['position'] ?? null,
                'affiliation' => $member['affiliation'] ?? null,
                'photo' => $this->media($member['photo']),
                'email' => $member['email'] ?? null,
                'phone' => $member['phone'] ?? null,
                'interests' => $member['interests'] ?? null,
                'graduation_year' => $member['graduation_year'] ?? null,
                'sections' => ($member['sections'] ?? null) === 'director' ? $directorSections : ($member['sections'] ?? []),
                'links' => [],
                'is_visible' => $member['is_visible'] ?? true,
                'sort' => $sort + 1,
            ]);

            $this->memberIds[$member['slug']] = $record->id;
        }
    }

    private function seedProjects(): void
    {
        foreach ($this->data('projects') as $groupSort => $group) {
            $projectGroup = ProjectGroup::query()->create(['title' => $group['title'], 'sort' => $groupSort + 1]);

            foreach ($group['items'] as $sort => $project) {
                Project::query()->create([
                    ...$project,
                    'logo' => $this->sponsorLogo($project['sponsor'] ?? []),
                    'project_group_id' => $projectGroup->id,
                    'sort' => $sort + 1,
                ]);
            }
        }
    }

    /**
     * Copy the bundled logo of a project's sponsor to the public disk and return its path, if there is one.
     *
     * @param  array<string, string>  $sponsor
     */
    private function sponsorLogo(array $sponsor): ?string
    {
        $name = Str::of(implode(' ', $sponsor))->lower()->replace(' ', '')->toString();

        foreach (self::SPONSOR_LOGOS as $file => $keywords) {
            if (Str::contains($name, $keywords)) {
                return $this->media("projects/{$file}.png");
            }
        }

        return null;
    }

    private function seedPublications(): void
    {
        foreach ($this->data('publications') as $categorySort => $category) {
            $record = PublicationCategory::query()->create(['name' => $category['name'], 'sort' => $categorySort + 1]);
            $this->publicationCategoryIds[$category['name']['en']] = $record->id;

            foreach ($category['items'] as $sort => $publication) {
                Publication::query()->create([
                    ...$publication,
                    ...Citation::parse($publication['citation']) ?? [],
                    'publication_category_id' => $record->id,
                    'sort' => $sort + 1,
                ]);
            }
        }
    }

    private function seedAlbums(): void
    {
        // Oldest first, so the newest album has the highest id and lists first.
        $albums = [
            ['slug' => '2017-fall-conference', 'title' => ['ko' => '2017 추계학술대회', 'en' => '2017 Fall Conference'], 'photos' => ['2017-fall-conference-1']],
            ['slug' => '2018-hci-korea', 'title' => ['ko' => '2018 HCI학회', 'en' => '2018 HCI Korea Conference'], 'photos' => ['2018-hci-conference-1']],
            ['slug' => '2018-spring-conference', 'title' => ['ko' => '2018 춘계학술대회', 'en' => '2018 Spring Conference'], 'photos' => ['2018-spring-conference-1', '2018-spring-conference-2', '2018-spring-conference-3']],
            ['slug' => '2018-1-semester-party', 'title' => ['ko' => '2018-1 종강파티', 'en' => '2018 Spring Semester Party'], 'photos' => ['2018-1-semester-party-1']],
            ['slug' => '2018-summer-joint-workshop', 'title' => ['ko' => '2018 하계 연합 워크샵', 'en' => '2018 Summer Joint Workshop'], 'photos' => ['2018-summer-workshop-1', '2018-summer-workshop-2']],
            ['slug' => '2018-fall-conference', 'title' => ['ko' => '2018 추계학술대회', 'en' => '2018 Fall Conference'], 'photos' => ['2018-fall-conference-1', '2018-fall-conference-2']],
            ['slug' => '2019-spring-conference', 'title' => ['ko' => '2019 춘계학술대회', 'en' => '2019 Spring Conference'], 'photos' => ['2019-spring-conference-1']],
        ];

        foreach ($albums as $album) {
            Album::query()->create([
                ...$album,
                'photos' => array_map(fn (string $photo): string => $this->media("albums/{$photo}.jpg"), $album['photos']),
            ]);
        }
    }

    private function seedNews(): void
    {
        NewsPost::query()->create([
            'slug' => 'new-website',
            'type' => NewsType::Notice,
            'title' => ['ko' => '연구실 홈페이지를 새롭게 단장했습니다', 'en' => 'Our new lab website is live'],
            'excerpt' => [
                'ko' => '구성원, 연구 과제, 논문, 앨범을 한곳에서 더 쉽게 찾아보실 수 있습니다.',
                'en' => 'Members, research projects, publications and photos are now easier to find, in Korean and English.',
            ],
            'body' => [
                'ko' => '<p>인간중심설계연구실 홈페이지를 새롭게 단장했습니다. 이제 한국어와 영어로 구성원, 연구 과제, 논문, 앨범을 확인하실 수 있으며, 연구실 소식도 이곳에서 전해 드리겠습니다.</p>',
                'en' => '<p>We have rebuilt the Human-Centered Design Lab website. You can now browse our members, research projects, publications and photo albums in Korean and English, and we will share lab news here.</p>',
            ],
            'published_at' => now(),
            'is_pinned' => false,
        ]);
    }

    private function seedPagesAndMenu(): void
    {
        [$intro] = $this->data('about');
        $categories = $this->publicationCategoryIds;

        $pages = [
            'home' => [
                'title' => ['ko' => '홈', 'en' => 'Home'],
                'show_banner' => false,
                'content' => [
                    $this->block('hero', [
                        'eyebrow' => ['ko' => '경희대학교 산업경영공학과', 'en' => 'Kyung Hee University · Industrial & Management Systems Engineering'],
                        'heading' => ['ko' => '인간중심설계연구실', 'en' => 'Human-Centered Design Lab'],
                        'text' => [
                            'ko' => "인간과 기술 사이의 경계를 탐구하며,\n인지과학과 공학을 통해 ==더 나은 경험==을 창조합니다.",
                            'en' => "We explore the boundary between people and technology,\ncreating ==better experiences== through cognitive science and engineering.",
                        ],
                        'image' => 'site/logo.png',
                        'background_image' => $this->media('site/hero-background.jpg'),
                        'buttons' => [
                            ['label' => ['ko' => '연구실 소개', 'en' => 'About the lab'], 'url' => '/about', 'style' => 'primary'],
                            ['label' => ['ko' => '연구 과제', 'en' => 'Research projects'], 'url' => '/projects', 'style' => 'secondary'],
                        ],
                    ]),
                    $this->block('research_areas', [
                        'eyebrow' => ['ko' => '연구 분야', 'en' => 'Research'],
                        'heading' => ['ko' => '사람을 이해하는 것에서 설계가 시작됩니다', 'en' => 'Good design starts with understanding people'],
                        'intro' => ['en' => 'Human-Computer Interaction, User Interface Design and Evaluation'],
                    ]),
                    $this->block('stats', ['automatic' => ['publications', 'projects', 'members', 'alumni'], 'extra' => []]),
                    $this->block('news_list', ['heading' => ['ko' => '최근 소식', 'en' => 'Latest news'], 'limit' => 3, 'more_url' => '/news']),
                    $this->block('album_grid', ['heading' => ['ko' => '연구실 앨범', 'en' => 'From the album'], 'limit' => 3, 'more_url' => '/album']),
                    $this->block('contact', ['heading' => ['ko' => '오시는 길', 'en' => 'Visit us'], 'show_map' => true]),
                ],
            ],
            'about' => [
                'title' => ['ko' => '연구실 소개', 'en' => 'About'],
                'subtitle' => ['en' => 'Human-Computer Interaction, User Interface Design and Evaluation'],
                'content' => [
                    $this->block('image_text', [
                        'heading' => ['en' => 'HCDL'],
                        'body' => [
                            'ko' => '<p>'.e($intro).'</p>',
                            'en' => '<p>Our lab studies the ==cognitive, affective and behavioural characteristics== people show while using products. Building on that understanding, we look for ways to improve the overall quality of use of a product and, in turn, how people perceive and feel about it.</p>',
                        ],
                        'image' => $this->media('research/overview.png'),
                        'image_alt' => ['ko' => '연구 분야 개요', 'en' => 'Overview of the research areas'],
                        'image_position' => 'right',
                    ]),
                    $this->block('research_areas', ['heading' => ['ko' => '주요 연구 분야', 'en' => 'Research areas']]),
                ],
            ],
            'professor' => [
                'title' => ['ko' => '지도교수', 'en' => 'Professor'],
                'content' => [$this->block('member_profile', ['member_id' => $this->memberIds['sangwoo-bahn']])],
            ],
            'members' => [
                'title' => ['ko' => '구성원', 'en' => 'Current Members'],
                'content' => [$this->block('member_list', [
                    'status' => MemberStatus::Current->value,
                    'hidden_groups' => [$this->memberGroupIds['director']],
                    'layout' => 'cards',
                    'group_headings' => true,
                ])],
            ],
            'alumni' => [
                'title' => ['ko' => '졸업생', 'en' => 'Alumni'],
                'content' => [$this->block('member_list', [
                    'status' => MemberStatus::Alumni->value,
                    'groups' => [],
                    'layout' => 'detailed',
                    'group_headings' => false,
                ])],
            ],
            'projects' => [
                'title' => ['ko' => '연구 과제', 'en' => 'Research Projects'],
                'content' => [$this->block('project_list', ['groups' => []])],
            ],
            'journal-papers' => [
                'title' => ['ko' => '학술지 논문', 'en' => 'Journal Papers'],
                'content' => [$this->block('publication_list', [
                    'categories' => [$categories['International Journals'], $categories['Domestic Journals']],
                    'show_search' => true,
                ])],
            ],
            'conference-proceedings' => [
                'title' => ['ko' => '학술대회 발표', 'en' => 'Conference Proceedings'],
                'content' => [$this->block('publication_list', [
                    'categories' => [$categories['International Conference Proceedings'], $categories['Domestic Conference Proceedings']],
                    'show_search' => true,
                ])],
            ],
            'news' => [
                'title' => ['ko' => '소식', 'en' => 'News'],
                'subtitle' => ['ko' => '연구실 소식과 공지사항', 'en' => 'News and notices from the lab'],
                'content' => [$this->block('news_list', ['limit' => 0])],
            ],
            'album' => [
                'title' => ['ko' => '앨범', 'en' => 'Album'],
                'content' => [$this->block('album_grid', ['limit' => 0])],
            ],
            'contact' => [
                'title' => ['ko' => '연락처', 'en' => 'Contact us'],
                'content' => [$this->block('contact', ['show_map' => true])],
            ],
        ];

        $pageIds = [];

        foreach ($pages as $slug => $page) {
            $pageIds[$slug] = Page::query()->create([...$page, 'slug' => $slug, 'is_published' => true])->id;
        }

        $menu = [
            ['label' => ['ko' => '홈', 'en' => 'Home'], 'page' => 'home'],
            ['label' => ['ko' => '연구실 소개', 'en' => 'About'], 'page' => 'about'],
            ['label' => ['ko' => '구성원', 'en' => 'Members'], 'children' => [
                ['label' => ['ko' => '지도교수', 'en' => 'Professor'], 'page' => 'professor'],
                ['label' => ['ko' => '재학생', 'en' => 'Current Members'], 'page' => 'members'],
                ['label' => ['ko' => '졸업생', 'en' => 'Alumni'], 'page' => 'alumni'],
            ]],
            ['label' => ['ko' => '연구', 'en' => 'Research'], 'children' => [
                ['label' => ['ko' => '연구 과제', 'en' => 'Research Projects'], 'page' => 'projects'],
                ['label' => ['ko' => '학술지 논문', 'en' => 'Journal Papers'], 'page' => 'journal-papers'],
                ['label' => ['ko' => '학술대회 발표', 'en' => 'Conference Proceedings'], 'page' => 'conference-proceedings'],
            ]],
            ['label' => ['ko' => '소식', 'en' => 'News'], 'page' => 'news'],
            ['label' => ['ko' => '앨범', 'en' => 'Album'], 'page' => 'album'],
            ['label' => ['ko' => '연락처', 'en' => 'Contact'], 'page' => 'contact'],
        ];

        foreach ($menu as $sort => $item) {
            $parent = $this->menuItem($item, $sort, null, $pageIds);

            foreach ($item['children'] ?? [] as $childSort => $child) {
                $this->menuItem($child, $childSort, $parent->id, $pageIds);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  array<string, int>  $pageIds
     */
    private function menuItem(array $item, int $sort, ?int $parentId, array $pageIds): MenuItem
    {
        return MenuItem::query()->create([
            'parent_id' => $parentId,
            'label' => $item['label'],
            'type' => isset($item['page']) ? MenuItemType::Page : MenuItemType::Group,
            'page_id' => isset($item['page']) ? $pageIds[$item['page']] : null,
            'sort' => $sort + 1,
            'is_visible' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{type: string, data: array<string, mixed>}
     */
    private function block(string $type, array $data): array
    {
        return ['type' => $type, 'data' => $data];
    }
}
