<?php

declare(strict_types=1);

namespace App\Support\Analytics;

use App\Enums\Analytics\AdvisorChart;
use Illuminate\Support\Str;

/**
 * An answer of the performance chatbot, split into its text and what to show with it. The model asks for charts
 * the report and review files and follow-up questions with tags (`[[charts: overview, trend]]`, `[[report]]`,
 * `[[review]]`, `[[next: question | question]]`) that never reach the user; a chart name it made up is dropped.
 */
final readonly class AdvisorReply
{
    /** More charts than this would bury the answer in a small panel. */
    public const int MAX_CHARTS = 2;

    public const int MAX_FOLLOW_UPS = 2;

    /**
     * @param  list<AdvisorChart>  $charts
     * @param  list<string>  $followUps
     */
    private function __construct(
        public string $text,
        public array $charts,
        public bool $report,
        public bool $review,
        public array $followUps,
    ) {}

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

        $followUps = Str::of($raw)
            ->matchAll('/\[\[\s*next\s*:([^\]]*)\]\]/i')
            ->flatMap(fn (string $questions): array => explode('|', $questions))
            ->map(fn (string $question): string => Str::limit(trim($question), 120, ''))
            ->filter()
            ->unique()
            ->take(self::MAX_FOLLOW_UPS)
            ->values()
            ->all();

        return new self(
            text: trim((string) preg_replace('/\[\[[^\]]*\]\]/', '', $raw)),
            charts: $charts,
            report: Str::isMatch('/\[\[\s*report\s*\]\]/i', $raw),
            review: Str::isMatch('/\[\[\s*review\s*\]\]/i', $raw),
            followUps: $followUps,
        );
    }
}
