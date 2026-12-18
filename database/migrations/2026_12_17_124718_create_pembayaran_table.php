
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pendaftaran_id')
                ->unique()
                ->constrained('pendaftaran')
                ->cascadeOnDelete();

            $table->string('metode_pembayaran', 50)->default('Transfer Bank');

            $table->decimal('jumlah_bayar', 12, 2);

            $table->string('bukti_pembayaran');

            $table->dateTime('tanggal_bayar')->nullable();

            $table->enum('status', [
                'Menunggu Verifikasi',
                'Diterima',
                'Ditolak'
            ])->default('Menunggu Verifikasi');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
