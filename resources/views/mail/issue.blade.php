<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>{{ $issue->subject }}</title></head>
<body style="margin:0;background:#f4f7f9;font-family:-apple-system,Segoe UI,Helvetica,Arial,sans-serif;color:#1e293b;">
<span style="display:none;max-height:0;overflow:hidden;">{{ $issue->preheader }}</span>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:16px;">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fff;border-radius:8px;">
<tr><td style="background:#0c4a67;color:#fff;padding:20px 24px;border-radius:8px 8px 0 0;">
    <div style="font-size:22px;font-weight:700;font-family:Georgia,serif;">{{ config('site.name') }}</div>
    <div style="font-size:13px;color:#aedcf0;">{{ $issue->list->label() }} · #{{ $issue->issue_number }}</div></td></tr>
<tr><td style="padding:24px;font-size:16px;line-height:1.55;">
@foreach ($issue->sections ?? [] as $s)
    @if (! empty($s['heading']))<h2 style="font-size:19px;color:#0a3a52;margin:24px 0 8px;">{{ $s['heading'] }}</h2>@endif
    <div>{!! \App\Support\Markdown::render($s['body'] ?? '') !!}</div>
@endforeach
@if ($issue->partner)<p style="margin-top:24px;padding:12px;background:#ffecd1;border-radius:6px;font-size:14px;"><strong style="color:#c25f06;">PARTNER</strong> · {{ $issue->partner->name }}</p>@endif
<p style="margin-top:28px;font-size:14px;"><a href="{{ $issue->url() }}" style="color:#0f5c80;">Read this online</a></p>
</td></tr>
<tr><td style="padding:16px 24px;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;">
    You’re getting this because you signed up at {{ config('site.name') }}. An independent publication by {{ config('site.entity') }}.<br>
    <a href="{{ $unsubscribeUrl }}" style="color:#64748b;">Unsubscribe in one click</a>
</td></tr>
</table></td></tr></table></body></html>
