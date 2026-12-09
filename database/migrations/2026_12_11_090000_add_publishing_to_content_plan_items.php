<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_plan_items', function (Blueprint $table) {
            $table->foreignUuid('scheduled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('publish_attempts')->default(0);
            $table->timestamp('next_attempt_at')->nullable();
            $table->timestamp('publishing_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('publish_error')->nullable();

            $table->index(['status', 'publish_at']);
        });
    }

    public function down(): void
    {
        Schema::table('content_plan_items', function (Blueprint $table) {
            $table->dropIndex(['status', 'publish_at']);
            $table->dropConstrainedForeignId('scheduled_by');
            $table->dropColumn(['publish_attempts', 'next_attempt_at', 'publishing_at', 'published_at', 'publish_error']);
        });
    }
};
