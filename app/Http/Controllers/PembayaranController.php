<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranRequest;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function create($id)
    {
        $peserta = Auth::user()->peserta;

        $pendaftaran = Pendaftaran::with(['event', 'pembayaran'])
            ->where('id', $id)
            ->where('peserta_id', $peserta->id)
            ->firstOrFail();

        if ($pendaftaran->pembayaran) {
            return redirect()
                ->route('peserta.seminar.saya')
                ->with('error', 'Pembayaran untuk seminar ini sudah pernah dikirim.');
        }

        if ($pendaftaran->event->harga_tiket <= 0) {
            return redirect()
                ->route('peserta.seminar.saya')
                ->with('error', 'Seminar ini gratis dan tidak memerlukan pembayaran.');
        }

        return view('peserta.pembayaran.create', compact('pendaftaran'));
    }

    public function store(StorePembayaranRequest $request, $id)
    {
        $peserta = Auth::user()->peserta;

        $pendaftaran = Pendaftaran::with('event')
            ->where('id', $id)
            ->where('peserta_id', $peserta->id)
            ->firstOrFail();

        if ($pendaftaran->pembayaran) {
            throw ValidationException::withMessages([
                'bukti_pembayaran' => 'Pembayaran untuk seminar ini sudah dikirim.',
            ]);
        }

        if ($pendaftaran->event->harga_tiket <= 0) {
            throw ValidationException::withMessages([
                'bukti_pembayaran' => 'Seminar gratis tidak memerlukan pembayaran.',
            ]);
        }

        $data = $request->validated();

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        try {
            DB::transaction(function () use ($pendaftaran, $data, $path) {
                Pembayaran::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'jumlah_bayar' => $pendaftaran->event->harga_tiket,
                    'bukti_pembayaran' => $path,
                    'tanggal_bayar' => now(),
                    'status' => 'Menunggu Verifikasi',
                ]);

                $pendaftaran->update([
                    'status' => 'Menunggu Verifikasi',
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('peserta.seminar.saya')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
    }
}
