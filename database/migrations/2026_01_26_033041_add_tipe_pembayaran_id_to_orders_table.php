<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) tambah kolom dulu sebagai nullable (tanpa FK)
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('tipe_pembayaran_id')->nullable()->after('event_id');
        });

        // 2) set nilai default untuk order lama (pakai id yang ada)
        //    pastikan tipe_pembayaran id=1 ada (Cash)
        DB::table('orders')
            ->whereNull('tipe_pembayaran_id')
            ->update(['tipe_pembayaran_id' => 1]);

        // 3) baru tambahkan foreign key
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('tipe_pembayaran_id')
                ->references('id')->on('tipe_pembayaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        // 4) kalau kamu ingin kolomnya WAJIB (NOT NULL), kamu bisa ubah nullable -> not null
        // NOTE: butuh doctrine/dbal untuk change() di beberapa versi.
        // Kalau belum butuh wajib, skip bagian ini.
        // Schema::table('orders', function (Blueprint $table) {
        //     $table->unsignedBigInteger('tipe_pembayaran_id')->nullable(false)->change();
        // });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['tipe_pembayaran_id']);
            $table->dropColumn('tipe_pembayaran_id');
        });
    }
};
