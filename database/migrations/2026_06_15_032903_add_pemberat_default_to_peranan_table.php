<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('peranan', function (Blueprint $table) {
            $table->integer('pemberat_default')->default(1)->after('nama_peranan');
        });
    }

    public function down()
    {
        Schema::table('peranan', function (Blueprint $table) {
            $table->dropColumn('pemberat_default');
        });
    }
};