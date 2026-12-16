<?php
// database/migrations/2026_07_28_xxxxxx_add_staff_fields_to_surat_pelantikan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_pelantikan', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_pelantikan', 'staff_id')) {
                $table->foreignId('staff_id')->nullable()->constrained('staff')->onDelete('set null');
            }
            if (!Schema::hasColumn('surat_pelantikan', 'peranan')) {
                $table->string('peranan')->nullable();
            }
            if (!Schema::hasColumn('surat_pelantikan', 'ditandatangani_oleh')) {
                $table->foreignId('ditandatangani_oleh')->nullable()->constrained('staff')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('surat_pelantikan', function (Blueprint $table) {
            $table->dropForeign(['staff_id']);
            $table->dropForeign(['ditandatangani_oleh']);
            $table->dropColumn(['staff_id', 'peranan', 'ditandatangani_oleh']);
        });
    }
};