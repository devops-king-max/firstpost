<?php

declare(strict_types=1);

use App\Enums\AiImage\Status;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('prompt');
            $table->string('size', 16);
            $table->string('status', 16)->default(Status::DEFAULT->value);
            $table->mediumText('base_svg')->nullable();
            $table->mediumText('svg')->nullable();
            $table->string('disk', 32)->nullable();
            $table->string('path')->nullable();
            $table->timestamps();

            $table->index(['workspace_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_images');
    }
};
