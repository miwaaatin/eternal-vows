<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wedding_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('pax')->default(1);
            $table->string('rsvp_status')->default('pending');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('guests'); }
};
