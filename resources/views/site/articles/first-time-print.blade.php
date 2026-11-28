<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>First week in Cebu — checklist · {{ config('site.name') }}</title><meta name="robots" content="noindex">
<style>
 body{font:16px/1.5 system-ui,sans-serif;max-width:720px;margin:2rem auto;padding:0 1rem;color:#1e293b}
 h1{font:700 28px Georgia,serif;color:#0a3a52} h2{font-size:20px;color:#0f5c80;margin-top:2rem;border-bottom:2px solid #f59e1b;padding-bottom:.25rem}
 li{margin:.6rem 0;list-style:none;display:flex;gap:.6rem} li:before{content:"☐";font-size:20px;line-height:1.1}
 small{color:#64748b} .noprint{margin:1rem 0} @media print{.noprint{display:none}}
</style></head><body>
<p class="noprint"><button onclick="window.print()" style="padding:.5rem 1rem;font-size:16px">Print / Save as PDF</button> · <a href="{{ route('first-time') }}">Back to the guides</a></p>
<h1>{{ config('site.name') }}: your first week in Cebu</h1>
<p><small>{{ config('site.tagline') }} · {{ url('/first-time') }}</small></p>
@foreach ($tracks as $t)
    @php $c = $checklists[$t->value] ?? null; @endphp
    @if ($c && $c->steps->isNotEmpty())
        <h2>{{ $c->title }}</h2>
        <ul style="padding:0">@foreach ($c->steps as $s)<li><span><b>{{ $s->label }}</b>@if ($s->summary)<br><small>{{ $s->summary }}</small>@endif @if ($s->article)<br><small>{{ $s->article->url() }}</small>@endif</span></li>@endforeach</ul>
    @endif
@endforeach
<p><small>Checked by people who live here. This is general information, not legal advice.</small></p>
</body></html>
