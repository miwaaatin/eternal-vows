<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('wedding_budgets', function (Blueprint $table) {
        // Add these if they don't exist
        if (!Schema::hasColumn('wedding_budgets', 'due_date')) {
            $table->date('due_date')->nullable()->after('amount_paid');
        }
        if (!Schema::hasColumn('wedding_budgets', 'remark')) {
            $table->text('remark')->nullable()->after('due_date');
        }
        if (!Schema::hasColumn('wedding_budgets', 'attachments')) {
            $table->json('attachments')->nullable()->after('remark');
        }
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wedding_budgets', function (Blueprint $table) {
            // Drop the columns if we rollback
            $table->dropColumn(['due_date', 'remark', 'attachments']);
        });
    }
};
