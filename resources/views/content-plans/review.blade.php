<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ __('content_plans.review.page_title', ['brand' => $brand->name, 'month' => $month]) }}</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; background: #f7f6f3; color: #292928; font: 15px/1.55 Inter, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
    .wrap { max-width: 760px; margin: 0 auto; padding: 20px 14px 120px; }
    header { margin-bottom: 18px; }
    .eyebrow { font-size: 12px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: #6b6b69; }
    h1 { margin: 4px 0 6px; font-size: 24px; line-height: 1.25; }
    .muted { color: #6b6b69; font-size: 14px; }
    .notice { border-radius: 12px; padding: 14px 16px; margin: 14px 0; font-size: 14px; }
    .notice.ok { background: #dcfce7; color: #14532d; }
    .notice.warn { background: #fef3c7; color: #78350f; }
    .card { background: #fff; border: 1px solid #eae8e5; border-left: 5px solid #eae8e5; border-radius: 14px; padding: 16px; margin-top: 14px; }
    .card.approved { border-color: #bbf7d0; background: #f0fdf4; }
    .meta { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; font-size: 12px; color: #6b6b69; }
    .code { background: #292928; color: #fff; border-radius: 6px; padding: 2px 7px; font-weight: 700; }
    .chip { border-radius: 999px; padding: 2px 9px; font-weight: 600; color: #292928; }
    .hook { margin: 10px 0 2px; font-size: 17px; font-weight: 700; line-height: 1.35; }
    .angle { font-size: 13px; color: #6b6b69; }
    .box { margin-top: 10px; background: #f7f6f3; border-radius: 8px; padding: 8px 10px; font-size: 13px; }
    .points { margin-top: 10px; white-space: pre-line; font-size: 14px; }
    .images { margin-top: 12px; display: flex; gap: 8px; overflow-x: auto; }
    .images img { width: 180px; height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid #eae8e5; flex: none; }
    .caption { margin-top: 10px; white-space: pre-line; font-size: 14px; background: #f7f6f3; border-radius: 8px; padding: 10px 12px; }
    .caption .muted { display: block; margin-bottom: 4px; font-size: 12px; }
    .cta { margin-top: 6px; color: #166534; font-size: 13px; }
    .prev { margin-top: 10px; background: #fef3c7; color: #78350f; border-radius: 8px; padding: 8px 10px; font-size: 13px; }
    .decision { margin-top: 14px; border-top: 1px dashed #eae8e5; padding-top: 12px; }
    .approve { display: inline-flex; align-items: center; gap: 10px; font-weight: 600; cursor: pointer; user-select: none; }
    .approve input { width: 22px; height: 22px; accent-color: #16a34a; }
    textarea { width: 100%; margin-top: 10px; min-height: 64px; border: 1px solid #dedbd6; border-radius: 10px; padding: 10px; font: inherit; font-size: 14px; resize: vertical; }
    .bar { position: fixed; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,.96); border-top: 1px solid #eae8e5; padding: 12px 14px; }
    .bar .in { max-width: 760px; margin: 0 auto; display: flex; gap: 10px; align-items: center; }
    .bar .count { flex: 1; font-size: 13px; color: #6b6b69; }
    button { border: 0; border-radius: 10px; padding: 12px 18px; font: inherit; font-weight: 700; cursor: pointer; }
    .primary { background: #16a34a; color: #fff; }
    .ghost { background: #f1efeb; color: #292928; }
    .result { margin-top: 12px; font-size: 14px; font-weight: 600; }
    .result.yes { color: #15803d; } .result.no { color: #b45309; }
  </style>
</head>
<body>
<div class="wrap">
  <header>
    <div class="eyebrow">{{ __('content_plans.review.page_eyebrow', ['round' => $review->round]) }}</div>
    <h1>{{ $brand->name }} · {{ __('content_plans.review.page_month', ['month' => $month]) }}</h1>
    <div class="muted">{{ __('content_plans.review.page_intro', ['count' => count($review->items), 'date' => $expires]) }}</div>
  </header>

  @if($state === 'answered')
    <div class="notice ok">{{ __('content_plans.review.page_answered') }}</div>
  @elseif($state === 'replaced')
    <div class="notice warn">{{ __('content_plans.review.page_replaced') }}</div>
  @elseif($state === 'expired')
    <div class="notice warn">{{ __('content_plans.review.page_expired') }}</div>
  @elseif($nothingDecided)
    <div class="notice warn">{{ __('content_plans.review.page_nothing') }}</div>
  @elseif(filled($results))
    <div class="notice ok">{{ __('content_plans.review.page_partial', ['count' => $remaining, 'date' => $expires]) }}</div>
  @endif

  <form method="POST" action="{{ $submitUrl }}" id="review">
    @csrf
    @foreach($review->items as $post)
      @php($pillar = $pillars->get($post['pillar'] ?? ''))
      @php($result = $results[$post['id']] ?? null)
      <div class="card {{ $result && $result['approved'] ? 'approved' : '' }}" style="border-left-color: {{ $pillar['color'] ?? '#eae8e5' }}">
        <div class="meta">
          <span class="code">{{ $post['code'] }}</span>
          <span>{{ $post['publish_cell'] }}</span>
          @if($pillar)<span class="chip" style="background: {{ $pillar['color'] }}">{{ $pillar['code'] }} · {{ $pillar['name'] }}</span>@endif
        </div>
        <div class="hook">{{ $post['hook'] }}</div>
        @if($post['angle'])<div class="angle">{{ $post['angle'] }}</div>@endif
        @if($post['image_text'])<div class="box"><span class="muted">{{ __('content_plans.review.image_text') }}:</span> {{ $post['image_text'] }}</div>@endif
        @if($post['caption_points'])<div class="points">{{ $post['caption_points'] }}</div>@endif
        @if($post['cta'])<div class="cta">→ {{ $post['cta'] }}</div>@endif
        @if(filled($post['images'] ?? []))<div class="images">@foreach($post['images'] as $url)<img src="{{ $url }}" alt="{{ __('content_plans.review.images') }}" loading="lazy">@endforeach</div>@endif
        @if(filled($post['caption'] ?? null))<div class="caption"><span class="muted">{{ __('content_plans.review.caption') }}:</span>{{ $post['caption'] }}</div>@endif
        @if($post['previous_feedback'])<div class="prev">{{ __('content_plans.review.previous_feedback') }}: {{ $post['previous_feedback'] }}</div>@endif

        @if($state === 'waiting' && ! $result)
          <div class="decision">
            <label class="approve">
              <input type="hidden" name="answers[{{ $post['id'] }}][approved]" value="0">
              <input type="checkbox" name="answers[{{ $post['id'] }}][approved]" value="1" data-approve>
              {{ __('content_plans.review.approve') }}
            </label>
            <textarea name="answers[{{ $post['id'] }}][feedback]" maxlength="2000" placeholder="{{ __('content_plans.review.feedback_placeholder') }}"></textarea>
          </div>
        @elseif($result)
          <div class="result {{ $result['approved'] ? 'yes' : 'no' }}">
            {{ $result['approved'] ? '✓ '.__('content_plans.review.approved') : __('content_plans.review.needs_changes') }}@if($result['feedback']) — “{{ $result['feedback'] }}”@endif
          </div>
        @endif
      </div>
    @endforeach

    @if($state === 'waiting')
      <div class="bar"><div class="in">
        <span class="count" id="count"></span>
        <button type="button" class="ghost" id="all">{{ __('content_plans.review.approve_all') }}</button>
        <button type="submit" class="primary">{{ __('content_plans.review.submit') }}</button>
      </div></div>
    @endif
  </form>
</div>
@if($state === 'waiting')
<script>
  (function () {
    var boxes = Array.prototype.slice.call(document.querySelectorAll('[data-approve]'));
    var count = document.getElementById('count');
    var label = @json(__('content_plans.review.counter'));
    var update = function () {
      var n = boxes.filter(function (b) { return b.checked; }).length;
      count.textContent = label.replace(':approved', n).replace(':total', boxes.length);
      boxes.forEach(function (b) { b.closest('.card').classList.toggle('approved', b.checked); });
    };
    boxes.forEach(function (b) { b.addEventListener('change', update); });
    document.getElementById('all').addEventListener('click', function () {
      var all = boxes.every(function (b) { return b.checked; });
      boxes.forEach(function (b) { b.checked = !all; });
      update();
    });
    update();
  })();
</script>
@endif
</body>
</html>
