<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Sections;
use App\Enums\InterviewSector;
use App\Enums\InterviewSeries;
use App\Enums\Role;
use App\Models\Interview;
use App\Models\Organization;
use App\Models\Person;

class InterviewResource extends Resource
{
    public static string $model = Interview::class;

    public static string $icon = 'mic';

    public static string $slug = 'interviews';

    public static string $singular = 'Interview';

    public static string $plural = 'Interviews (Builders of Cebu)';

    public static function roles(): array
    {
        return [Role::Editor, Role::Writer];
    }

    public static function with(): array
    {
        return ['person', 'organization'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title', 'type' => 'title'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'person.name', 'label' => 'Person'],
            ['key' => 'organization.name', 'label' => 'Company'],
            ['key' => 'series', 'label' => 'Series'],
            ['key' => 'photo_release_signed', 'label' => 'Release'],
            ['key' => 'interview_date', 'label' => 'Interviewed', 'type' => 'date'],
        ];
    }

    public static function form(): array
    {
        $sections = Sections::editorial(checked: false, section: false);

        return array_merge([
            'Interview' => [
                Field::text('title')->required()->full(),
                Field::slug(),
                Field::belongsTo('person_id', Person::class)->label('Person')->required()->half(),
                Field::belongsTo('organization_id', Organization::class)->label('Company')->half(),
                Field::select('series', InterviewSeries::class)->required()->half(),
                Field::select('sector', InterviewSector::class)->half(),
                Field::date('interview_date')->half(),
                Field::text('location')->half(),
                Field::textarea('pull_quote')->height(2)->help('Shown on the homepage card.')->full(),
                Field::markdown('body')->label('Body (Markdown; fixed 12 questions + 3 custom)')->height(24),
                Field::url('video_clip_url')->label('60-second video clip URL')->full(),
            ],
            'Consent' => [
                Field::media('portrait_id')->label('Portrait')->half(),
                Field::toggle('photo_release_signed')->label('Photo release signed (required to publish)')->half(),
                Field::toggle('approved_by_subject')->label('Subject approved the facts (optional)')->half(),
                Field::toggle('is_featured')->label('Feature on the homepage spotlight')->half(),
                Field::toggle('business_brief')->label('Include in Cebu Business Brief')->half(),
            ],
        ], $sections);
    }
}
