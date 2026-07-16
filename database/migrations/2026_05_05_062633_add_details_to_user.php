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
            if (!Schema::hasColumn('users', 'departemen_id')) {
                $table->foreignId('departemen_id')->after('password')->nullable()->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('users', 'plant_id')) {
                $table->foreignId('plant_id')->after('departemen_id')->nullable()->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->after('plant_id')->default('user');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['departemen_id']);
            $table->dropForeign(['plant_id']);
            $table->dropColumn(['departemen_id', 'plant_id', 'role']);
        });
    }
};
