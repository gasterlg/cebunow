<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum Status: string
{
    use HasOptions;

    case Draft = 'draft';
    case InReview = 'in_review';
    case ChangesRequested = 'changes_requested';
    case Approved = 'approved';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Archived = 'archived';

    /** States that make content publicly visible or about to be. */
    public function isLive(): bool
    {
        return in_array($this, [self::Scheduled, self::Published], true);
    }

    /** @return list<self> */
    public function next(): array
    {
        return match ($this) {
            self::Draft => [self::InReview],
            self::InReview => [self::ChangesRequested, self::Approved],
            self::ChangesRequested => [self::InReview],
            self::Approved => [self::Scheduled, self::Published, self::ChangesRequested],
            self::Scheduled => [self::Published, self::Approved],
            self::Published => [self::Archived, self::Approved],
            self::Archived => [self::Draft],
        };
    }

    /** Transitions anyone with edit rights may make (submit for review). */
    public function isEditorOnlyTarget(): bool
    {
        return ! in_array($this, [self::Draft, self::InReview], true);
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'zinc',
            self::InReview => 'amber',
            self::ChangesRequested => 'red',
            self::Approved => 'sky',
            self::Scheduled => 'violet',
            self::Published => 'green',
            self::Archived => 'zinc',
        };
    }

    /** Button wording for moving a record from $from to this status. */
    public function actionLabel(self $from): string
    {
        return match (true) {
            $this === self::InReview && $from === self::ChangesRequested => 'Resubmit for review',
            $this === self::InReview => 'Submit for review',
            $this === self::ChangesRequested => 'Request changes',
            $this === self::Approved && $from === self::InReview => 'Approve',
            $this === self::Approved => 'Unpublish',
            $this === self::Scheduled => 'Schedule',
            $this === self::Published => 'Publish now',
            $this === self::Archived => 'Archive',
            $this === self::Draft => 'Restore as draft',
        };
    }
}
