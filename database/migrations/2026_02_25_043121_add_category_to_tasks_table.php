<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('tasks', function (Blueprint $table) {
        // We add the column and set a default so existing tasks don't break
        $table->string('category')->default('12_months')->after('status');
    });
}

public function down()
{
    Schema::table('tasks', function (Blueprint $table) {
        $table->dropColumn('category');
    });
}
};
