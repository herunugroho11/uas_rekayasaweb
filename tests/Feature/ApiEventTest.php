<?php

namespace Tests\Feature;

use App\Models\KategoriEvent;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_dapat_menampilkan_daftar_seminar(): void
    {
        $kategori = KategoriEvent::create([
            'nama_kategori' => 'Teknologi Informasi',
            'deskripsi' => 'Kategori pengujian',
        ]);

        Event::create([
            'kategori_event_id' => $kategori->id,
            'nama_event' => 'Seminar Pengujian API',
            'deskripsi' => 'Seminar untuk menguji API.',
            'lokasi' => 'Aula Kampus',
            'tanggal_mulai' => now()->addDays(30),
            'tanggal_selesai' => now()->addDays(30)->addHours(2),
            'batas_pendaftaran' => now()->addDays(20),
            'kuota' => 100,
            'harga_tiket' => 0,
            'status' => 'Dibuka',
        ]);

        $response = $this->getJson('/api/v1/events');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment([
                'nama_event' => 'Seminar Pengujian API',
            ]);
    }
}