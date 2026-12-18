<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifikasiPembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with([
            'pendaftaran.peserta.user',
            'pendaftaran.event'
        ])->latest()->paginate(10);

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Diterima,Ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi tidak valid.',
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($data, $id) {
            $pembayaran = Pembayaran::with('pendaftaran')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pembayaran->status !== 'Menunggu Verifikasi') {
                abort(422, 'Pembayaran ini sudah diverifikasi sebelumnya.');
            }

            $pembayaran->update([
                'status' => $data['status'],
                'catatan_admin' => $data['catatan_admin'] ?? null,
            ]);

            $pembayaran->pendaftaran->update([
                'status' => $data['status'] === 'Diterima'
                    ? 'Dikonfirmasi'
                    : 'Ditolak',
            ]);
        });

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
