<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Image\ParseImageFileName;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * `resources/js/lib/imageFileName.ts` mirrors `ParseImageFileName`, so the upload can warn about a name the server
 * would leave unmatched. Both read the same corpus of file names (good ones, impossible dates, hours and minutes out of
 * range, bad weekdays, names in no format) and every answer, the parsed parts or the reason, must match.
 */
test('the typescript file name parser agrees with the php one on every corpus name', function () {
    $corpusPath = base_path('tests/fixtures/image-file-name-corpus.json');
    $corpus = json_decode(file_get_contents($corpusPath), true, flags: JSON_THROW_ON_ERROR);

    $node = (new ExecutableFinder)->find('node');

    if ($node === null) {
        $this->markTestSkipped('node is unavailable');
    }

    $process = (new Process([
        $node,
        base_path('tests/fixtures/image-file-name-harness.ts'),
        resource_path('js/lib/imageFileName.ts'),
        $corpusPath,
    ]))->mustRun();

    $fromPhp = array_map(fn (string $name): array => [
        'parts' => ParseImageFileName::parse($name),
        'failure' => ParseImageFileName::failure($name),
    ], $corpus);

    $fromTypeScript = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

    $labels = array_map(fn (int $index, string $name): string => "{$index}: {$name}", array_keys($corpus), $corpus);

    expect(array_combine($labels, $fromTypeScript))->toEqual(array_combine($labels, $fromPhp));
});

test('the php parser says why a name does not parse', function (string $name, ?string $failure) {
    expect(ParseImageFileName::failure($name))->toBe($failure)
        ->and(ParseImageFileName::parse($name) === null)->toBe($failure !== null);
})->with([
    'parses' => ['LX-P17_T4-03-02_19h.png', null],
    'leap day' => ['LX-P17_T4-29-02_19h.png', null],
    'not in the format' => ['IMG_2031.jpg', 'format'],
    'no weekday' => ['LX-P17_03-02_19h.png', 'format'],
    'weekday out of range' => ['LX-P17_T8-03-02_19h.png', 'weekday'],
    'weekday word' => ['LX-P17_Mon-03-02_19h.png', 'weekday'],
    '31 February' => ['LX-P17_T4-31-02_19h.png', 'date'],
    '30 February' => ['LX-P17_T4-30-02_19h.png', 'date'],
    '31 April' => ['LX-P17_T4-31-04_19h.png', 'date'],
    'day zero' => ['LX-P17_T4-00-02_19h.png', 'date'],
    'month 13' => ['LX-P17_T4-03-13_19h.png', 'date'],
    'month zero' => ['LX-P17_T4-03-00_19h.png', 'date'],
    'hour 24' => ['LX-P17_T4-03-02_24h.png', 'hour'],
    'minute 75' => ['LX-P17_T4-03-02_19h75.png', 'minute'],
]);
