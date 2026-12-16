<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;  // <-- Tambah line ini

return new class extends Migration
{
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->string('nama')->nullable()->after('id');
        });
        
        // Copy data dari nama_staff ke nama
        DB::table('staff')->update([
            'nama' => DB::raw('nama_staff')
        ]);
    }

    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn('nama');
        });
    }
};