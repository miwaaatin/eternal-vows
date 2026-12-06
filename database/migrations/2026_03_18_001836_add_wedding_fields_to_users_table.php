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
    Schema::table('users', function (Blueprint $table) {
        if (! Schema::hasColumn('users', 'bride_name')) {
            $table->string('bride_name')->nullable();
        }
        if (! Schema::hasColumn('users', 'groom_name')) {
            $table->string('groom_name')->nullable();
        }
        if (! Schema::hasColumn('users', 'saving_goal')) {
            $table->decimal('saving_goal', 10, 2)->nullable();
        }
        if (! Schema::hasColumn('users', 'wedding_date')) {
            $table->date('wedding_date')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        if (Schema::hasColumn('users', 'bride_name')) {
            $table->dropColumn('bride_name');
        }
        if (Schema::hasColumn('users', 'groom_name')) {
            $table->dropColumn('groom_name');
        }
        if (Schema::hasColumn('users', 'saving_goal')) {
            $table->dropColumn('saving_goal');
        }
        if (Schema::hasColumn('users', 'wedding_date')) {
            $table->dropColumn('wedding_date');
        }
    });
}

};
