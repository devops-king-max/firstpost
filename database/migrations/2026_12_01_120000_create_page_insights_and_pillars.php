<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_page_daily_insights', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('social_account_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->json('metrics');
            $table->timestamp('collected_at')->nullable();
            $table->timestamps();

            $table->unique(['social_account_id', 'date']);
            $table->index(['workspace_id', 'date']);
        });

        Schema::table('workspace_labels', function (Blueprint $table): void {
            $table->string('pillar_code', 16)->nullable()->after('color');
            $table->decimal('pillar_target', 5, 2)->nullable()->after('pillar_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_page_daily_insights');

        Schema::table('workspace_labels', function (Blueprint $table): void {
            $table->dropColumn(['pillar_code', 'pillar_target']);
        });
    }
};
