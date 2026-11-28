<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\LegalDisclaimer;
use App\Models\Page;

class PageResource extends Resource
{
    public static string $model = Page::class;

    public static string $icon = 'flag';

    public static string $slug = 'pages';

    public static string $singular = 'Page';

    public static string $plural = 'Trust & legal pages';

    public static function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'title'],
            ['key' => 'slug', 'label' => 'URL slug'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'in_footer', 'label' => 'Footer'],
            ['key' => 'updated_at', 'label' => 'Updated'],
        ];
    }

    public static function form(): array
    {
        $sections = Sections::editorial(checked: false, section: false);
        unset($sections['Taxonomy'], $sections['Sponsorship & disclosure']);

        return array_merge([
            'Page' => [
                Field::text('title')->required()->full(),
                Field::slug(),
                Field::select('legal_disclaimer', LegalDisclaimer::class)->half(),
                Field::toggle('in_footer')->label('Link in footer')->half(),
                Field::number('sort_order')->half(),
                Field::markdown('body')->label('Body (Markdown)')->height(22),
            ],
        ], $sections);
    }
}
