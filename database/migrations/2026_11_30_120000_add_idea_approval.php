<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workspaces', function (Blueprint $table): void {
            $table->string('idea_approver_email')->nullable();
        });

        Schema::table('ideas', function (Blueprint $table): void {
            $table->string('approval_status')->nullable()->index();
            $table->json('approval_channel_ids')->nullable();
            $table->foreignUuid('approval_requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approval_requested_at')->nullable();
            $table->timestamp('approval_decided_at')->nullable();
            $table->uuid('approval_post_group_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ideas', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('approval_requested_by');
            $table->dropColumn(['approval_status', 'approval_channel_ids', 'approval_requested_at', 'approval_decided_at', 'approval_post_group_id']);
        });

        Schema::table('workspaces', function (Blueprint $table): void {
            $table->dropColumn('idea_approver_email');
        });
    }
};
