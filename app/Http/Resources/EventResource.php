<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'kategori' => [
                'id' => $this->kategori?->id,
                'nama_kategori' => $this->kategori?->nama_kategori,
            ],

            'nama_event' => $this->nama_event,
            'deskripsi' => $this->deskripsi,
            'lokasi' => $this->lokasi,

            'tanggal_mulai' => $this->tanggal_mulai?->format('Y-m-d H:i:s'),
            'tanggal_selesai' => $this->tanggal_selesai?->format('Y-m-d H:i:s'),
            'batas_pendaftaran' => $this->batas_pendaftaran?->format('Y-m-d H:i:s'),

            'kuota' => $this->kuota,
            'harga_tiket' => $this->harga_tiket,

            'poster' => $this->poster
                ? asset('storage/' . $this->poster)
                : null,

            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}