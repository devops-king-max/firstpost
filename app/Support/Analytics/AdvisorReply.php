<?php

declare(strict_types=1);

namespace App\Support\Analytics;

use App\Enums\Analytics\AdvisorChart;
use Illuminate\Support\Str;

/**
 * An answer of the performance chatbot, split into its text and what to show with it. The model asks for charts
 * and the report file with tags (`[[charts: overview, trend]]`, `[[report]]`) that never reach the user; a chart
 * name it made up is dropped.
 */
final readonly class AdvisorReply
{
    /** More charts than this would bury the answer in a small panel. */
    public const int MAX_CHARTS = 2;

    /** @param  list<AdvisorChart>  $charts */
    private function __construct(public string $text, public array $charts, public bool $report) {}

    public static function parse(string $raw): self
    {
        $charts = Str::of($raw)
            ->matchAll('/\[\[\s*charts?\s*:([^\]]*)\]\]/i')
            ->flatMap(fn (string $names): array => explode(',', $names))
            ->map(fn (string $name): ?AdvisorChart => AdvisorChart::tryFrom(Str::lower(trim($name))))
            ->filter()
            ->unique()
            ->take(self::MAX_CHARTS)
            ->values()
            ->all();

        return new self(
            text: trim((string) preg_replace('/\[\[[^\]]*\]\]/', '', $raw)),
            charts: $charts,
            report: Str::isMatch('/\[\[\s*report\s*\]\]/i', $raw),
        );
    }
}
