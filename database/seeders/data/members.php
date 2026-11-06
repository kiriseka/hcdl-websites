<?php

// Imported from the lab's former Wix site (kyungheehcdl.wixsite.com/hcdlab): the professor from /member,
// current members from /professor and alumni from /al. Students and alumni last synced on 6 Nov 2026.
// Names without a Korean spelling on the old site are English only; the site falls back automatically.

$education = ['ko' => '학력', 'en' => 'Education'];
$thesis = ['ko' => '학위 논문', 'en' => 'Graduation thesis'];

$alumnus = fn (string $slug, string $name, string $interests, int $year, array $degrees, string $thesisTitle): array => [
    'slug' => $slug,
    'status' => 'alumni',
    'group' => null,
    'name' => ['en' => $name],
    'photo' => "members/{$slug}.jpg",
    'interests' => ['en' => $interests],
    'graduation_year' => $year,
    'sections' => [
        ['heading' => $education, 'body' => ['en' => '<ul>'.implode('', array_map(fn (string $degree): string => "<li>{$degree}</li>", $degrees)).'</ul>']],
        ['heading' => $thesis, 'body' => ['en' => "<p>{$thesisTitle}</p>"]],
    ],
];

$khuMs = fn (int $year): string => "M.S., Department of Industrial and Management Systems Engineering, Kyung Hee University, {$year}";
$khuBs = fn (int $year): string => "B.S., Department of Industrial and Management Systems Engineering, Kyung Hee University, {$year}";
$mjuBs = fn (int $year): string => "B.S., Department of Industrial and Management Engineering, Myongji University, {$year}";

