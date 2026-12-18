
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peserta_id')
                ->constrained('peserta')
                ->cascadeOnDelete();

            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnDelete();

            $table->string('kode_tiket', 50)->unique();

            $table->dateTime('tanggal_daftar');

            $table->enum('status', [
                'Menunggu Pembayaran',
                'Menunggu Verifikasi',
                'Dikonfirmasi',
                'Ditolak',
                'Dibatalkan'
            ])->default('Menunggu Pembayaran');

            $table->timestamps();

            $table->unique(['peserta_id', 'event_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
