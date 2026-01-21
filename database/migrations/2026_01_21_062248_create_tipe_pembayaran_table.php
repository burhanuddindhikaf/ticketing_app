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
        Schema::create('tipe_pembayaran', function (Blueprint $table) {
            $table->id();              // id (bigint auto increment)
            $table->string('nama');    // nama tipe pembayaran
            $table->timestamps();      // created_at & updated_at (opsional tapi direkomendasikan)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipe_pembayaran');
    }
};
