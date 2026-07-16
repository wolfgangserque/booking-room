<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom yang salah (plural) jika ada
            if (Schema::hasColumn('users', 'departemens_id')) {
                $table->dropColumn('departemens_id');
            }
            
            // Pastikan kolom yang benar (singular) adalah nullable
            if (Schema::hasColumn('users', 'departemen_id')) {
                $table->unsignedBigInteger('departemen_id')->nullable()->change();
            }
            
            if (Schema::hasColumn('users', 'plant_id')) {
                $table->unsignedBigInteger('plant_id')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed for fixing wrong column name
    }
};
