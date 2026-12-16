<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            // Check if columns exist before adding
            if (!Schema::hasColumn('jawatankuasa_staff', 'tarikh_mula')) {
                $table->date('tarikh_mula')->nullable();
            }
            if (!Schema::hasColumn('jawatankuasa_staff', 'tarikh_tamat')) {
                $table->date('tarikh_tamat')->nullable();
            }
            if (!Schema::hasColumn('jawatankuasa_staff', 'peranan_dalam_jk')) {
                $table->string('peranan_dalam_jk')->nullable();
            }
            if (!Schema::hasColumn('jawatankuasa_staff', 'pemberat')) {
                $table->decimal('pemberat', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('jawatankuasa_staff', 'catatan')) {
                $table->text('catatan')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('jawatankuasa_staff', function (Blueprint $table) {
            $table->dropColumn(['tarikh_mula', 'tarikh_tamat', 'peranan_dalam_jk', 'pemberat', 'catatan']);
        });
    }
};