<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            // Add missing columns one by one (check if they exist first)
            if (!Schema::hasColumn('jawatankuasa_staff', 'tarikh_mula')) {
                $table->date('tarikh_mula')->nullable();
            }
            
            if (!Schema::hasColumn('jawatankuasa_staff', 'tarikh_tamat')) {
                $table->date('tarikh_tamat')->nullable();
            }
            
            if (!Schema::hasColumn('jawatankuasa_staff', 'status')) {
                $table->string('status')->default('aktif');
            }
            
            if (!Schema::hasColumn('jawatankuasa_staff', 'catatan')) {
                $table->text('catatan')->nullable();
            }
            
            if (!Schema::hasColumn('jawatankuasa_staff', 'peranan_dalam_jk')) {
                $table->string('peranan_dalam_jk')->nullable();
            }
            
            if (!Schema::hasColumn('jawatankuasa_staff', 'pemberat')) {
                $table->integer('pemberat')->default(1);
            }
        });
    }

    public function down()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            $columns = ['tarikh_mula', 'tarikh_tamat', 'status', 'catatan', 'peranan_dalam_jk', 'pemberat'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('jawatankuasa_staff', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};