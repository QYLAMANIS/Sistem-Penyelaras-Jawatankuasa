<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            if (!Schema::hasColumn('jawatankuasas', 'pemberat')) {
                $table->integer('pemberat')->default(1)->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            $table->dropColumn('pemberat');
        });
    }
};