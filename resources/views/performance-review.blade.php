@php
    $range = $report['dashboard']['range'];
    $sections = ['good' => '#01A36C', 'warn' => '#D97706', 'info' => '#0B6F72'];
    $totals = ['views', 'engagements', 'follows', 'engagement_rate'];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('performance.review.title') }} {{ $range['start'] }} – {{ $range['end'] }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body { margin: 0; background: #eef3f3; color: #1f1f3d; font: 14px/1.55 -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
        main { max-width: 800px; margin: 24px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 30px rgba(0, 0, 0, .08); }
        header { padding: 28px 32px; color: #fff; background: linear-gradient(90deg, #5BC8C0, #47A070, #9BBF3B); }
        header h1 { margin: 0 0 4px; font-size: 26px; }
        header p { margin: 0; opacity: .95; }
        section { padding: 20px 32px 0; break-inside: avoid; }
        h2 { margin: 0 0 12px; font-size: 16px; color: #0B6F72; }
        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .card { border: 1px solid #d5e2e2; border-top: 4px solid #5BC8C0; border-radius: 10px; padding: 12px; }
        .card span { display: block; color: #5f5f78; font-size: 12px; }
        .card b { font-size: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #e3ecec; text-align: right; }
        th:first-child, td:first-child { text-align: left; }
        th { background: #E8F7F6; font-size: 12px; }
        ul { list-style: none; margin: 0; padding: 0; }
        li { margin-bottom: 8px; padding: 10px 14px; background: #f7fafa; border-left: 4px solid; border-radius: 6px; break-inside: avoid; }
        footer { padding: 20px 32px 28px; color: #5f5f78; font-size: 12px; }
        .print { display: block; margin: 0 auto 32px; padding: 12px 28px; border: 0; border-radius: 999px; background: #0B6F72; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        @media print {
            body { background: #fff; }
            main { max-width: none; margin: 0; box-shadow: none; border-radius: 0; }
            .print { display: none; }
        }
    </style>
</head>
<body>
    <main>
        <header>
            <h1>{{ __('performance.review.title') }}</h1>
            <p>{{ $range['start'] }} – {{ $range['end'] }} · {{ $report['pages']->map(fn ($page) => $page->display_name ?? $page->username)->implode(', ') }}</p>
        </header>

        @if ($report['has_data'])
            <section>
                <h2>{{ __('performance.review.totals') }}</h2>
                <div class="cards">
                    @foreach ($totals as $key)
                        <div class="card">
                            <span>{{ __('performance.review.metrics.'.$key) }}</span>
                            <b>{{ data_get($report, "dashboard.kpis.{$key}.value") === null ? '--' : round((float) data_get($report, "dashboard.kpis.{$key}.value"), 2) }}</b>
                            <span>{{ __('performance.review.previous') }}: {{ data_get($report, "dashboard.kpis.{$key}.previous") === null ? '--' : round((float) data_get($report, "dashboard.kpis.{$key}.previous"), 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section>
                <h2>{{ __('performance.review.pages') }}</h2>
                <table>
                    <tr>
                        <th>{{ __('performance.review.page') }}</th>
                        <th>{{ __('performance.review.posts') }}</th>
                        <th>{{ __('performance.review.metrics.views') }}</th>
                        <th>{{ __('performance.review.metrics.engagements') }}</th>
                        <th>{{ __('performance.review.metrics.follows') }}</th>
                        <th>KPI</th>
                    </tr>
                    @foreach ($report['page_cards'] as $card)
                        <tr>
                            <td>{{ $card['name'] }}</td>
                            <td>{{ $card['posts'] }}</td>
                            <td>{{ $card['views'] }}</td>
                            <td>{{ $card['engagements'] }}</td>
                            <td>{{ $card['follows'] }}</td>
                            <td>{{ $card['score'] === null ? '--' : $card['score'].'%' }}</td>
                        </tr>
                    @endforeach
                </table>
            </section>

            @foreach ($sections as $level => $color)
                @if ($findings->has($level))
                    <section>
                        <h2>{{ __('performance.review.'.$level) }}</h2>
                        <ul>
                            @foreach ($findings->get($level) as $finding)
                                <li style="border-color: {{ $color }}">{{ $finding['text'] }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endforeach
        @else
            <section><p>{{ __('performance.review.empty') }}</p></section>
        @endif

        <footer>{{ __('performance.review.note') }}</footer>
    </main>
    <button type="button" class="print" onclick="window.print()">{{ __('performance.review.print') }}</button>
</body>
</html>
