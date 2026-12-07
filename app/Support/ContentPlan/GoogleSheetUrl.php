<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

use App\Exceptions\ContentPlan\InvalidContentPlanException;
use Illuminate\Support\Uri;

/**
 * The spreadsheet id and tab gid of a Google Sheet link, as copied from the
 * browser: https://docs.google.com/spreadsheets/d/<id>/edit?gid=<gid>#gid=<gid>.
 */
class GoogleSheetUrl
{
    /**
     * @return array{sheet_id: string, gid: string}
     */
    public static function parse(string $url): array
    {
        $uri = Uri::of(trim($url));
        $segments = $uri->pathSegments()->values();
        $marker = $segments->search('d');

        if ($segments->first() !== 'spreadsheets' || $marker === false) {
            throw new InvalidContentPlanException("Not a Google Sheet link: {$url}");
        }

        $sheetId = (string) $segments->get($marker + 1, '');

        if (blank($sheetId)) {
            throw new InvalidContentPlanException("The link has no spreadsheet id: {$url}");
        }

        $gid = self::gid($uri);

        if (preg_match('/^\d+$/', $gid) !== 1) {
            throw new InvalidContentPlanException("The link names no tab (gid): {$url}");
        }

        return ['sheet_id' => $sheetId, 'gid' => $gid];
    }

    /**
     * The tab sits in the query (?gid=) or, as the browser copies it, in the fragment (#gid=).
     */
    private static function gid(Uri $uri): string
    {
        $fromQuery = (string) $uri->query()->get('gid', '');

        if (filled($fromQuery)) {
            return $fromQuery;
        }

        // The fragment is not a query Uri can read, so its "gid=…" pairs go through parse_str.
        parse_str((string) $uri->fragment(), $fragment);

        return (string) data_get($fragment, 'gid', '');
    }
}
