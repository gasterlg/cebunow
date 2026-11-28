{{ config('site.name') }} — {{ $issue->list->label() }} #{{ $issue->issue_number }}

@foreach ($issue->sections ?? [] as $s)
{{ strtoupper($s['heading'] ?? '') }}
{{ strip_tags((string) \App\Support\Markdown::render($s['body'] ?? '')) }}

@endforeach
Read online: {{ $issue->url() }}
Unsubscribe: {{ $unsubscribeUrl }}
