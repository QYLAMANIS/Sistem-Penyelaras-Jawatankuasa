<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            // Check if column exists before adding
            if (!Schema::hasColumn('staff', 'staff_id')) {
                $table->string('staff_id')->unique()->after('id');
            }
            if (!Schema::hasColumn('staff', 'nama')) {
                $table->string('nama')->after('staff_id');
            }
            if (!Schema::hasColumn('staff', 'email')) {
                $table->string('email')->unique()->after('nama');
            }
            if (!Schema::hasColumn('staff', 'no_telefon')) {
                $table->string('no_telefon')->nullable()->after('email');
            }
            if (!Schema::hasColumn('staff', 'jawatan')) {
                $table->string('jawatan')->after('no_telefon');
            }
            if (!Schema::hasColumn('staff', 'jenis_staff')) {
                $table->enum('jenis_staff', ['akademik', 'sokongan'])->default('akademik')->after('jawatan');
            }
            if (!Schema::hasColumn('staff', 'gelaran')) {
                $table->string('gelaran')->nullable()->after('jenis_staff');
            }
            if (!Schema::hasColumn('staff', 'bidang_kepakaran')) {
                $table->string('bidang_kepakaran')->nullable()->after('department_id');
            }
            if (!Schema::hasColumn('staff', 'tarikh_mula_kerja')) {
                $table->date('tarikh_mula_kerja')->nullable()->after('status');
            }
            if (!Schema::hasColumn('staff', 'alamat')) {
                $table->text('alamat')->nullable()->after('tarikh_mula_kerja');
            }
        });
    }

    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn([
                'staff_id', 'nama', 'email', 'no_telefon', 'jawatan', 
                'jenis_staff', 'gelaran', 'bidang_kepakaran', 
                'tarikh_mula_kerja', 'alamat'
            ]);
        });
    }
};