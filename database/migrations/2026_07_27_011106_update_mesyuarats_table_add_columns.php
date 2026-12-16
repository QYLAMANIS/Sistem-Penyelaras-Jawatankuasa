<?php
// database/migrations/2026_07_27_xxxxxx_update_mesyuarats_table_add_columns.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mesyuarats', function (Blueprint $table) {
            // Check if columns exist before adding
            if (!Schema::hasColumn('mesyuarats', 'bilangan')) {
                $table->integer('bilangan')->nullable()->after('tajuk');
            }
            if (!Schema::hasColumn('mesyuarats', 'tahun')) {
                $table->year('tahun')->nullable()->after('tarikh');
            }
            if (!Schema::hasColumn('mesyuarats', 'setiausaha')) {
                $table->string('setiausaha')->nullable()->after('pengerusi');
            }
            if (!Schema::hasColumn('mesyuarats', 'jenis_mesyuarat')) {
                $table->string('jenis_mesyuarat')->default('jka')->after('tempat');
            }
            if (!Schema::hasColumn('mesyuarats', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status');
            }
            if (!Schema::hasColumn('mesyuarats', 'pengerusi_id')) {
                $table->foreignId('pengerusi_id')->nullable()->constrained('staff')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mesyuarats', function (Blueprint $table) {
            $table->dropColumn([
                'bilangan', 
                'tahun', 
                'setiausaha', 
                'jenis_mesyuarat', 
                'keterangan',
                'pengerusi_id'
            ]);
        });
    }
};