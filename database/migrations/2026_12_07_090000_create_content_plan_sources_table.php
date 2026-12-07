<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_plan_sources', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            // Named to sort after `idea_cascade_workspace_id_foreign`, so on MySQL a workspace
            // delete cascades `ideas` before this table SET NULLs `ideas.content_plan_source_id`.
            $table->foreignUuid('workspace_id')->constrained(indexName: 'plan_source_cascade_workspace_id_foreign')->cascadeOnDelete();
            $table->foreignUuid('social_account_id')->constrained()->cascadeOnDelete();
            $table->string('sheet_id');
            $table->string('gid');
            $table->string('name');
            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['workspace_id', 'sheet_id', 'gid']);
        });

        Schema::table('ideas', function (Blueprint $table): void {
            $table->foreignUuid('content_plan_source_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source_row_key')->nullable();
            $table->timestamp('planned_publish_at')->nullable();
            $table->json('source_brief')->nullable();
            $table->string('generation_status')->nullable()->index();

            $table->unique(['content_plan_source_id', 'source_row_key']);
        });
    }

    public function down(): void
    {
        Schema::table('ideas', function (Blueprint $table): void {
            // The foreign key goes first: MySQL refuses to drop the unique that backs it (1553).
            $table->dropForeign(['content_plan_source_id']);
            $table->dropUnique(['content_plan_source_id', 'source_row_key']);
            $table->dropIndex(['generation_status']);
            $table->dropColumn(['content_plan_source_id', 'source_row_key', 'planned_publish_at', 'source_brief', 'generation_status']);
        });

        Schema::dropIfExists('content_plan_sources');
    }
};
