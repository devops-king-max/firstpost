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
            // How many times the approver's feedback sent a content plan idea back to be written again.
            $table->unsignedSmallInteger('regeneration_count')->default(0);
            $table->text('generation_error')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ideas', function (Blueprint $table): void {
            $table->dropColumn(['regeneration_count', 'generation_error']);
        });
    }
};
