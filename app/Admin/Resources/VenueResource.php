<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\CheckMethod;
use App\Enums\ListingTier;
use App\Enums\Role;
use App\Enums\VenueCategory;
use App\Models\Area;
use App\Models\Venue;

class VenueResource extends Resource
{
    public static string $model = Venue::class;

    public static string $icon = 'pin';

    public static string $slug = 'venues';

    public static string $singular = 'Venue';

    public static string $plural = 'Venues (directory)';

    public static string $titleColumn = 'name';

    public static function roles(): array
    {
        return [Role::Editor, Role::Va];
    }

    public static function with(): array
    {
        return [];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'category', 'label' => 'Category'],
            ['key' => 'verified', 'label' => 'Verified'],
            ['key' => 'last_checked_at', 'label' => 'Checked', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        $sections = Sections::editorial(checked: true, section: false);
        $sections['Verification'] = [
            Field::toggle('verified')->label('Verified (shows the badge)')->half(),
            Field::select('check_method', CheckMethod::class)->half(),
        ];

        return array_merge([
            'Venue' => [
                Field::text('name')->required()->full(),
                Field::slug(),
                Field::select('category', VenueCategory::class)->required()->half(),
                Field::text('subcategory')->half(),
                Field::textarea('summary')->height(4)->full(),
                Field::toggle('is_new_opening')->label('New opening')->half(),
                Field::date('opened_on')->half(),
                Field::select('price_level', ['1' => '₱', '2' => '₱₱', '3' => '₱₱₱', '4' => '₱₱₱₱'])->half(),
                Field::tags('languages')->half(),
                Field::text('accreditation')->help('e.g. DOT-accredited, where relevant.')->half(),
                Field::select('listing_tier', ListingTier::class)->half()->help('Enhanced listings only after the compliant local-sales entity exists (plan §13).'),
            ],
            'Contact & location' => [
                Field::text('address')->full(),
                Field::belongsTo('area_id', Area::class)->label('Area')->half(),
                Field::text('phone')->half(),
                Field::url('website')->half(),
                Field::url('booking_url')->half(),
                Field::number('lat')->label('Latitude')->half(),
                Field::number('lng')->label('Longitude')->half(),
                Field::list('social_links', Field::text('network')->label('Network'), Field::url('url')->label('URL'))->label('Social links'),
                Field::list('opening_hours', Field::text('days')->label('Days'), Field::text('hours')->label('Hours'))->label('Opening hours'),
            ],
        ], $sections);
    }
}
