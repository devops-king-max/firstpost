<?php

declare(strict_types=1);

namespace App\Support\Export;

/**
 * Writes CSV that Excel, Numbers and Google Sheets all open the same way: UTF-8 with a byte order mark (so Vietnamese
 * and other accents read right in Excel), Windows line endings, and cells a spreadsheet would run as a formula kept
 * as text.
 */
class CsvWriter
{
    public const string BOM = "\u{FEFF}";

    /**
     * @param  resource  $stream
     */
    public static function start($stream): void
    {
        fwrite($stream, self::BOM);
    }

    /**
     * @param  resource  $stream
     * @param  list<int|float|string|null>  $cells
     */
    public static function line($stream, array $cells): void
    {
        fputcsv($stream, array_map(self::cell(...), $cells), escape: '', eol: "\r\n");
    }

    /**
     * Text starting with =, +, -, @ or a tab is prefixed with a quote, so opening the file never runs it.
     */
    public static function cell(int|float|string|null $value): string
    {
        $cell = (string) $value;

        if (! is_string($value)) {
            return $cell;
        }

        if (preg_match('/^[=+\-@\t\r]/', $cell) !== 1) {
            return $cell;
        }

        return "'{$cell}";
    }
}
