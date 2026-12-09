<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_plan_captions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('content_plan_item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->text('caption');
            $table->text('hashtags')->nullable();
            $table->string('source', 16);
            $table->text('guidance')->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['content_plan_item_id', 'version']);
        });

        Schema::table('content_plans', function (Blueprint $table) {
            $table->string('writing_status')->nullable();
            $table->text('writing_error')->nullable();
            $table->timestamp('writing_requested_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('content_plans', function (Blueprint $table) {
            $table->dropColumn(['writing_status', 'writing_error', 'writing_requested_at']);
        });

        Schema::dropIfExists('content_plan_captions');
    }
};
