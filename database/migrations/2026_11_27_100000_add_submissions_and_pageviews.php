<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $t) {
            // Private: never rendered publicly. Used only to follow up on a submission.
            $t->string('submitter_name')->nullable();
            $t->string('submitter_email')->nullable();
            $t->string('organizer_text')->nullable();
            $t->text('rejection_note')->nullable();
        });

        // Cookie-less, IP-less, aggregated page views: one row per day per path.
        Schema::create('page_views', function (Blueprint $t) {
            $t->id();
            $t->date('day');
            $t->string('path', 255);
            $t->unsignedInteger('views')->default(0);
            $t->unique(['day', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
        Schema::table('events', fn (Blueprint $t) => $t->dropColumn(['submitter_name', 'submitter_email', 'organizer_text', 'rejection_note']));
    }
};
