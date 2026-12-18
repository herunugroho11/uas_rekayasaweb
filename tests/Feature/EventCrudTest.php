<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private KategoriEvent $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Testing',
            'email' => 'admin.testing@seminarku.test',
            'password' => 'Admin12345',
            'role' => 'admin',
        ]);

        $this->kategori = KategoriEvent::create([
            'nama_kategori' => 'Teknologi Testing',
            'deskripsi' => 'Kategori untuk pengujian CRUD.',
        ]);
    }

    private function dataEvent(array $tambahan = []): array
    {
        return array_merge([
            'kategori_event_id' => $this->kategori->id,
            'nama_event' => 'Seminar Pengujian Laravel',
            'deskripsi' => 'Pengujian fitur CRUD Event SeminarKu.',
            'lokasi' => 'Aula Testing',
            'tanggal_mulai' => '2027-03-20 09:00:00',
            'tanggal_selesai' => '2027-03-20 12:00:00',
            'batas_pendaftaran' => '2027-03-19 23:59:00',
            'kuota' => 30,
            'harga_tiket' => 25000,
            'status' => 'Dibuka',
        ], $tambahan);
    }

    public function test_admin_dapat_melihat_daftar_event(): void
    {
        Event::create($this->dataEvent());

        $this->actingAs($this->admin)
            ->get(route('event.index'))
            ->assertOk()
            ->assertSee('Seminar Pengujian Laravel');
    }

    public function test_admin_dapat_menambahkan_event(): void
    {
        $this->actingAs($this->admin)
            ->post(route('event.store'), $this->dataEvent())
            ->assertRedirect(route('event.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'nama_event' => 'Seminar Pengujian Laravel',
            'kategori_event_id' => $this->kategori->id,
        ]);
    }

    public function test_admin_dapat_melihat_detail_event(): void
    {
        $event = Event::create($this->dataEvent());

        $this->actingAs($this->admin)
            ->get(route('event.show', $event))
            ->assertOk()
            ->assertSee('Seminar Pengujian Laravel')
            ->assertSee('Aula Testing');
    }

    public function test_admin_dapat_memperbarui_event(): void
    {
        $event = Event::create($this->dataEvent());

        $dataBaru = $this->dataEvent([
            'nama_event' => 'Seminar Pengujian Laravel Revisi',
            'lokasi' => 'Gedung Testing',
        ]);

        $this->actingAs($this->admin)
            ->put(route('event.update', $event), $dataBaru)
            ->assertRedirect(route('event.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'nama_event' => 'Seminar Pengujian Laravel Revisi',
            'lokasi' => 'Gedung Testing',
        ]);
    }

    public function test_admin_dapat_menghapus_event(): void
    {
        $event = Event::create($this->dataEvent());

        $this->actingAs($this->admin)
            ->delete(route('event.destroy', $event))
            ->assertRedirect(route('event.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }
}