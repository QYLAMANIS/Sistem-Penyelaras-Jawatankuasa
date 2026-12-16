<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            $table->string('role')->nullable()->after('staff_id');
        });
    }

    public function down()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};