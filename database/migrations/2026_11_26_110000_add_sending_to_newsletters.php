<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('newsletter_issues', function (Blueprint $t) {
            $t->timestamp('sent_at')->nullable()->after('send_at');
            $t->unsignedInteger('recipients_count')->default(0)->after('sent_at');
        });

        // One row per (issue, subscriber): makes sending idempotent and auditable.
        Schema::create('newsletter_deliveries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('newsletter_issue_id')->constrained()->cascadeOnDelete();
            $t->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $t->timestamp('sent_at')->nullable();
            $t->string('error')->nullable();
            $t->timestamps();
            $t->unique(['newsletter_issue_id', 'subscriber_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_deliveries');
        Schema::table('newsletter_issues', fn (Blueprint $t) => $t->dropColumn(['sent_at', 'recipients_count']));
    }
};
