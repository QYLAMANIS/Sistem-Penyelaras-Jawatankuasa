<?php
// database/migrations/2026_07_27_xxxxxx_add_mesyuarat_id_to_agendas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            if (!Schema::hasColumn('agendas', 'mesyuarat_id')) {
                $table->foreignId('mesyuarat_id')->nullable()->constrained('mesyuarats')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropForeign(['mesyuarat_id']);
            $table->dropColumn('mesyuarat_id');
        });
    }
};