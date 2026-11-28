<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\ArticleKind;
use App\Enums\Cadence;
use App\Enums\LegalDisclaimer;
use App\Enums\Role;
use App\Enums\TripVerdict;
use App\Models\Article;
use App\Models\Venue;

class ArticleResource extends Resource
{
    public static string $model = Article::class;

    public static string $icon = 'doc';

    public static string $slug = 'articles';

    public static string $singular = 'Article';

    public static string $plural = 'Articles';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer];
    }

    public static function with(): array
    {
        return ['author'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'section', 'label' => 'Section'],
            ['key' => 'cadence', 'label' => 'Cadence'],
            ['key' => 'author.name', 'label' => 'Author'],
            ['key' => 'updated_at', 'label' => 'Updated'],
        ];
    }

    public static function form(): array
    {
        return array_merge([
            'Content' => [
                Field::text('title')->required()->full(),
                Field::slug(),
                Field::select('kind', ArticleKind::class)->required()->half(),
                Field::select('cadence', Cadence::class)->required()->half(),
                Field::text('dek')->label('Dek / subtitle')->full(),
                Field::markdown('body')->label('Body (Markdown)')->height(22),
                Field::belongsTo('venue_id', Venue::class)->label('Reviewed venue')->help('For reviews: links the Review schema to the venue.')->half(),
                Field::select('legal_disclaimer', LegalDisclaimer::class)->half()
                    ->help('Renders a standard legal notice (visa, property, health).'),
                Field::toggle('is_new_opening')->label('Show in “New & noteworthy”')->half(),
                Field::toggle('is_pinned')->label('Pinned (Live here block)')->half(),
                Field::toggle('business_brief')->label('Include in Cebu Business Brief')->half(),
            ],
            'Day trips' => [
                Field::number('distance_km')->label('Distance (km)')->half(),
                Field::text('travel_time')->label('Travel time, e.g. “3 h each way”')->half(),
                Field::number('cost_per_person_php')->label('Cost per person (₱)')->half(),
                Field::select('verdict', TripVerdict::class)->label('“Doable in a day?” verdict')->half(),
            ],
        ], Sections::editorial());
    }
}
