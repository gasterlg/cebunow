<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\User;

class Registry
{
    /** @return list<class-string<resource>> */
    public static function all(): array
    {
        return [
            PickSetResource::class,
            EventResource::class,
            ArticleResource::class,
            InterviewResource::class,
            RankingListResource::class,
            VenueResource::class,
            AreaResource::class,
            DevelopmentResource::class,
            PersonResource::class,
            OrganizationResource::class,
            NewsletterIssueResource::class,
            PageResource::class,
            CorrectionResource::class,
            UserResource::class,
        ];
    }

    /** @return class-string<resource>|null */
    public static function find(string $slug): ?string
    {
        foreach (self::all() as $r) {
            if ($r::$slug === $slug) {
                return $r;
            }
        }

        return null;
    }

    /** @return list<class-string<resource>> */
    public static function for(User $u): array
    {
        return array_values(array_filter(self::all(), fn ($r) => $r::allows($u)));
    }
}
