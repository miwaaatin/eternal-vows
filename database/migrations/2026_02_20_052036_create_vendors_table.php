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
            Schema::create('vendors', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('category'); // e.g., Photographer, MUA
                $table->string('company_name');
                $table->decimal('quotation', 10, 2);
                $table->decimal('deposit', 10, 2);
                $table->string('included')->nullable(); // e.g., Photo + Video
                $table->string('contact'); // Phone number for WhatsApp
                $table->boolean('is_selected')->default(false);
                $table->enum('connection_status', ['manual', 'invited', 'connected'])->default('manual');
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
