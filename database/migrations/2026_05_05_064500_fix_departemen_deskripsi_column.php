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
        if (Schema::hasColumn('departemens', 'dekripsi')) {
            Schema::table('departemens', function (Blueprint $table) {
                $table->renameColumn('dekripsi', 'deskripsi');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('departemens', 'deskripsi')) {
            Schema::table('departemens', function (Blueprint $table) {
                $table->renameColumn('deskripsi', 'dekripsi');
            });
        }
    }
};
