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
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel bookings dan campings
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('camping_id')->constrained('campings')->onDelete('cascade');
            $table->integer('jumlah_sewa');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
