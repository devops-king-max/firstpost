<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_plan_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('content_plan_id')->constrained('content_plans')->cascadeOnDelete();
            $table->unsignedInteger('round');
            $table->string('approver_email');
            $table->foreignUuid('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at');
            $table->timestamp('expires_at');
            $table->timestamp('submitted_at')->nullable();
            $table->json('items');
            $table->json('results')->nullable();
            $table->timestamps();

            $table->unique(['content_plan_id', 'round']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_plan_reviews');
    }
};
