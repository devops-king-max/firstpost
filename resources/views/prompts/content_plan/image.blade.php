A single eye-catching image for a Facebook feed post by {{ $channel_name }}, landscape 16:9.
Theme of the post: {!! $hook !!}
@if(filled($pillar))
Content pillar: {!! $pillar !!}
@endif
@if(filled($image_text))
The image shows this short headline as large, clean, perfectly legible text, spelled exactly as written: "{!! $image_text !!}". No other text.
@else
No text in the image.
@endif
Modern, professional social media design with a clear focal point and generous space around the headline. No logos, no watermarks, no real people's faces or brands.
@if(filled($feedback))
The approver asked for these changes: {!! $feedback !!}
@endif
