<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Peserta;
use App\Models\KategoriEvent;
use App\Models\Event;
use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PendaftaranBusinessRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_tidak_bisa_mendaftar_seminar_yang_sama_dua_kali(): void
    {
        $user = User::create([
            'name' => 'Peserta Testing',
            'email' => 'peserta.rule@seminarku.test',
            'password' => 'Peserta12345',
            'role' => 'peserta',
        ]);

        $peserta = Peserta::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Peserta Testing',
            'no_hp' => '081234567890',
        ]);

        $kategori = KategoriEvent::create([
            'nama_kategori' => 'Teknologi Informasi',
            'deskripsi' => 'Kategori pengujian',
        ]);

        $event = Event::create([
            'kategori_event_id' => $kategori->id,
            'nama_event' => 'Seminar Aturan Bisnis',
            'deskripsi' => 'Pengujian pendaftaran ganda.',
            'lokasi' => 'Aula Kampus',
            'tanggal_mulai' => now()->addDays(30),
            'tanggal_selesai' => now()->addDays(30)->addHours(2),
            'batas_pendaftaran' => now()->addDays(20),
            'kuota' => 100,
            'harga_tiket' => 0,
            'status' => 'Dibuka',
        ]);

        Pendaftaran::create([
            'peserta_id' => $peserta->id,
            'event_id' => $event->id,
            'kode_tiket' => 'SK-TESTING123',
            'tanggal_daftar' => now(),
            'status' => 'Menunggu Pembayaran',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/pendaftaran', [
            'event_id' => $event->id,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['event_id'])
            ->assertJsonFragment([
                'Anda sudah terdaftar pada seminar ini.',
            ]);

        $this->assertDatabaseCount('pendaftaran', 1);
    }
}