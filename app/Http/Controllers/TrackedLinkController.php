<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TrackedLink;
use App\Models\TrackedLinkClick;
use App\Support\LinkSource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Public short link: counts the visit, then sends the visitor on to the real page. */
class TrackedLinkController extends Controller
{
    public function __invoke(Request $request, string $code): RedirectResponse
    {
        $link = TrackedLink::query()->where('code', $code)->firstOrFail();

        if (! LinkSource::isBot($request->userAgent())) {
            TrackedLinkClick::query()->create([
                'tracked_link_id' => $link->id,
                'source' => LinkSource::classify($request->headers->get('referer')),
                'referrer_host' => LinkSource::host($request->headers->get('referer')),
                'clicked_at' => now(),
            ]);
        }

        return redirect()->away($link->destination_url, 302, ['Cache-Control' => 'no-store']);
    }
}
