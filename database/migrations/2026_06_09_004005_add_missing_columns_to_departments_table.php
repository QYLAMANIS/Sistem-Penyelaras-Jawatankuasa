<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToDepartmentsTable extends Migration
{
    public function up()
    {
        Schema::table('departments', function (Blueprint $table) {
            // Add status column if it doesn't exist
            if (!Schema::hasColumn('departments', 'status')) {
                $table->string('status')->default('aktif')->after('ketua_jabatan');
            }
            
            // Add deskripsi column if it doesn't exist
            if (!Schema::hasColumn('departments', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('status');
            }
            
            // Add bilangan_staff column if needed
            if (!Schema::hasColumn('departments', 'bilangan_staff')) {
                $table->integer('bilangan_staff')->nullable()->after('deskripsi');
            }
        });
    }

    public function down()
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn(['status', 'deskripsi', 'bilangan_staff']);
        });
    }
}