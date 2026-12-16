<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('jawatankuasa_staff', 'peranan_dalam_jk')) {
            Schema::table('jawatankuasa_staff', function (Blueprint $table) {
                $table->string('peranan_dalam_jk')->nullable()->default('Ahli');
            });
        }
    }

    public function down()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            $table->dropColumn('peranan_dalam_jk');
        });
    }
};