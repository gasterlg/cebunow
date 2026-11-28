<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\NewsList;
use App\Models\NewsletterIssue;
use App\Models\Organization;

class NewsletterIssueResource extends Resource
{
    public static string $model = NewsletterIssue::class;

    public static string $icon = 'mail';

    public static string $slug = 'newsletter-issues';

    public static string $singular = 'Newsletter issue';

    public static string $plural = 'Newsletter issues';

    public static string $titleColumn = 'subject';

    public static function defaultSort(): array
    {
        return ['issue_number', 'desc'];
    }

    public static function searchable(): array
    {
        return ['subject', 'preheader'];
    }

    public static function columns(): array
    {
        return [
            ['key' => 'subject', 'label' => 'Subject', 'type' => 'title'],
            ['key' => 'list', 'label' => 'List'],
            ['key' => 'issue_number', 'label' => '#'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
            ['key' => 'send_at', 'label' => 'Send at'],
        ];
    }

    public static function form(): array
    {
        return [
            'Issue (web archive; sending happens through the email provider)' => [
                Field::select('list', NewsList::class)->required()->half(),
                Field::number('issue_number')->required()->half(),
                Field::text('subject')->required()->full(),
                Field::text('slug')->required()->half()->help('Used in the archive URL.'),
                Field::text('preheader')->half(),
                Field::datetime('send_at')->label('Send at (Manila time)')->half()->help('Thursday 07:00 for This Week; Monday for the Business Brief.'),
                Field::datetime('published_at')->label('Publish web version at (Manila time)')->half(),
                Field::belongsTo('partner_id', Organization::class)->label('Partner slot (foreign sponsors first, plan §13)')->half(),
                Field::toggle('human_verified')->label('A human has verified every item')->full(),
            ],
            'Sections' => [
                Field::list('sections', Field::text('heading')->label('Heading'),
                    Field::textarea('body')->label('Body (Markdown)')->height(5)->max(20000))
                    ->label('Picks · openings · interview · tip · business items · number of the week'),
            ],
        ];
    }
}
