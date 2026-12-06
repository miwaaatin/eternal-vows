<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('budget_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('wedding_id')->nullable()->constrained()->nullOnDelete();
    $table->string('category')->default('General');
    $table->string('item');
    $table->decimal('estimated_cost', 10, 2)->default(0);
    $table->decimal('actual_cost', 10, 2)->default(0);
    $table->boolean('is_paid')->default(false);
    $table->timestamps();
});
    }
    public function down(): void { Schema::dropIfExists('budget_items'); }
};