<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PendaftaranResource;
use App\Models\Event;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $peserta = $request->user()->peserta;

        if (!$peserta) {
            return response()->json([
                'success' => false,
                'message' => 'Profil peserta belum tersedia.',
                'data' => null,
            ], 422);
        }

        $pendaftaran = Pendaftaran::with([
            'peserta',
            'event.kategori',
            'pembayaran',
        ])
            ->where('peserta_id', $peserta->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pendaftaran berhasil diambil.',
            'data' => PendaftaranResource::collection(
                $pendaftaran->getCollection()
            ),
            'pagination' => [
                'current_page' => $pendaftaran->currentPage(),
                'last_page' => $pendaftaran->lastPage(),
                'per_page' => $pendaftaran->perPage(),
                'total' => $pendaftaran->total(),
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
        ], [
            'event_id.required' => 'Seminar wajib dipilih.',
            'event_id.exists' => 'Seminar tidak ditemukan.',
        ]);

        $peserta = $request->user()->peserta;

        if (!$peserta) {
            return response()->json([
                'success' => false,
                'message' => 'Profil peserta belum tersedia.',
                'data' => null,
            ], 422);
        }

        $pendaftaran = DB::transaction(function () use ($data, $peserta) {
            $event = Event::whereKey($data['event_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($event->status !== 'Dibuka') {
                throw ValidationException::withMessages([
                    'event_id' => 'Seminar belum dibuka atau sudah ditutup.',
                ]);
            }

            if ($event->tanggal_mulai <= now()) {
                throw ValidationException::withMessages([
                    'event_id' => 'Pendaftaran seminar ini sudah berakhir.',
                ]);
            }

            if ($event->batas_pendaftaran < now()) {
                throw ValidationException::withMessages([
                    'event_id' => 'Batas pendaftaran seminar sudah lewat.',
                ]);
            }

            $jumlahPendaftar = Pendaftaran::where('event_id', $event->id)
                ->whereNotIn('status', ['Dibatalkan', 'Ditolak'])
                ->count();

            if ($jumlahPendaftar >= $event->kuota) {
                throw ValidationException::withMessages([
                    'event_id' => 'Kuota seminar sudah penuh.',
                ]);
            }

            $sudahTerdaftar = Pendaftaran::where('peserta_id', $peserta->id)
                ->where('event_id', $event->id)
                ->exists();

            if ($sudahTerdaftar) {
                throw ValidationException::withMessages([
                    'event_id' => 'Anda sudah terdaftar pada seminar ini.',
                ]);
            }

            return Pendaftaran::create([
                'peserta_id' => $peserta->id,
                'event_id' => $event->id,
                'kode_tiket' => 'SK-' . strtoupper(Str::random(10)),
                'tanggal_daftar' => now(),
                'status' => 'Menunggu Pembayaran',
            ]);
        });

        $pendaftaran->load([
            'peserta',
            'event.kategori',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran seminar berhasil.',
            'data' => new PendaftaranResource($pendaftaran),
        ], 201);
    }
}
