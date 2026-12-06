<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('weddings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->date('wedding_date')->nullable();
    $table->unsignedInteger('catering_buffer_percent')->default(20);
    $table->decimal('budget_goal', 10, 2)->default(0);
    $table->decimal('savings_goal', 10, 2)->default(0);
    $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('weddings'); }
};
