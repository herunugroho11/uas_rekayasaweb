<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('kategori')->latest();

        if ($request->filled('cari')) {
            $query->where('nama_event', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori_event_id')) {
            $query->where('kategori_event_id', $request->kategori_event_id);
        }

        $events = $query->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar seminar berhasil diambil.',
            'data' => EventResource::collection($events),
            'pagination' => [
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'per_page' => $events->perPage(),
                'total' => $events->total(),
            ],
        ], 200);
    }

    public function show($id)
    {
        $event = Event::with('kategori')->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Seminar tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail seminar berhasil diambil.',
            'data' => new EventResource($event),
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_event_id' => ['required', 'integer', 'exists:kategori_event,id'],
            'nama_event' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date', 'after:now'],
            'tanggal_sampai' => ['required', 'date', 'after:tanggal_mulai'],
            'batas_pendaftaran' => ['required', 'date', 'before_or_equal:tanggal_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'harga_tiket' => ['required', 'numeric', 'min:0'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', Rule::in(['Draft', 'Dibuka', 'Ditutup'])],
        ], [
            'kategori_event_id.required' => 'Kategori seminar wajib dipilih.',
            'kategori_event_id.exists' => 'Kategori seminar tidak ditemukan.',
            'nama_event.required' => 'Nama seminar wajib diisi.',
            'deskripsi.required' => 'Deskripsi seminar wajib diisi.',
            'lokasi.required' => 'Lokasi seminar wajib diisi.',
            'tanggal_mulai.after' => 'Tanggal mulai harus setelah waktu sekarang.',
            'tanggal_sampai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'batas_pendaftaran.before_or_equal' => 'Batas pendaftaran tidak boleh melewati tanggal mulai.',
            'kuota.min' => 'Kuota minimal 1 peserta.',
            'harga_tiket.min' => 'Harga tiket tidak boleh negatif.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'status.in' => 'Status seminar tidak valid.',
        ]);

        // Sesuaikan nama field API dengan kolom database.
        $data['tanggal_selesai'] = $data['tanggal_sampai'];
        unset($data['tanggal_sampai']);

        $posterPath = null;

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('poster-seminar', 'public');
        }

        try {
            $event = DB::transaction(function () use ($data, $posterPath) {
                unset($data['poster']);

                return Event::create(array_merge($data, [
                    'poster' => $posterPath,
                ]));
            });
        } catch (\Throwable $e) {
            if ($posterPath) {
                Storage::disk('public')->delete($posterPath);
            }

            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil ditambahkan.',
            'data' => new EventResource($event->load('kategori')),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Seminar tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $data = $request->validate([
            'kategori_event_id' => ['sometimes', 'required', 'integer', 'exists:kategori_event,id'],
            'nama_event' => ['sometimes', 'required', 'string', 'max:150'],
            'deskripsi' => ['sometimes', 'required', 'string'],
            'lokasi' => ['sometimes', 'required', 'string', 'max:150'],
            'tanggal_mulai' => ['sometimes', 'required', 'date'],
            'tanggal_sampai' => ['sometimes', 'required', 'date'],
            'batas_pendaftaran' => ['sometimes', 'required', 'date'],
            'kuota' => ['sometimes', 'required', 'integer', 'min:1'],
            'harga_tiket' => ['sometimes', 'required', 'numeric', 'min:0'],
            'poster' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['sometimes', 'required', Rule::in(['Draft', 'Dibuka', 'Ditutup'])],
        ]);

        // Simpan poster lama sebelum data diperbarui.
        $posterLama = $event->poster;

        // Sesuaikan nama field API dengan kolom database.
        if (array_key_exists('tanggal_sampai', $data)) {
            $data['tanggal_selesai'] = $data['tanggal_sampai'];
            unset($data['tanggal_sampai']);
        }

        $posterBaru = null;

        if ($request->hasFile('poster')) {
            $posterBaru = $request->file('poster')->store('poster-seminar', 'public');
            $data['poster'] = $posterBaru;
        }

        try {
            DB::transaction(function () use ($event, $data) {
                $event->update($data);
            });
        } catch (\Throwable $e) {
            if ($posterBaru) {
                Storage::disk('public')->delete($posterBaru);
            }

            throw $e;
        }

        if ($posterBaru && $posterLama) {
            Storage::disk('public')->delete($posterLama);
        }

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil diperbarui.',
            'data' => new EventResource($event->fresh()->load('kategori')),
        ], 200);
    }

    public function destroy($id)
    {
        $event = Event::withCount('pendaftaran')->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Seminar tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        if ($event->pendaftaran_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Seminar tidak dapat dihapus karena sudah memiliki peserta terdaftar.',
                'data' => null,
            ], 422);
        }

        $poster = $event->poster;

        DB::transaction(function () use ($event) {
            $event->delete();
        });

        if ($poster) {
            Storage::disk('public')->delete($poster);
        }

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil dihapus.',
            'data' => null,
        ], 200);
    }
}