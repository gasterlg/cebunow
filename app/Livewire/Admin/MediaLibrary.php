<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use App\Support\ImageVariants;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class MediaLibrary extends Component
{
    use WithFileUploads, WithPagination;

    public $upload;

    public string $credit = '';

    public string $alt = '';

    public bool $isFirstHand = false;

    public ?int $editing = null;

    public string $editCredit = '';

    public string $editAlt = '';

    public bool $editFirstHand = false;

    public function save(): void
    {
        $this->validate([
            'upload' => ['required', 'image', 'max:8192', 'mimes:jpg,jpeg,png,webp,avif'],
            'credit' => ['required', 'string', 'max:255'],
            'alt' => ['required', 'string', 'max:255'],
        ]);

        $path = $this->upload->store('media/'.now()->format('Y/m'), 'public');
        [$w, $h] = @getimagesize(Storage::disk('public')->path($path)) ?: [null, null];

        $media = Media::create([
            'path' => $path, 'credit' => $this->credit, 'alt' => $this->alt,
            'is_first_hand' => $this->isFirstHand, 'width' => $w, 'height' => $h,
            'uploaded_by' => auth()->id(),
        ]);
        ImageVariants::generate($media);

        $this->reset('upload', 'credit', 'alt', 'isFirstHand');
        session()->flash('status', 'Image uploaded.');
    }

    public function edit(int $id): void
    {
        $m = Media::findOrFail($id);
        $this->editing = $id;
        $this->editCredit = (string) $m->credit;
        $this->editAlt = (string) $m->alt;
        $this->editFirstHand = $m->is_first_hand;
    }

    public function update(): void
    {
        $this->validate(['editCredit' => 'required|max:255', 'editAlt' => 'required|max:255']);
        Media::findOrFail($this->editing)->update([
            'credit' => $this->editCredit, 'alt' => $this->editAlt, 'is_first_hand' => $this->editFirstHand,
        ]);
        $this->editing = null;
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->canPublish(), 403);
        $m = Media::findOrFail($id);
        Storage::disk($m->disk)->delete(array_merge([$m->path], array_values($m->variants ?? [])));
        $m->delete();
    }

    public function render()
    {
        return view('livewire.admin.media-library', [
            'items' => Media::query()->latest('id')->paginate(24),
            'title' => 'Media library',
        ]);
    }
}