return [
    'groups' => [
        'director' => ['ko' => '지도교수', 'en' => 'Director'],
        'phd' => ['ko' => '박사과정', 'en' => 'Ph.D. Students'],
        'integrated' => ['ko' => '석박사통합과정', 'en' => 'Integrated M.S.-Ph.D. Students'],
        'post-ms' => ['ko' => '석사 후 연구원', 'en' => 'Post-M.S. Researchers'],
        'ms' => ['ko' => '석사과정', 'en' => 'M.S. Students'],
        'undergraduate' => ['ko' => '학부 연구생', 'en' => 'Undergraduate Students'],
    ],

    'members' => [
        [
            'slug' => 'sangwoo-bahn',
            'status' => 'current',
            'group' => 'director',
            'name' => ['ko' => '반상우', 'en' => 'Sangwoo Bahn'],
            'position' => ['ko' => '교수', 'en' => 'Professor'],
            'affiliation' => [
                'ko' => "경희대학교 산업경영공학과\n공과대학 부학장",
                'en' => "Department of Industrial and Management Systems Engineering, Kyung Hee University\nVice Dean, College of Engineering",
            ],
            'photo' => 'members/sangwoo-bahn.jpg',
            'email' => 'sbahn@khu.ac.kr, panlot@gmail.com',
            'phone' => '031-201-3654',
            'interests' => [
                'ko' => '사용성 및 사용자 인터페이스 설계·평가, 환자 안전, 사용자 모델링, 감성공학, 수면의 질 분석',
                'en' => 'Usability, user interface design & evaluation, patient safety, user modeling, affective engineering, sleep quality analysis',
            ],
            'sections' => 'director',
        ],
        [
            'slug' => 'frensen-salim',
            'status' => 'current',
            'group' => 'phd',
            'name' => ['en' => 'Frensen Salim'],
            'photo' => 'members/frensen-salim.jpg',
            'email' => 'frensen.salim@khu.ac.kr',
            'interests' => ['en' => 'HCI, UI/UX, Psychology'],
        ],
        [
            'slug' => 'maulana-hamdani',
            'status' => 'current',
            'group' => 'integrated',
            'name' => ['en' => 'Maulana Hamdani'],
            'photo' => 'members/maulana-hamdani.jpg',
            'email' => 'maulana.hamdani@khu.ac.kr',
            'interests' => ['en' => 'HCI, UI/UX, Ergonomics'],
        ],
        [
            'slug' => 'yoon-soyoon',
            'status' => 'current',
            'group' => 'ms',
            'name' => ['en' => 'Yoon Soyoon'],
            'photo' => 'members/yoon-soyoon.jpg',
            'email' => 'ysy4626@khu.ac.kr',
            'interests' => ['en' => 'Ergonomics, UI/UX, HCI'],
        ],
        [
            'slug' => 'kang-donghee',
            'status' => 'current',
            'group' => 'undergraduate',
            'name' => ['en' => 'Kang Donghee'],
            'photo' => 'members/kang-donghee.jpg',
            'email' => 'wishope18@khu.ac.kr',
            'interests' => ['en' => 'Ergonomics'],
        ],
        [
            'slug' => 'hong-kijun',
            'status' => 'current',
            'group' => 'undergraduate',
            'name' => ['en' => 'Hong Kijun'],
            'photo' => 'members/hong-kijun.jpg',
            'email' => 'hkj37505816@gmail.com',
            'interests' => ['en' => 'Human Factors and Ergonomics, Human–AI Interaction, User Experience Research'],
        ],
        [
            'slug' => 'yang-nabeen',
            'status' => 'current',
            'group' => 'undergraduate',
            'name' => ['en' => 'Yang Nabeen'],
            'photo' => 'members/yang-nabeen.jpg',
            'email' => 'nacong@khu.ac.kr',
            'interests' => ['en' => 'Ergonomics'],
        ],
        // No longer listed on Wix: kept in the database, but not shown on the site.
        [
            'slug' => 'lee-sinhyoung',
            'status' => 'current',
            'group' => 'undergraduate',
            'name' => ['en' => 'Lee Sinhyoung'],
            'photo' => 'members/lee-sinhyoung.jpg',
            'email' => 'dltls5303@khu.ac.kr',
            'interests' => ['en' => 'Ergonomics, Ergonomic product design and development'],
            'is_visible' => false,
        ],

        $alumnus('ha-jiwoong', 'Ha Jiwoong', 'Ergonomics, Safety Engineering', 2021, [$khuMs(2021), $khuBs(2020)],
            'A Study on the Perceived Security and Convenience According to the Authentication Method of Mobile Banking Applications'),
        $alumnus('kim-jeongyeon', 'Kim Jeongyeon', 'HCI, Usability', 2019, [$khuMs(2019), $mjuBs(2017)],
            'Classification of Gait Patterns and Derivation of Gender Prediction Factors of Koreans'),
        $alumnus('kim-jihee', 'Kim Jihee', 'Usability Evaluation, Product Design', 2020, [$khuMs(2020), $khuBs(2018)],
            'Development of a Sizing System for Head-Related Products Designs Based on Head Anthropometric Measurements of Koreans'),
        $alumnus('jung-sungwook', 'Jung Sungwook', 'UI Design, UX Test', 2020, [$khuMs(2020), $khuBs(2018)],
            'Classification of Gait Patterns and Derivation of Gender Prediction Factors of Koreans'),
        $alumnus('bang-seonghwan', 'Bang Seonghwan', 'HCI, Ergonomics', 2020, [$khuMs(2020), $khuBs(2018)],
            'Exploring Gender Predictors of Lower limb joint movements in gait using machine learning classification model'),
        $alumnus('song-haseung', 'Song Haseung', 'Human Factors, UX', 2020, [$khuMs(2020), $mjuBs(2018)],
            'Wearing Comfort of Wireless Earphones According to Ear Dimensions and Product Form Factors'),
        $alumnus('son-juhyun', 'Son Juhyun', 'UX Test, Human Factors, Ergonomics', 2020, [$khuMs(2020), $khuBs(2019)],
            'A Study on the Classification of Sleep Stages Using the Variation of Heartbeat According to the Transition of Sleep Stages'),
    ],
];
