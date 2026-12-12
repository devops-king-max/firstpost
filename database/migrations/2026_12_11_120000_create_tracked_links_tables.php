<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracked_links', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('social_account_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('post_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 16)->unique();
            $table->text('destination_url');
            $table->timestamps();

            $table->index(['post_id']);
            $table->index(['workspace_id', 'social_account_id']);
        });

        Schema::create('tracked_link_clicks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tracked_link_id')->constrained()->cascadeOnDelete();
            // facebook, messenger, instagram, zalo, google, other_site, direct
            $table->string('source', 32);
            $table->string('referrer_host', 191)->nullable();
            $table->timestamp('clicked_at');

            $table->index(['tracked_link_id', 'clicked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracked_link_clicks');
        Schema::dropIfExists('tracked_links');
    }
};
