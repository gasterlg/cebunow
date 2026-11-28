@props(['model'])
@if ($model->is_sponsored)
    <aside class="mb-4 rounded-lg border border-mango-500/40 bg-mango-100 p-3 text-sm text-slate-800" role="note">
        <span class="s-partner mr-1">Partner</span>
        {{ $model->disclosure_text }}@if ($model->sponsor) <span class="text-slate-600">— {{ $model->sponsor->name }}</span>@endif
    </aside>
@endif
@if ($model->has_affiliate_links)
    <p class="mb-4 text-xs text-slate-500">This page contains affiliate links. If you book through them we may earn a commission at no cost to you. It never changes what we recommend.</p>
@endif
