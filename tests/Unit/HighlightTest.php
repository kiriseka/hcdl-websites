<?php

use App\Support\Highlight;

it('highlights the phrases wrapped in double equals', function () {
    expect((string) Highlight::text('인지과학과 공학을 통해 ==더 나은 경험==을 ==창조==합니다.', 'highlight-solid'))
        ->toBe('인지과학과 공학을 통해 <mark class="highlight-solid">더 나은 경험</mark>을 <mark class="highlight-solid">창조</mark>합니다.');
});

it('escapes the rest of the text', function () {
    expect((string) Highlight::text('<script>alert(1)</script> ==<b>bold</b>=='))
        ->toBe('&lt;script&gt;alert(1)&lt;/script&gt; <mark class="highlight">&lt;b&gt;bold&lt;/b&gt;</mark>');
});

it('leaves stray or spaced equals signs alone', function (string $text) {
    expect((string) Highlight::text($text))->toBe(e($text));
})->with([
    'lone marker' => 'a ==b',
    'comparison' => 'if a == b then c',
    'spaced phrase' => 'x == y == z',
    'across lines' => "==first\nsecond==",
]);

it('returns nothing for blank text', function (?string $text) {
    expect(Highlight::text($text))->toBeNull();
})->with(['null' => null, 'empty' => '', 'spaces' => '   ']);

it('highlights phrases in HTML text but never inside tags', function () {
    expect(Highlight::html('<p>Say ==hi== <img alt="a==b==" src="data:image/png;base64,AA=="> and ==bye==</p>'))
        ->toBe('<p>Say <mark class="highlight">hi</mark> <img alt="a==b==" src="data:image/png;base64,AA=="> and <mark class="highlight">bye</mark></p>');
});
