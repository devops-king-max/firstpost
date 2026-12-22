<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

use RuntimeException;
use ZipArchive;

/**
 * A one-sheet .xlsx of text and number cells for Excel and Google Sheets, with optional formatting: column widths, a frozen
 * header, an autofilter, merged cells and a style per row or per cell.
 *
 * A style is a small array: `bold`, `size` (points), `color` and `fill` (hex like `#0F766E`), `wrap`, `border`,
 * `align` (`left`, `center`, `right`) and `valign` (`top`, `center`, `bottom`).
 */
class SimpleXlsx
{
    /**
     * @param  list<list<string|int|float|null>>  $rows  a number is stored as a number, so Excel can add it up
     * @param  array{
     *     widths?: list<float|int>,
     *     freezeRows?: int,
     *     autofilter?: array{row: int, columns: int},
     *     merges?: list<array{row: int, from: int, to: int}>,
     *     rowStyles?: array<int, array<string, mixed>>,
     *     cellStyles?: array<int, array<int, array<string, mixed>>>,
     *     heights?: array<int, float|int>,
     * }  $layout  rows and columns counted from 0
     */
    public static function build(array $rows, string $sheetName = 'Content plan', array $layout = []): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Could not create the Excel file.');
        }

        $styles = new SimpleXlsxStyles;
        $sheet = self::sheet($rows, $layout, $styles);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="'.self::escape(self::sheetName($sheetName)).'" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->addFromString('xl/styles.xml', $styles->xml());
        $zip->close();

        $content = (string) file_get_contents($path);
        @unlink($path);

        return $content;
    }

    /**
     * @param  list<list<string|int|float|null>>  $rows  a number is stored as a number, so Excel can add it up
     * @param  array<string, mixed>  $layout
     */
    private static function sheet(array $rows, array $layout, SimpleXlsxStyles $styles): string
    {
        $rowStyles = data_get($layout, 'rowStyles', []);
        $cellStyles = data_get($layout, 'cellStyles', []);
        $heights = data_get($layout, 'heights', []);
        $columns = max(1, ...array_map('count', $rows ?: [[]]));
        $xml = '';

        foreach ($rows as $r => $row) {
            $rowStyle = $rowStyles[$r] ?? null;
            $height = isset($heights[$r]) ? ' ht="'.$heights[$r].'" customHeight="1"' : '';
            $xml .= '<row r="'.($r + 1).'"'.$height.'>';
            $last = $rowStyle === null ? count($row) : $columns;

            for ($c = 0; $c < $last; $c++) {
                $value = (string) ($row[$c] ?? '');
                $style = $cellStyles[$r][$c] ?? $rowStyle;
                $xf = $style === null ? 0 : $styles->index($style);

                if ($value === '' && $xf === 0) {
                    continue;
                }

                $reference = self::column($c).($r + 1);
                $styleAttribute = $xf === 0 ? '' : ' s="'.$xf.'"';

                if ($value === '') {
                    $xml .= '<c r="'.$reference.'"'.$styleAttribute.'/>';

                    continue;
                }

                if (is_int($row[$c]) || is_float($row[$c])) {
                    $xml .= '<c r="'.$reference.'"'.$styleAttribute.'><v>'.$value.'</v></c>';

                    continue;
                }

                $xml .= '<c r="'.$reference.'"'.$styleAttribute.' t="inlineStr"><is><t xml:space="preserve">'.self::escape($value).'</t></is></c>';
            }

            $xml .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .self::sheetViews($layout)
            .'<sheetFormatPr defaultRowHeight="15"/>'
            .self::columnWidths($layout)
            .'<sheetData>'.$xml.'</sheetData>'
            .self::autofilter($layout)
            .self::merges($layout)
            .'<pageMargins left="0.4" right="0.4" top="0.5" bottom="0.5" header="0.3" footer="0.3"/>'
            .'<pageSetup orientation="landscape" fitToWidth="1" fitToHeight="0"/>'
            .'</worksheet>';
    }

    /**
     * @param  array<string, mixed>  $layout
     */
    private static function sheetViews(array $layout): string
    {
        $frozen = (int) data_get($layout, 'freezeRows', 0);

        if ($frozen <= 0) {
            return '<sheetViews><sheetView workbookViewId="0" zoomScale="110"/></sheetViews>';
        }

        $topLeft = 'A'.($frozen + 1);

        return '<sheetViews><sheetView workbookViewId="0" zoomScale="110"><pane ySplit="'.$frozen.'" topLeftCell="'.$topLeft.'" activePane="bottomLeft" state="frozen"/><selection pane="bottomLeft" activeCell="'.$topLeft.'" sqref="'.$topLeft.'"/></sheetView></sheetViews>';
    }

    /**
     * @param  array<string, mixed>  $layout
     */
    private static function columnWidths(array $layout): string
    {
        $widths = data_get($layout, 'widths', []);

        if (blank($widths)) {
            return '';
        }

        $xml = '';

        foreach ($widths as $index => $width) {
            $xml .= '<col min="'.($index + 1).'" max="'.($index + 1).'" width="'.$width.'" customWidth="1"/>';
        }

        return "<cols>{$xml}</cols>";
    }

    /**
     * @param  array<string, mixed>  $layout
     */
    private static function autofilter(array $layout): string
    {
        $filter = data_get($layout, 'autofilter');

        if ($filter === null) {
            return '';
        }

        return '<autoFilter ref="'.self::filterRange($filter).'"/>';
    }

    /**
     * @param  array{row: int, columns: int}  $filter
     */
    private static function filterRange(array $filter): string
    {
        $row = (int) data_get($filter, 'row') + 1;

        return 'A'.$row.':'.self::column((int) data_get($filter, 'columns') - 1).$row;
    }

    /**
     * @param  array<string, mixed>  $layout
     */
    private static function merges(array $layout): string
    {
        $merges = data_get($layout, 'merges', []);

        if (blank($merges)) {
            return '';
        }

        $xml = '';

        foreach ($merges as $merge) {
            $row = (int) data_get($merge, 'row') + 1;
            $xml .= '<mergeCell ref="'.self::column((int) data_get($merge, 'from')).$row.':'.self::column((int) data_get($merge, 'to')).$row.'"/>';
        }

        return '<mergeCells count="'.count($merges).'">'.$xml.'</mergeCells>';
    }

    /**
     * Excel refuses a sheet name over 31 characters or holding any of : \ / ? * [ ].
     */
    private static function sheetName(string $name): string
    {
        $clean = trim(str_replace([':', '\\', '/', '?', '*', '[', ']'], ' ', $name));

        if ($clean === '') {
            return 'Sheet';
        }

        return mb_substr($clean, 0, 31);
    }

    private static function column(int $index): string
    {
        $name = '';

        for ($index++; $index > 0; $index = intdiv($index - 1, 26)) {
            $name = chr(65 + (($index - 1) % 26)).$name;
        }

        return $name;
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
