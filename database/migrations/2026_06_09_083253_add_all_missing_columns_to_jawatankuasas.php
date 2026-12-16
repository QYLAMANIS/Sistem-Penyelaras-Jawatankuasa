<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            // Add status column
            if (!Schema::hasColumn('jawatankuasas', 'status')) {
                $table->string('status')->default('aktif')->after('kategori');
            }
            
            // Add pemberat column
            if (!Schema::hasColumn('jawatankuasas', 'pemberat')) {
                $table->integer('pemberat')->default(1)->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            $table->dropColumn(['status', 'pemberat']);
        });
    }
};