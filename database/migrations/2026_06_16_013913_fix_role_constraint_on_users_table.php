<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Untuk SQLite, kita kena create table baru
        Schema::table('users', function (Blueprint $table) {
            // SQLite tak support modify column terus
            // Kita akan rename dulu
        });
        
        // Cara mudah: drop dan create semula column role
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            $table->enum('role', ['user', 'admin', 'super_admin'])->default('user');
        });
    }
};