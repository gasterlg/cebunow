<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;

/** Columns shared by every editorial content type (spec §16.4). */
class EditorialColumns
{
    public static function add(Blueprint $t, bool $checked = true): void
    {
        $t->string('status')->default('draft')->index();
        $t->foreignId('author_id')->nullable()->constrained('people')->nullOnDelete();
        $t->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
        $t->timestamp('published_at')->nullable()->index();
        $t->timestamp('last_checked_at')->nullable();
        $t->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
        $t->foreignId('hero_image_id')->nullable()->constrained('media')->nullOnDelete();
        $t->string('seo_title')->nullable();
        $t->string('seo_description', 320)->nullable();
        $t->string('canonical_url')->nullable();
        $t->boolean('is_sponsored')->default(false);
        $t->foreignId('sponsor_id')->nullable()->constrained('organizations')->nullOnDelete();
        $t->text('disclosure_text')->nullable();
        $t->boolean('has_affiliate_links')->default(false);
        $t->json('sources')->nullable();
        $t->boolean('ai_assisted')->default(false);
        $t->boolean('human_verified')->default(false);
        $t->string('section')->nullable()->index();
    }
}
