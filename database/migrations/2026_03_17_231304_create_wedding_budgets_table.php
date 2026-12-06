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
            Schema::create('wedding_budgets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->date('date'); // Your original date
                $table->string('item');
                $table->decimal('budget_estimate', 10, 2);
                $table->decimal('actual_cost', 10, 2);
                $table->decimal('amount_paid', 10, 2);
                
                // --- ADD THESE THREE LINES ---
                $table->date('due_date')->nullable(); 
                $table->text('remark')->nullable();
                $table->json('attachments')->nullable(); 
                // -----------------------------

                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wedding_budgets');
    }
};
