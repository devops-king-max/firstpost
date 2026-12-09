<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_plan_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('content_plan_id')->constrained()->cascadeOnDelete();
            // null: uploaded with a folder but matched no post yet
            $table->foreignUuid('content_plan_item_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->string('disk', 32);
            $table->string('path');
            $table->string('original_name');
            $table->string('relative_path', 1000)->nullable();
            $table->string('mime_type', 64);
            $table->unsignedBigInteger('size');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->timestamps();

            $table->index(['content_plan_item_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_plan_images');
    }
};
