<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Http\Requests\StorePendaftaranRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PendaftaranController extends Controller
{
    public function index()
    {
        $event = Event::with('kategori')
            ->withCount('pendaftaran')
            ->where('status', 'Dibuka')
            ->where('tanggal_mulai', '>', now())
            ->where('batas_pendaftaran', '>', now())
            ->orderBy('tanggal_mulai')
            ->get()
            ->filter(function ($item) {
                return $item->pendaftaran_count < $item->kuota;
            });

        return view('peserta.pendaftaran.index', compact('event'));
    }

    public function store(StorePendaftaranRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $event = Event::whereKey($data['event_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $event->status !== 'Dibuka' ||
                $event->batas_pendaftaran <= now() ||
                $event->tanggal_mulai <= now()
            ) {
                throw ValidationException::withMessages([
                    'event_id' => 'Pendaftaran seminar ini sudah ditutup.',
                ]);
            }

            $jumlahPendaftar = Pendaftaran::where(
                'event_id',
                $event->id
            )->count();

            if ($jumlahPendaftar >= $event->kuota) {
                throw ValidationException::withMessages([
                    'event_id' => 'Maaf, kuota seminar sudah penuh.',
                ]);
            }

            $peserta = Peserta::where('user_id', Auth::id())->first();

            if (!$peserta) {
                throw ValidationException::withMessages([
                    'event_id' => 'Lengkapi data peserta terlebih dahulu.',
                ]);
            }

            $sudahTerdaftar = Pendaftaran::where('peserta_id', $peserta->id)
                ->where('event_id', $event->id)
                ->exists();

            if ($sudahTerdaftar) {
                throw ValidationException::withMessages([
                    'event_id' => 'Kamu sudah terdaftar pada seminar ini.',
                ]);
            }

            Pendaftaran::create([
                'peserta_id' => $peserta->id,
                'event_id' => $event->id,
                'kode_tiket' => 'SK-' . strtoupper(Str::random(10)),
                'tanggal_daftar' => now(),
                'status' => 'Menunggu Pembayaran',
            ]);
        });

        return redirect()
            ->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran seminar berhasil. Silakan lanjutkan pembayaran.');
    }

    public function seminarSaya()
    {
        $peserta = Peserta::where('user_id', Auth::id())->firstOrFail();

        $pendaftaran = Pendaftaran::with([
            'event.kategori',
            'pembayaran'
        ])
            ->where('peserta_id', $peserta->id)
            ->latest()
            ->get();

        return view('peserta.pendaftaran.saya', compact('pendaftaran'));
    }
}
