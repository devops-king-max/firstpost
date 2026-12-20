<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

/**
 * The style sheet of a SimpleXlsx file: each distinct style array gets one cell format, built from fonts, fills and
 * borders that are shared when they repeat. Index 0 is Excel's plain default.
 */
class SimpleXlsxStyles
{
    /** @var list<string> */
    private array $fonts = ['<font><sz val="11"/><name val="Calibri"/><family val="2"/></font>'];

    /** @var list<string> Excel reserves the first two fills. */
    private array $fills = ['<fill><patternFill patternType="none"/></fill>', '<fill><patternFill patternType="gray125"/></fill>'];

    /** @var list<string> */
    private array $borders = ['<border><left/><right/><top/><bottom/><diagonal/></border>'];

    /** @var list<string> */
    private array $formats = ['<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'];

    /** @var array<string, int> */
    private array $formatIndex = [];

    /**
     * @param  array<string, mixed>  $style
     */
    public function index(array $style): int
    {
        $key = json_encode($this->normalized($style), JSON_THROW_ON_ERROR);

        if (isset($this->formatIndex[$key])) {
            return $this->formatIndex[$key];
        }

        $font = $this->register($this->fonts, $this->font($style));
        $fill = $this->register($this->fills, $this->fill($style));
        $border = $this->register($this->borders, $this->border($style));

        $this->formats[] = '<xf numFmtId="0" fontId="'.$font.'" fillId="'.$fill.'" borderId="'.$border.'" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            .$this->alignment($style).'</xf>';

        return $this->formatIndex[$key] = count($this->formats) - 1;
    }

    public function xml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="'.count($this->fonts).'">'.implode('', $this->fonts).'</fonts>'
            .'<fills count="'.count($this->fills).'">'.implode('', $this->fills).'</fills>'
            .'<borders count="'.count($this->borders).'">'.implode('', $this->borders).'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="'.count($this->formats).'">'.implode('', $this->formats).'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    /**
     * @param  array<string, mixed>  $style
     * @return array<string, mixed>
     */
    private function normalized(array $style): array
    {
        ksort($style);

        return $style;
    }

    /**
     * @param  list<string>  $list
     */
    private function register(array &$list, string $xml): int
    {
        $index = array_search($xml, $list, true);

        if ($index !== false) {
            return (int) $index;
        }

        $list[] = $xml;

        return count($list) - 1;
    }

    /**
     * @param  array<string, mixed>  $style
     */
    private function font(array $style): string
    {
        $bold = data_get($style, 'bold') === true ? '<b/>' : '';
        $size = (float) data_get($style, 'size', 11);
        $color = $this->color(data_get($style, 'color'));
        $colorXml = $color === null ? '' : '<color rgb="'.$color.'"/>';

        return "<font>{$bold}<sz val=\"{$size}\"/>{$colorXml}<name val=\"Calibri\"/><family val=\"2\"/></font>";
    }

    /**
     * @param  array<string, mixed>  $style
     */
    private function fill(array $style): string
    {
        $color = $this->color(data_get($style, 'fill'));

        if ($color === null) {
            return '<fill><patternFill patternType="none"/></fill>';
        }

        return '<fill><patternFill patternType="solid"><fgColor rgb="'.$color.'"/><bgColor indexed="64"/></patternFill></fill>';
    }

    /**
     * @param  array<string, mixed>  $style
     */
    private function border(array $style): string
    {
        if (data_get($style, 'border') !== true) {
            return '<border><left/><right/><top/><bottom/><diagonal/></border>';
        }

        $side = '<color rgb="FFD4DEDC"/>';

        return "<border><left style=\"thin\">{$side}</left><right style=\"thin\">{$side}</right><top style=\"thin\">{$side}</top><bottom style=\"thin\">{$side}</bottom><diagonal/></border>";
    }

    /**
     * @param  array<string, mixed>  $style
     */
    private function alignment(array $style): string
    {
        $horizontal = (string) data_get($style, 'align', 'general');
        $vertical = (string) data_get($style, 'valign', 'top');
        $wrap = data_get($style, 'wrap') === true ? ' wrapText="1"' : '';

        return "<alignment horizontal=\"{$horizontal}\" vertical=\"{$vertical}\"{$wrap}/>";
    }

    /**
     * "#0f766e" → "FF0F766E"; null for anything that is not a 6-digit hex color.
     */
    private function color(mixed $hex): ?string
    {
        if (! is_string($hex) || preg_match('/^#?([0-9a-f]{6})$/i', trim($hex), $match) !== 1) {
            return null;
        }

        return 'FF'.strtoupper($match[1]);
    }
}
