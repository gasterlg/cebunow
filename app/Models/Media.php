<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $guarded = [];

    protected $attributes = ['disk' => 'public'];

    protected function casts(): array
    {
        return ['is_first_hand' => 'boolean', 'variants' => 'array'];
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /** URL of the variant closest to (≥) $width, falling back to the original. */
    public function urlFor(int $width): string
    {
        foreach ($this->variants ?? [] as $w => $path) {
            if ($w >= $width) {
                return Storage::disk($this->disk)->url($path);
            }
        }

        return $this->variants ? Storage::disk($this->disk)->url(end($this->variants)) : $this->url();
    }

    public function srcset(): ?string
    {
        if (! $this->variants) {
            return null;
        }

        return collect($this->variants)->map(fn ($path, $w) => Storage::disk($this->disk)->url($path).' '.$w.'w')->implode(', ');
    }
}
