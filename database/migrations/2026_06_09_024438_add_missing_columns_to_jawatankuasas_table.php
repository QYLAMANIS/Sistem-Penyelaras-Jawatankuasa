<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('jawatankuasas', 'group')) {
                $table->string('group')->nullable()->after('nama_jawatankuasa');
            }
            if (!Schema::hasColumn('jawatankuasas', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('group');
            }
            if (!Schema::hasColumn('jawatankuasas', 'kod_jawatankuasa')) {
                $table->string('kod_jawatankuasa')->nullable()->after('id');
            }
            if (!Schema::hasColumn('jawatankuasas', 'kategori')) {
                $table->string('kategori')->nullable()->after('group');
            }
            if (!Schema::hasColumn('jawatankuasas', 'peranan')) {
                $table->text('peranan')->nullable()->after('status');
            }
            if (!Schema::hasColumn('jawatankuasas', 'objektif')) {
                $table->text('objektif')->nullable()->after('peranan');
            }
        });
    }

    public function down()
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            $table->dropColumn(['group', 'sort_order', 'kod_jawatankuasa', 'kategori', 'peranan', 'objektif']);
        });
    }
};