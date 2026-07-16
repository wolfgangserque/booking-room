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
        Schema::table('rooms', function (Blueprint $table) {
            $table->integer('capacity')->nullable()->after('name');
            $table->enum('location', ['sby', 'krn', 'srg', 'bgr1', 'bgr2'])->nullable()->after('capacity');
            $table->enum('media', ['Vicon', 'Zoom', 'None'])->default('None')->after('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['capacity', 'location', 'media']);
        });
    }
};
