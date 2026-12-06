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
        Schema::table('vendor_listings', function (Blueprint $table) {
            $table->dropColumn('price_range');
            $table->integer('price_from')->nullable()->after('company_name');
            $table->integer('price_to')->nullable()->after('price_from');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_listings', function (Blueprint $table) {
            $table->dropColumn('price_from');
            $table->dropColumn('price_to');
            $table->string('price_range')->nullable()->after('company_name');
        });
    }
};
