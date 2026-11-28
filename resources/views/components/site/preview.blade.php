@props(['model'])
@if (auth()->check() && $model->status && ! $model->isPublished())
    <div class="mb-4 rounded-lg border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900">Preview — this is <strong>{{ $model->status->label() }}</strong> and not public.</div>
    @push('jsonld')<meta name="robots" content="noindex">@endpush
@endif
