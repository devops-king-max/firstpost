<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_plan_items', function (Blueprint $table): void {
            $table->foreignUuid('source_publication_id')->nullable()->after('post_id')->constrained('analytics_publications')->nullOnDelete();
            // PostgreSQL makes no index for a foreign key, and the insights page looks items up by this column
            $table->index('source_publication_id');
        });
    }

    public function down(): void
    {
        Schema::table('content_plan_items', function (Blueprint $table): void {
            // MySQL refuses to drop the index a foreign key still stands on, so the key goes first
            $table->dropForeign(['source_publication_id']);
            $table->dropIndex(['source_publication_id']);
            $table->dropColumn('source_publication_id');
        });
    }
};
