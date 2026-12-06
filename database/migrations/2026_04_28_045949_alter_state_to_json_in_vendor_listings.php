<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The preceding add_state migration was empty in some deployed copies.
        // Ensure the source column exists before reading and converting values.
        if (! Schema::hasColumn('vendor_listings', 'state')) {
            Schema::table('vendor_listings', function (Blueprint $table) {
                $table->string('state')->nullable();
            });
        }

        // Update existing state values to be JSON arrays
        DB::table('vendor_listings')->whereNotNull('state')->get()->each(function ($listing) {
            $state = $listing->state;
            if ($state && !str_starts_with($state, '[')) {
                DB::table('vendor_listings')->where('id', $listing->id)->update([
                    'state' => json_encode([$state])
                ]);
            }
        });

        if (DB::getDriverName() === 'pgsql') {
            // PostgreSQL requires an explicit cast when changing text to json.
            DB::statement('ALTER TABLE vendor_listings ALTER COLUMN state TYPE json USING state::json');
        } else {
            Schema::table('vendor_listings', function (Blueprint $table) {
                $table->json('state')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_listings', function (Blueprint $table) {
            $table->string('state')->nullable()->change();
        });
        
        // Try to revert json back to string if possible, though not strictly necessary
        DB::table('vendor_listings')->whereNotNull('state')->get()->each(function ($listing) {
            $state = json_decode($listing->state);
            if (is_array($state) && count($state) > 0) {
                DB::table('vendor_listings')->where('id', $listing->id)->update([
                    'state' => $state[0]
                ]);
            }
        });
    }
};
