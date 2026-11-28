<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Correction;

class CorrectionResource extends Resource
{
    public static string $model = Correction::class;

    public static string $icon = 'shield';

    public static string $slug = 'corrections';

    public static string $singular = 'Correction';

    public static string $plural = 'Corrections log';

    public static string $titleColumn = 'subject_label';

    public static function defaultSort(): array
    {
        return ['corrected_at', 'desc'];
    }

    public static function searchable(): array
    {
        return ['subject_label', 'body'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'subject_label', 'label' => 'What was corrected', 'type' => 'title'],
            ['key' => 'corrected_at', 'label' => 'Date', 'type' => 'date'],
            ['key' => 'is_public', 'label' => 'Public'],
        ];
    }

    public static function form(): array
    {
        return [
            'Correction (feeds the public /corrections/ page)' => [
                Field::text('subject_label')->label('Article / page corrected')->required()->full(),
                Field::textarea('body')->label('What was wrong and what it says now')->required()->height(5)->full(),
                Field::datetime('corrected_at')->label('Corrected on (Manila time)')->required()->half(),
                Field::toggle('is_public')->label('Show on the public corrections page')->half(),
            ],
        ];
    }
}
