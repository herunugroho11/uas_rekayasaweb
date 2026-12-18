
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_event_id')
                ->constrained('kategori_event')
                ->cascadeOnDelete();

            $table->string('nama_event', 150);
            $table->text('deskripsi');
            $table->string('lokasi', 150);
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_selesai');
            $table->dateTime('batas_pendaftaran');
            $table->unsignedInteger('kuota');
            $table->decimal('harga_tiket', 12, 2)->default(0);
            $table->string('poster')->nullable();
            $table->enum('status', ['Draft', 'Dibuka', 'Ditutup'])->default('Draft');
            $table->timestamps();

            $table->index('tanggal_mulai');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
