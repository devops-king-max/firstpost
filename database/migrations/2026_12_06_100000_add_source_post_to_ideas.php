<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ideas', function (Blueprint $table): void {
            // The post waiting for approval that this board card mirrors. Deleting the post removes the card.
            $table->foreignUuid('source_post_id')->nullable()->unique()->constrained('posts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ideas', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('source_post_id');
        });
    }
};
