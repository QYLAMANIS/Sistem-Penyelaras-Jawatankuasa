<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('staff', function (Blueprint $table) {
        $table->string('no_staf')->nullable()->change();
    });
}

public function down()
{
    Schema::table('staff', function (Blueprint $table) {
        $table->string('no_staf')->nullable(false)->change();
    });
}
};
