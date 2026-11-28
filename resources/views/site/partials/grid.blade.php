{{-- $items: collection of models --}}
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($items as $item)<x-site.card :item="$item" />@empty<p class="col-span-full text-slate-500">{{ $empty ?? 'Nothing here yet.' }}</p>@endforelse
</div>
