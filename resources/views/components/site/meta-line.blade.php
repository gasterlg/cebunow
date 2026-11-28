@props(['model', 'byline' => true])
<p class="text-sm text-slate-500">
    @if ($byline && $model->author)By <a class="font-medium text-sea-700 hover:underline" href="{{ $model->author->url() }}">{{ $model->author->name }}</a> · @endif
    @if ($model->published_at)Published {{ \App\Support\Manila::format($model->published_at, 'j M Y') }} · @endif
    @if ($model->last_checked_at)<span class="font-medium text-emerald-700">✓ Checked on {{ \App\Support\Manila::format($model->last_checked_at, 'j M Y') }}</span>@endif
</p>
@if ($model->sources)
    <details class="mt-2 text-sm text-slate-600"><summary class="cursor-pointer">Sources</summary>
        <ul class="ml-5 mt-1 list-disc">@foreach ($model->sources as $s)<li><a class="underline" rel="noopener" href="{{ $s['url'] ?? '#' }}">{{ $s['label'] ?? $s['url'] }}</a></li>@endforeach</ul>
    </details>
@endif
