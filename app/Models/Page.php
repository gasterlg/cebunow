<?php

namespace App\Models;

use App\Enums\LegalDisclaimer;
use App\Models\Concerns\IsEditorial;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use IsEditorial;

    protected $guarded = [];

    public function url(): string
    {
        return url('/'.$this->slug);
    }

    protected function casts(): array
    {
        return ['legal_disclaimer' => LegalDisclaimer::class, 'in_footer' => 'boolean'];
    }
}
