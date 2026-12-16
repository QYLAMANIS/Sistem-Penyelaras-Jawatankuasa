<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Check if column exists
        if (!Schema::hasColumn('jawatankuasas', 'nama_jawatankuasa')) {
            Schema::table('jawatankuasas', function (Blueprint $table) {
                $table->string('nama_jawatankuasa')->nullable()->after('id');
            });
        }
        
        // Copy from existing column if needed
        if (Schema::hasColumn('jawatankuasas', 'nama')) {
            DB::table('jawatankuasas')->update(['nama_jawatankuasa' => DB::raw('nama')]);
        }
    }

    public function down()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            $table->dropColumn('nama_jawatankuasa');
        });
    }
};