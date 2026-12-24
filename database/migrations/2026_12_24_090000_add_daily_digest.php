<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_preferences', function (Blueprint $table) {
            $table->boolean('daily_digest')->default(true);
        });

        // the recipient's local day of the last digest, one per user and workspace
        Schema::table('user_workspace', function (Blueprint $table) {
            $table->date('daily_digest_sent_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('user_workspace', function (Blueprint $table) {
            $table->dropColumn('daily_digest_sent_on');
        });

        Schema::table('notification_preferences', function (Blueprint $table) {
            $table->dropColumn('daily_digest');
        });
    }
};
