<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('mail.idea_approval_decision.title') }} · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f7f6f3; color: #292928; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Inter, sans-serif; line-height: 1.5; }
        main { max-width: 640px; margin: 0 auto; padding: 40px 16px; }
        .brand { font-weight: 700; font-size: 18px; margin-bottom: 24px; text-align: center; }
        .card { background: #fff; border: 1px solid #e7e5e0; border-radius: 12px; padding: 28px; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .sub { color: #5a5a59; font-size: 14px; margin: 0 0 8px; }
        label, .label { display: block; font-size: 13px; font-weight: 600; margin: 18px 0 6px; }
        .hint { font-weight: 400; color: #5a5a59; }
        input[type=text], textarea { width: 100%; font: inherit; font-size: 14px; color: inherit; border: 1px solid #d6d3cc; border-radius: 8px; padding: 10px 12px; background: #fff; }
        input[type=text]:focus, textarea:focus { outline: 2px solid #a78bfa; border-color: transparent; }
        textarea { resize: vertical; }
        textarea.body { min-height: 180px; }
        textarea.feedback { min-height: 110px; background: #fffbeb; }
        .readonly { white-space: pre-line; font-size: 14px; background: #f7f6f3; border-radius: 8px; padding: 14px; margin: 0; }
        img { display: block; width: 100%; height: auto; border-radius: 8px; margin-top: 8px; }
        .notice { border-radius: 8px; padding: 12px 14px; font-size: 14px; margin: 12px 0 6px; background: #fef3c7; }
        .notice.success { background: #dcfce7; }
        .error { color: #b91c1c; font-size: 13px; margin: 6px 0 0; }
        .actions { display: flex; gap: 10px; margin-top: 24px; flex-wrap: wrap; }
        button { font: inherit; font-weight: 600; border-radius: 8px; padding: 11px 20px; cursor: pointer; border: 1px solid #292928; }
        .approve { background: #292928; color: #fff; }
        .reject { background: #fff; color: #b45309; border-color: #fcd34d; }
        .muted { color: #5a5a59; font-size: 14px; margin: 0; }
    </style>
</head>
<body>
<main>
    <div class="brand">{{ config('app.name') }}</div>
    <div class="card">
        <h1>{{ __('mail.idea_approval_decision.heading') }}</h1>
        @if($open)
            <p class="sub">{{ __('mail.idea_approval_decision.intro') }}</p>
        @endif

        @if($message)
            <div class="notice {{ $success ? 'success' : '' }}" data-testid="idea-approval-message">{{ $message }}</div>
        @endif

        @if($open)
            <form method="POST" action="{{ $approveUrl }}" id="review">
                @csrf

                <label for="title">{{ __('mail.idea_approval_requested.title_label') }}</label>
                <input type="text" id="title" name="title" maxlength="255" value="{{ old('title', $idea->title) }}">
                @error('title')<p class="error">{{ $message }}</p>@enderror

                <label for="body">
                    {{ __('mail.idea_approval_requested.content_label') }}
                    <span class="hint">· {{ __('mail.idea_approval_decision.edit_hint') }}</span>
                </label>
                <textarea class="body" id="body" name="body" data-testid="idea-approval-body">{{ old('body', $idea->body) }}</textarea>
                @error('body')<p class="error">{{ $message }}</p>@enderror

                @foreach($images as $image)
                    <img src="{{ $image }}" alt="">
                @endforeach

                <p class="label">{{ __('mail.idea_approval_requested.channels_label') }}</p>
                <p class="muted">{{ $channels }}</p>

                <label for="feedback">
                    {{ __('mail.idea_approval_decision.feedback_label') }}
                    <span class="hint">· {{ __('mail.idea_approval_decision.feedback_hint') }}</span>
                </label>
                <textarea class="feedback" id="feedback" name="feedback" maxlength="{{ $feedbackMax }}" placeholder="{{ __('mail.idea_approval_decision.feedback_placeholder') }}" data-testid="idea-approval-feedback" @if($decision === 'reject') autofocus @endif>{{ old('feedback') }}</textarea>
                @error('feedback')<p class="error">{{ $message }}</p>@enderror

                <div class="actions">
                    <button type="submit" class="approve" data-testid="idea-approval-approve">
                        {{ __('mail.idea_approval_decision.approve') }}
                    </button>
                    <button type="submit" class="reject" formaction="{{ $rejectUrl }}" data-testid="idea-approval-reject">
                        {{ __('mail.idea_approval_decision.reject') }}
                    </button>
                </div>
            </form>
        @else
            @if(filled($idea->title))
                <p class="label">{{ __('mail.idea_approval_requested.title_label') }}</p>
                <p style="margin:0">{{ $idea->title }}</p>
            @endif
            <p class="label">{{ __('mail.idea_approval_requested.content_label') }}</p>
            <p class="readonly">{{ filled($idea->body) ? $idea->body : __('mail.idea_approval_requested.no_text') }}</p>
            @if(filled($idea->approval_feedback))
                <p class="label">{{ __('mail.idea_approval_decision.feedback_label') }}</p>
                <p class="readonly">{{ $idea->approval_feedback }}</p>
            @endif
        @endif
    </div>
</main>
</body>
</html>
