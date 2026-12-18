<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PendaftaranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_tiket' => $this->kode_tiket,
            'tanggal_daftar' => $this->tanggal_daftar,
            'status' => $this->status,

            'peserta' => [
                'id' => $this->peserta?->id,
                'nama_lengkap' => $this->peserta?->nama_lengkap,
                'no_hp' => $this->peserta?->no_hp,
            ],

            'seminar' => [
                'id' => $this->event?->id,
                'nama_event' => $this->event?->nama_event,
                'kategori' => $this->event?->kategori?->nama_kategori,
                'lokasi' => $this->event?->lokasi,
                'tanggal_mulai' => $this->event?->tanggal_mulai?->format('Y-m-d H:i:s'),
                'harga_tiket' => $this->event?->harga_tiket,
            ],

            'created_at' => $this->created_at,
        ];
    }
}
