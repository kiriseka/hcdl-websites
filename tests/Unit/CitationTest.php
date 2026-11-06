<?php

use App\Support\Citation;

it('splits a journal reference into its parts', function () {
    expect(Citation::parse('Song, Y., Bae, J., Bahn, S., &amp; Yun, M. H. (2025). Real-time motion sickness measurement: Feasibility and application of the real-time motion sickness scale (RMS). Applied Ergonomics, 128, 104507.'))
        ->toBe([
            'authors' => 'Song, Y., Bae, J., Bahn, S., & Yun, M. H.',
            'title' => 'Real-time motion sickness measurement: Feasibility and application of the real-time motion sickness scale (RMS)',
            'venue' => 'Applied Ergonomics',
            'volume' => '128',
            'pages' => '104507',
            'location' => null,
        ]);
});

it('reads older references that separate the title and journal with commas', function () {
    expect(Citation::parse('Song, J.B., Lee, C., Bahn, S., & Yun, M.H. (2015). Development of an Algorithm for Job Rotation Scheduling based on Job Characteristics and Physical Workload, Work, 53(3), 511-521.'))
        ->toMatchArray([
            'title' => 'Development of an Algorithm for Job Rotation Scheduling based on Job Characteristics and Physical Workload',
            'venue' => 'Work',
            'volume' => '53(3)',
            'pages' => '511-521',
        ]);
});

it('reads a volume that follows the journal after a period', function () {
    expect(Citation::parse('Ryu, G., Jung, I., Bahn, S. (2023). Risk factors of musculoskeletal disorders in loading and unloading tasks of couriers. Work. 76(1), 135-145.'))
        ->toMatchArray(['venue' => 'Work', 'volume' => '76(1)', 'pages' => '135-145']);
});

it('treats a lone long number as an article number', function () {
    expect(Citation::parse('Bahn, S., &amp; Nam, C. S. (2026). A Teaming Framework. Reliability Engineering &amp; System Safety, 113551.'))
        ->toMatchArray(['venue' => 'Reliability Engineering & System Safety', 'volume' => null, 'pages' => '113551']);
});

it('keeps the place and dates of a conference paper', function () {
    expect(Citation::parse('Lim, S.I., Woo, J.C., Bahn, S., &amp; Nam, C.S. (2012). The Effect of Individuals&apos; Mood State and Personality Trait on the Cognitive Processing of Emotional Stimuli, Proceedings of the Human Factors and Ergonomics Society Annual Meeting, Boston, U.S.A., 22-26 Oct. 2012.'))
        ->toMatchArray([
            'title' => "The Effect of Individuals' Mood State and Personality Trait on the Cognitive Processing of Emotional Stimuli",
            'venue' => 'Proceedings of the Human Factors and Ergonomics Society Annual Meeting',
            'location' => 'Boston, U.S.A., 22-26 Oct. 2012',
        ]);
});

it('reads Korean references', function () {
    expect(Citation::parse('지수찬, 김용민, 반상우, 윤명환. (2015). 한국 성인 남성 체형 특성 및 분류. 대한인간공학회 춘계학술대회.'))
        ->toMatchArray([
            'authors' => '지수찬, 김용민, 반상우, 윤명환',
            'title' => '한국 성인 남성 체형 특성 및 분류',
            'venue' => '대한인간공학회 춘계학술대회',
        ]);
});

it('gives up on text that is not a reference', function (?string $citation) {
    expect(Citation::parse($citation))->toBeNull();
})->with([
    'no year' => 'Some notes about a paper',
    'no venue' => 'Bahn, S. (2020). Only a title.',
    'empty' => null,
]);
