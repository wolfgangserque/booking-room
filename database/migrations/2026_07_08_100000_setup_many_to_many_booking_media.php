<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('media_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Preserve existing single media selections into the new pivot table.
        DB::table('bookings')
            ->whereNotNull('media_id')
            ->get(['id', 'media_id'])
            ->each(function ($booking) {
                DB::table('booking_media')->insert([
                    'booking_id' => $booking->id,
                    'media_id' => $booking->media_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['media_id']);
            $table->dropColumn('media_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('media_id')->nullable()->after('room_id')->constrained('media')->onDelete('set null');
        });

        DB::table('booking_media')
            ->orderBy('id')
            ->get()
            ->each(function ($pivot) {
                DB::table('bookings')
                    ->where('id', $pivot->booking_id)
                    ->whereNull('media_id')
                    ->update(['media_id' => $pivot->media_id]);
            });

        Schema::dropIfExists('booking_media');
    }
};
