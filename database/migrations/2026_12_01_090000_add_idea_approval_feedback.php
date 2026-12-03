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
            $table->text('approval_feedback')->nullable();
            $table->boolean('approval_edited')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('ideas', function (Blueprint $table): void {
            $table->dropColumn(['approval_feedback', 'approval_edited']);
        });
    }
};
