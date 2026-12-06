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
    Schema::table('guests', function (Blueprint $table) {
        $table->enum('group', ['Bride\'s Side', 'Groom\'s Side']);
        $table->enum('invitation_status', ['Yes', 'No'])->default('No');
        // Keep the existing varchar column. PostgreSQL can't attach Laravel's
        // enum CHECK constraint while changing a column's type in one ALTER.
        $table->string('rsvp_status')->default('Pending')->change();
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['group', 'invitation_status']);
        });
    }
};
