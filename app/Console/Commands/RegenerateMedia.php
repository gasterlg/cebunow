<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Support\ImageVariants;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('media:regenerate {--missing : Only images without variants}')]
#[Description('Rebuild responsive WebP variants for the media library')]
class RegenerateMedia extends Command
{
    public function handle(): int
    {
        $q = Media::query()->when($this->option('missing'), fn ($q) => $q->whereNull('variants'));
        $n = 0;
        $q->each(function (Media $m) use (&$n) {
            ImageVariants::generate($m);
            $n++;
        });
        $this->info("Processed {$n} image(s).");

        return self::SUCCESS;
    }
}
