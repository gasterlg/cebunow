<div>
    <h1 class="adm-h1">Media library</h1>

    <form wire:submit="save" class="a-card mb-6 grid gap-4 p-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="up" class="a-label">Image (jpg, png, webp; max 8 MB)</label>
            <input id="up" type="file" wire:model="upload" accept="image/*" class="a-input">
            @error('upload')<p class="a-error">{{ $message }}</p>@enderror
            @if ($upload)<img src="{{ $upload->temporaryUrl() }}" class="mt-2 h-24 rounded border" alt="">@endif
        </div>
        <div>
            <label class="a-label" for="credit">Credit <span class="text-red-500">*</span></label>
            <input id="credit" type="text" wire:model="credit" class="a-input" placeholder="Photo: Name Surname">
            @error('credit')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="a-label" for="alt">Alt text <span class="text-red-500">*</span></label>
            <input id="alt" type="text" wire:model="alt" class="a-input" placeholder="Describe the image for screen readers">
            @error('alt')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" wire:model="isFirstHand" class="rounded border-slate-300"> First-hand photo (taken by our team)</label>
        <div class="sm:col-span-2"><button class="a-btn a-btn-primary" wire:loading.attr="disabled" wire:target="upload,save">Upload</button></div>
    </form>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($items as $m)
            <div class="a-card overflow-hidden" wire:key="m-{{ $m->id }}">
                <img src="{{ $m->url() }}" alt="{{ $m->alt }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                <div class="p-2 text-xs">
                    <p class="font-mono text-slate-400">#{{ $m->id }}</p>
                    @if ($editing === $m->id)
                        <input wire:model="editCredit" class="a-input mb-1" placeholder="Credit">
                        <input wire:model="editAlt" class="a-input mb-1" placeholder="Alt">
                        <label class="mb-1 flex items-center gap-1"><input type="checkbox" wire:model="editFirstHand"> first-hand</label>
                        <button wire:click="update" class="a-btn a-btn-primary px-2 py-0.5">Save</button>
                    @else
                        <p class="truncate" title="{{ $m->alt }}">{{ $m->alt ?: '⚠ no alt text' }}</p>
                        <p class="truncate text-slate-500">{{ $m->credit ?: '⚠ no credit' }}@if ($m->is_first_hand) · first-hand @endif</p>
                        <div class="mt-1 flex gap-2">
                            <button wire:click="edit({{ $m->id }})" class="text-sky-700 hover:underline">Edit</button>
                            @if (auth()->user()->canPublish())<button wire:click="delete({{ $m->id }})" wire:confirm="Delete this image?" class="text-red-600 hover:underline">Delete</button>@endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
