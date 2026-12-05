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
            // When on (and an approver email is set), nothing is scheduled or published until the approver says yes.
            $table->boolean('require_boss_approval')->default(true);
        });

        Schema::table('posts', function (Blueprint $table): void {
            // Who outside the workspace approved the post by email link, and what they asked to change.
            $table->string('approved_by_email')->nullable();
            $table->text('approval_feedback')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('workspaces', function (Blueprint $table): void {
            $table->dropColumn('require_boss_approval');
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->dropColumn(['approved_by_email', 'approval_feedback']);
        });
    }
};
