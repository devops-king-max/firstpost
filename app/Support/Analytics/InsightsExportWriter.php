<?php

declare(strict_types=1);

namespace App\Support\Analytics;

use App\Enums\Analytics\ExportFormat;
use App\Support\Export\CsvWriter;

/**
 * Writes the sections built by BuildInsightsExport as CSV or Markdown.
 */
class InsightsExportWriter
{
    /**
     * @param  array{title: string, meta: list<array{0: string, 1: string}>, sections: list<array{title: string, headers: list<string>, rows: iterable<list<int|float|string|null>>}>}  $export
     * @param  resource  $stream
     */
    public static function write(ExportFormat $format, array $export, $stream): void
    {
        match ($format) {
            ExportFormat::Csv => self::csv($export, $stream),
            ExportFormat::Markdown => self::markdown($export, $stream),
        };
    }

    /**
     * @param  array{title: string, meta: list<array{0: string, 1: string}>, sections: list<array{title: string, headers: list<string>, rows: iterable<list<int|float|string|null>>}>}  $export
     * @param  resource  $stream
     */
    private static function csv(array $export, $stream): void
    {
        CsvWriter::start($stream);
        CsvWriter::line($stream, [data_get($export, 'title')]);

        foreach (data_get($export, 'meta') as $meta) {
            CsvWriter::line($stream, $meta);
        }

        foreach (data_get($export, 'sections') as $section) {
            CsvWriter::line($stream, []);
            CsvWriter::line($stream, [data_get($section, 'title')]);
            CsvWriter::line($stream, data_get($section, 'headers'));

            foreach (data_get($section, 'rows') as $row) {
                CsvWriter::line($stream, $row);
            }
        }
    }

    /**
     * @param  array{title: string, meta: list<array{0: string, 1: string}>, sections: list<array{title: string, headers: list<string>, rows: iterable<list<int|float|string|null>>}>}  $export
     * @param  resource  $stream
     */
    private static function markdown(array $export, $stream): void
    {
        fwrite($stream, '# '.self::markdownCell(data_get($export, 'title'))."\n\n");

        foreach (data_get($export, 'meta') as [$label, $value]) {
            fwrite($stream, '- **'.self::markdownCell($label).':** '.self::markdownCell($value)."\n");
        }

        foreach (data_get($export, 'sections') as $section) {
            $headers = data_get($section, 'headers');
            $rows = self::peekable(data_get($section, 'rows'));
            fwrite($stream, "\n## ".self::markdownCell(data_get($section, 'title'))."\n\n");
            fwrite($stream, self::markdownRow($headers));
            fwrite($stream, '| '.implode(' | ', self::markdownAlignment(count($headers), $rows['first']))." |\n");

            foreach ($rows['rows'] as $row) {
                fwrite($stream, self::markdownRow($row));
            }

            if ($rows['first'] === null) {
                fwrite($stream, self::markdownRow(array_fill(0, count($headers), null)));
            }
        }
    }

    /**
     * The section's first row and every row, read once: the rows may be a lazy query, and the first decides how
     * each column is aligned before any row is written.
     *
     * @param  iterable<list<int|float|string|null>>  $rows
     * @return array{first: list<int|float|string|null>|null, rows: iterable<list<int|float|string|null>>}
     */
    private static function peekable(iterable $rows): array
    {
        $iterator = (fn (): \Generator => yield from $rows)();

        if (! $iterator->valid()) {
            return ['first' => null, 'rows' => []];
        }

        $first = $iterator->current();

        $all = (function () use ($iterator): \Generator {
            while ($iterator->valid()) {
                yield $iterator->current();
                $iterator->next();
            }
        })();

        return ['first' => $first, 'rows' => $all];
    }

    /**
     * Numbers line up on the right, text on the left.
     *
     * @param  list<int|float|string|null>|null  $first
     * @return list<string>
     */
    private static function markdownAlignment(int $columns, ?array $first): array
    {
        $alignment = [];

        for ($column = 0; $column < $columns; $column++) {
            $alignment[] = self::isNumber($first[$column] ?? null) ? '---:' : ':---';
        }

        return $alignment;
    }

    private static function isNumber(int|float|string|null $value): bool
    {
        if (is_int($value) || is_float($value)) {
            return true;
        }

        return is_string($value) && preg_match('/^-?\d[\d.,]*%?$/', $value) === 1;
    }

    /** @param list<int|float|string|null> $cells */
    private static function markdownRow(array $cells): string
    {
        return '| '.implode(' | ', array_map(fn (int|float|string|null $cell): string => $cell === null ? '—' : self::markdownCell((string) $cell), $cells))." |\n";
    }

    private static function markdownCell(string $value): string
    {
        return str_replace(['\\', '|', "\r\n", "\n", "\r"], ['\\\\', '\\|', ' ', ' ', ' '], $value);
    }
}
