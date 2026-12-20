<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Images now belong to the workspace: one uploaded from the library may match no post, so it has no plan either.
     */
    public function up(): void
    {
        Schema::table('content_plan_images', function (Blueprint $table) {
            $table->foreignUuid('workspace_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        DB::statement('UPDATE content_plan_images SET workspace_id = (SELECT content_plans.workspace_id FROM content_plans WHERE content_plans.id = content_plan_images.content_plan_id)');

        Schema::table('content_plan_images', function (Blueprint $table) {
            $table->uuid('workspace_id')->nullable(false)->change();
            $table->uuid('content_plan_id')->nullable()->change();
            $table->index('workspace_id');
        });
    }

    public function down(): void
    {
        // an image that belongs to no plan cannot exist without the column: its row goes (its file stays in storage)
        DB::table('content_plan_images')->whereNull('content_plan_id')->delete();

        Schema::table('content_plan_images', function (Blueprint $table) {
            // MySQL refuses to drop the only index backing a foreign key, so the key goes first
            $table->dropForeign(['workspace_id']);
        });

        Schema::table('content_plan_images', function (Blueprint $table) {
            $table->dropIndex(['workspace_id']);
        });

        Schema::table('content_plan_images', function (Blueprint $table) {
            $table->dropColumn('workspace_id');
            $table->uuid('content_plan_id')->nullable(false)->change();
        });
    }
};
