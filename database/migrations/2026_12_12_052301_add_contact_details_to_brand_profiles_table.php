<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The contact details the AI signs each caption with (website, email, address), next to the hotline.
     */
    public function up(): void
    {
        Schema::table('brand_profiles', function (Blueprint $table): void {
            $table->string('website', 1000)->nullable()->after('hotline');
            $table->string('contact_email')->nullable()->after('website');
            $table->string('address', 500)->nullable()->after('contact_email');
            $table->string('signature_style', 10)->default('vi')->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('brand_profiles', function (Blueprint $table): void {
            $table->dropColumn(['website', 'contact_email', 'address', 'signature_style']);
        });
    }
};
