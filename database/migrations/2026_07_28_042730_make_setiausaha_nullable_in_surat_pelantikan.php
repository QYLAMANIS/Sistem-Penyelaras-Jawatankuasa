<?php
// database/migrations/2026_07_28_xxxxxx_make_setiausaha_nullable_in_surat_pelantikan.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_pelantikan', function (Blueprint $table) {
            $table->string('setiausaha')->nullable()->change();
            $table->string('timbalan_pengerusi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('surat_pelantikan', function (Blueprint $table) {
            $table->string('setiausaha')->nullable(false)->change();
            $table->string('timbalan_pengerusi')->nullable(false)->change();
        });
    }
};