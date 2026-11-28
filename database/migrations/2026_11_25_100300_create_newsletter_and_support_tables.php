<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('token', 64)->unique();
            $t->timestamps();
        });

        // One row per (subscriber, list) so each list has its own consent record (Data Privacy Act).
        Schema::create('subscriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $t->string('list');
            $t->string('source_page')->nullable();
            $t->timestamp('consented_at');
            $t->string('consent_text_version')->nullable();
            $t->timestamp('confirmed_at')->nullable();
            $t->timestamp('unsubscribed_at')->nullable();
            $t->timestamps();
            $t->unique(['subscriber_id', 'list']);
        });

        Schema::create('newsletter_issues', function (Blueprint $t) {
            $t->id();
            $t->string('list')->index();
            $t->unsignedInteger('issue_number');
            $t->string('slug');
            $t->string('subject');
            $t->string('preheader')->nullable();
            $t->json('sections')->nullable();
            $t->timestamp('send_at')->nullable();
            $t->foreignId('partner_id')->nullable()->constrained('organizations')->nullOnDelete();
            $t->string('status')->default('draft')->index();
            $t->timestamp('published_at')->nullable();
            $t->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('human_verified')->default(false);
            $t->timestamps();
            $t->unique(['list', 'slug']);
        });

        Schema::create('corrections', function (Blueprint $t) {
            $t->id();
            $t->nullableMorphs('subject');
            $t->string('subject_label')->nullable();
            $t->text('body');
            $t->timestamp('corrected_at');
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_public')->default(true);
            $t->timestamps();
        });

        Schema::create('revisions', function (Blueprint $t) {
            $t->id();
            $t->morphs('revisionable');
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->json('changes');
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_path');
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['redirects', 'revisions', 'corrections', 'newsletter_issues', 'subscriptions', 'subscribers'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
