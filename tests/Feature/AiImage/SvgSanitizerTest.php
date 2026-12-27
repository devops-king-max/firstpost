<?php

declare(strict_types=1);

use App\Enums\AiImage\Size;
use App\Exceptions\AiImage\InvalidDesignException;
use App\Services\AiImage\SvgRenderer;
use App\Services\AiImage\SvgSanitizer;
use Symfony\Component\Process\ExecutableFinder;

$svg = fn (string $body, string $attributes = ''): string => "<svg xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" {$attributes}>{$body}</svg>";

test('it keeps a plain drawing and sets the canvas', function () use ($svg) {
    $clean = (new SvgSanitizer)->clean(
        "Here it is:\n```svg\n".$svg('<defs><linearGradient id="g"/><g id="den"><circle r="4"/></g></defs><rect fill="url(#g)" width="9" height="9"/><use href="#den"/><text>Cà phê sáng</text>', 'width="5"')."\n```",
        Size::Portrait,
    );

    expect($clean)->toStartWith('<svg')
        ->toContain('width="1080"', 'height="1350"', 'viewBox="0 0 1080 1350"', 'url(#g)', 'href="#den"', 'Cà phê sáng')
        ->not->toContain('```');
});

test('it drops attributes that run code or reach outside the drawing', function (string $attribute) use ($svg) {
    $clean = (new SvgSanitizer)->clean($svg("<rect id=\"kept\" {$attribute}/>"), Size::Square);

    expect($clean)->toContain('id="kept"')
        ->not->toContain('evil');
})->with([
    'handler' => 'onload="evil()"',
    'href' => 'href="https://evil.test/a"',
    'xlink' => 'xlink:href="file:///evil"',
    'javascript' => 'href="javascript:evil()"',
    'url' => 'fill="url(https://evil.test/a)"',
    'mixed urls' => 'style="fill:url(#a);mask:url(//evil.test)"',
    'escaped url' => 'style="fill:\75rl(//evil.test)"',
    'xml base' => 'xml:base="https://evil.test"',
]);

test('it refuses what is not a plain drawing', function (string $answer) {
    expect(fn () => (new SvgSanitizer)->clean($answer, Size::Square))->toThrow(InvalidDesignException::class);
})->with([
    'no svg' => 'Sorry, I cannot do that.',
    'cut off' => '<svg xmlns="http://www.w3.org/2000/svg"><rect',
    'broken xml' => $svg('<g>'),
    'script' => $svg('<script>evil()</script>'),
    'image' => $svg('<image href="https://evil.test/a.png"/>'),
    'foreign object' => $svg('<foreignObject><p xmlns="http://www.w3.org/1999/xhtml">x</p></foreignObject>'),
    'style' => $svg('<style>@import "https://evil.test"</style>'),
    'entity' => $svg('<!DOCTYPE x [<!ENTITY a SYSTEM "file:///etc/passwd">]><text>&a;</text>'),
    'other namespace' => '<svg><rect/></svg>',
    'too large' => $svg('<text>'.str_repeat('a', SvgSanitizer::MAX_BYTES).'</text>'),
    'too many elements' => $svg(str_repeat('<g/>', 5001)),
]);

test('it draws a png of the chosen size with the shipped fonts', function (Size $size) use ($svg) {
    if ((new ExecutableFinder)->find((string) config('trypost.image_studio.renderer')) === null) {
        $this->markTestSkipped('rsvg-convert is not installed.');
    }

    $png = app(SvgRenderer::class)->png(
        (new SvgSanitizer)->clean($svg('<text x="100" y="200" font-size="80" font-family="Be Vietnam Pro">Tuyển</text>'), $size),
        $size,
    );
    $image = imagecreatefromstring($png);
    $dark = collect(range(100, 300))->contains(fn (int $x): bool => imagecolorsforindex($image, imagecolorat($image, $x, 180))['red'] < 100);

    expect([imagesx($image), imagesy($image), $dark])->toBe([$size->width(), $size->height(), true]);
})->with(Size::cases());
