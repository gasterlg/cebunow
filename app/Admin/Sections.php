<?php

namespace App\Admin;

use App\Enums\Section;
use App\Models\Area;
use App\Models\Organization;
use App\Models\Person;

/** Field groups shared by all editorial content types (spec §16.4). */
class Sections
{
    /** @return array<string, list<Field>> */
    public static function editorial(bool $checked = true, bool $section = true): array
    {
        $publishing = [
            Field::belongsTo('author_id', Person::class)->label('Author')->half(),
            Field::media('hero_image_id')->label('Hero image')->half()
                ->help('Pick from the media library. Needs credit + alt text to publish.'),
        ];
        if ($section) {
            $publishing[] = Field::select('section', Section::class)->half();
        }
        if ($checked) {
            $publishing[] = Field::datetime('last_checked_at')->label('Last checked (Manila time)')->half()
                ->help('Shown publicly as “checked on”. Required before publishing.');
        }
        $publishing[] = Field::toggle('human_verified')->label('A human has verified every fact, price and date')->full();
        $publishing[] = Field::toggle('ai_assisted')->label('AI assisted (internal only)')->full();
        $publishing[] = Field::datetime('published_at')->label('Publish at (Manila time)')->half()
            ->help('Required to schedule. Left blank, publishing uses the current time.');

        return [
            'Publishing' => $publishing,
            'Sources' => [Field::list('sources', Field::text('label')->label('Label'), Field::url('url')->label('URL'))->label('Sources')],
            'Taxonomy' => [
                Field::multi('areas', Area::class)->label('Areas')->full(),
                Field::tags('tag_names')->label('Tags')->full(),
            ],
            'Sponsorship & disclosure' => [
                Field::toggle('is_sponsored')->label('Sponsored (shows a “Partner” label)')->half(),
                Field::toggle('has_affiliate_links')->label('Contains affiliate links')->half(),
                Field::belongsTo('sponsor_id', Organization::class)->label('Sponsor')->half(),
                Field::textarea('disclosure_text')->label('Disclosure text')->height(2)->full(),
            ],
            'SEO' => [
                Field::text('seo_title')->label('SEO title')->half(),
                Field::url('canonical_url')->label('Canonical URL')->half(),
                Field::textarea('seo_description')->label('SEO description')->max(320)->height(2)->full(),
            ],
        ];
    }
}
