<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('path');
            $t->string('disk')->default('public');
            $t->string('credit')->nullable();
            $t->string('alt')->nullable();
            $t->boolean('is_first_hand')->default(false);
            $t->unsignedInteger('width')->nullable();
            $t->unsignedInteger('height')->nullable();
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('people', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('role')->nullable();
            $t->text('bio')->nullable();
            $t->foreignId('photo_id')->nullable()->constrained('media')->nullOnDelete();
            $t->string('linkedin_url')->nullable();
            $t->json('links')->nullable();
            $t->boolean('is_staff')->default(false);
            $t->boolean('is_author')->default(false);
            $t->boolean('consent_on_file')->default(false);
            $t->timestamps();
        });

        Schema::create('organizations', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('kind')->default('company');
            $t->string('sector')->nullable();
            $t->string('website')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('areas', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('city')->nullable()->index();
            $t->foreignId('parent_id')->nullable()->constrained('areas')->nullOnDelete();
            $t->string('one_liner')->nullable();
            $t->json('best_for')->nullable();
            $t->text('intro')->nullable();
            $t->longText('body')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->text('rent_notes')->nullable();
            $t->text('transport_notes')->nullable();
            $t->boolean('featured_on_home')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->string('status')->default('draft')->index();
            $t->timestamp('published_at')->nullable();
            $t->timestamp('last_checked_at')->nullable();
            $t->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('human_verified')->default(false);
            $t->json('sources')->nullable();
            $t->foreignId('hero_image_id')->nullable()->constrained('media')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('tags', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('taggables', function (Blueprint $t) {
            $t->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $t->morphs('taggable');
            $t->unique(['tag_id', 'taggable_id', 'taggable_type']);
        });

        Schema::create('areaables', function (Blueprint $t) {
            $t->foreignId('area_id')->constrained()->cascadeOnDelete();
            $t->morphs('areaable');
            $t->unique(['area_id', 'areaable_id', 'areaable_type']);
        });
    }

    public function down(): void
    {
        foreach (['areaables', 'taggables', 'tags', 'areas', 'organizations', 'people', 'media'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
