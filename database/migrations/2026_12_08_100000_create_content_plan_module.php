<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_profiles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('social_account_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('services')->nullable();
            $table->text('audience')->nullable();
            $table->json('pillars')->nullable();
            $table->text('tone')->nullable();
            $table->text('taboos')->nullable();
            $table->string('hotline')->nullable();
            $table->text('hashtags')->nullable();
            $table->json('default_schedule')->nullable();
            $table->string('approver_email')->nullable();
            $table->string('sheet_url', 1000)->nullable();
            $table->string('timezone')->default('Asia/Ho_Chi_Minh');
            $table->timestamps();
        });

        Schema::create('content_plans', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('brand_profile_id')->constrained()->cascadeOnDelete();
            $table->date('month');
            $table->string('title')->nullable();
            $table->timestamps();

            $table->unique(['brand_profile_id', 'month']);
        });

        Schema::create('content_plan_weeks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('content_plan_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->string('label', 500);
            $table->timestamps();
        });

        Schema::create('content_plan_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('content_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('content_plan_week_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->string('code', 20);
            $table->timestamp('publish_at')->nullable();
            $table->string('pillar', 20)->nullable();
            $table->string('status', 30)->default('planned')->index();
            $table->text('angle')->nullable();
            $table->text('hook')->nullable();
            $table->text('image_text')->nullable();
            $table->text('caption_points')->nullable();
            $table->text('cta')->nullable();
            $table->text('why_now')->nullable();
            $table->text('notes')->nullable();
            $table->string('post_url', 1000)->nullable();
            $table->boolean('boss_approved')->default(false);
            $table->text('boss_feedback')->nullable();
            $table->text('caption')->nullable();
            $table->text('hashtags')->nullable();
            $table->json('media')->nullable();
            $table->uuid('post_group_id')->nullable()->index();
            $table->timestamps();

            $table->unique(['content_plan_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_plan_items');
        Schema::dropIfExists('content_plan_weeks');
        Schema::dropIfExists('content_plans');
        Schema::dropIfExists('brand_profiles');
    }
};
