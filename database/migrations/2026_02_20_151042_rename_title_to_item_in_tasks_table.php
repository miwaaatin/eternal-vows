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
        Schema::table('tasks', function (Blueprint $table) {
            // only attempt rename if the old column actually exists
            if (Schema::hasColumn('tasks', 'title')) {
                // Renames 'title' to 'item' to match your design
                $table->renameColumn('title', 'item');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'item')) {
                $table->renameColumn('item', 'title');
            }
        });
    }
};