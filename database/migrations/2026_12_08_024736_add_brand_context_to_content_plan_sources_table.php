<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What the brand behind a content plan is and does (industry, place, typical scenes), written by a
     * person, so the image of each post fits that page.
     */
    public function up(): void
    {
        Schema::table('content_plan_sources', function (Blueprint $table): void {
            $table->text('brand_context')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('content_plan_sources', function (Blueprint $table): void {
            $table->dropColumn('brand_context');
        });
    }
};
