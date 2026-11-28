<?php

use App\Support\EditorialColumns;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('category')->index();
            $t->string('subcategory')->nullable();
            $t->text('summary')->nullable();
            $t->string('address')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('area_id')->nullable()->constrained()->nullOnDelete();
            $t->string('phone')->nullable();
            $t->string('website')->nullable();
            $t->json('social_links')->nullable();
            $t->string('booking_url')->nullable();
            $t->json('opening_hours')->nullable();
            $t->unsignedTinyInteger('price_level')->nullable();
            $t->json('languages')->nullable();
            $t->string('accreditation')->nullable();
            $t->boolean('verified')->default(false);
            $t->string('check_method')->nullable();
            $t->boolean('is_new_opening')->default(false);
            $t->date('opened_on')->nullable();
            $t->string('listing_tier')->default('free');
            $t->foreignId('claimed_by')->nullable()->constrained('users')->nullOnDelete();
            EditorialColumns::add($t);
            $t->timestamps();
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->timestamp('start_at')->index();
            $t->timestamp('end_at')->nullable();
            $t->string('recurrence')->nullable();       // RRULE-lite, e.g. "weekly:sat,sun"
            $t->date('recurrence_until')->nullable();
            $t->foreignId('venue_id')->nullable()->constrained()->nullOnDelete();
            $t->string('venue_text')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('area_id')->nullable()->constrained()->nullOnDelete();
            $t->string('category')->index();
            $t->unsignedInteger('price_min_php')->nullable();
            $t->unsignedInteger('price_max_php')->nullable();
            $t->boolean('is_free')->default(false);
            $t->string('ticket_url')->nullable();
            $t->foreignId('organizer_id')->nullable()->constrained('organizations')->nullOnDelete();
            $t->string('why_go', 140)->nullable();
            $t->string('audience')->default('general');
            $t->string('source')->default('editor');
            $t->string('source_url')->nullable();
            $t->string('verification_status')->default('unverified');
            $t->boolean('business_brief')->default(false);
            EditorialColumns::add($t);
            $t->timestamps();
        });

        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('dek')->nullable();
            $t->longText('body')->nullable();
            $t->string('kind')->default('guide');
            $t->string('cadence')->default('evergreen');
            $t->unsignedSmallInteger('reading_time')->default(1);
            $t->decimal('distance_km', 8, 1)->nullable();
            $t->string('travel_time')->nullable();
            $t->unsignedInteger('cost_per_person_php')->nullable();
            $t->string('verdict')->nullable();
            $t->string('legal_disclaimer')->default('none');
            $t->foreignId('venue_id')->nullable()->constrained()->nullOnDelete(); // reviewed venue
            $t->boolean('is_new_opening')->default(false);
            $t->boolean('is_pinned')->default(false);
            $t->json('audiences')->nullable();
            $t->boolean('business_brief')->default(false);
            EditorialColumns::add($t);
            $t->timestamps();
        });

        Schema::create('interviews', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->foreignId('person_id')->constrained('people');
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->string('sector')->nullable();
            $t->string('series')->default('builders-of-cebu');
            $t->text('pull_quote')->nullable();
            $t->foreignId('portrait_id')->nullable()->constrained('media')->nullOnDelete();
            $t->boolean('photo_release_signed')->default(false);
            $t->longText('body')->nullable();
            $t->string('video_clip_url')->nullable();
            $t->date('interview_date')->nullable();
            $t->string('location')->nullable();
            $t->boolean('approved_by_subject')->default(false);
            $t->boolean('is_featured')->default(false);
            $t->boolean('business_brief')->default(false);
            EditorialColumns::add($t);
            $t->timestamps();
        });

        Schema::create('developments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('summary')->nullable();
            $t->foreignId('developer_id')->nullable()->constrained('organizations')->nullOnDelete();
            $t->foreignId('area_id')->nullable()->constrained()->nullOnDelete();
            $t->string('address')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->string('type')->default('condo');
            $t->string('dev_status')->default('pre-selling');
            $t->unsignedSmallInteger('turnover_year')->nullable();
            $t->unsignedInteger('units_or_towers')->nullable();
            $t->unsignedBigInteger('price_min_php')->nullable();
            $t->unsignedBigInteger('price_max_php')->nullable();
            $t->date('price_as_of')->nullable();
            $t->string('price_source_url')->nullable();
            $t->string('official_url')->nullable();
            $t->text('foreign_ownership_note')->nullable();
            EditorialColumns::add($t);
            $t->timestamps();
        });

        Schema::create('ranking_lists', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('edition')->nullable();
            $t->text('intro')->nullable();
            $t->text('criteria')->nullable();
            $t->string('method')->default('tested');
            $t->json('panel')->nullable();
            EditorialColumns::add($t);
            $t->timestamps();
        });

        Schema::create('ranking_list_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ranking_list_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('rank');
            $t->nullableMorphs('item');
            $t->string('label')->nullable();   // free-text name when no linked item
            $t->text('blurb')->nullable();
            $t->foreignId('photo_id')->nullable()->constrained('media')->nullOnDelete();
            $t->date('tested_on')->nullable();
            $t->timestamps();
        });

        Schema::create('pick_sets', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->string('type')->index();
            $t->date('week_start')->index();
            $t->text('editor_note')->nullable();
            $t->string('status')->default('draft')->index();
            $t->timestamp('publish_at')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('human_verified')->default(false);
            $t->timestamp('last_checked_at')->nullable();
            $t->timestamps();
        });

        Schema::create('pick_set_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pick_set_id')->constrained()->cascadeOnDelete();
            $t->morphs('item');
            $t->unsignedSmallInteger('position')->default(0);
            $t->string('why_go', 140)->nullable();
            $t->timestamps();
        });

        Schema::create('checklists', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('track')->unique();
            $t->text('intro')->nullable();
            $t->timestamps();
        });

        Schema::create('checklist_steps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('checklist_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('step_no');
            $t->string('label');
            $t->foreignId('article_id')->nullable()->constrained()->nullOnDelete();
            $t->text('summary')->nullable();
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->longText('body')->nullable();
            $t->string('legal_disclaimer')->default('none');
            $t->boolean('in_footer')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            EditorialColumns::add($t);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['pages', 'checklist_steps', 'checklists', 'pick_set_items', 'pick_sets', 'ranking_list_entries',
            'ranking_lists', 'developments', 'interviews', 'articles', 'events', 'venues'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
