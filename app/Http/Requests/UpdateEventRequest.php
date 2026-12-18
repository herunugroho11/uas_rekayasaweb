<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori_event_id' => 'required|exists:kategori_event,id',
            'nama_event' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'batas_pendaftaran' => 'required|date|before_or_equal:tanggal_mulai',
            'kuota' => 'required|integer|min:1',
            'harga_tiket' => 'required|numeric|min:0',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:Draft,Dibuka,Ditutup',
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_event_id.required' => 'Kategori seminar wajib dipilih.',
            'kategori_event_id.exists' => 'Kategori seminar tidak ditemukan.',
            'nama_event.required' => 'Nama event wajib diisi.',
            'nama_event.max' => 'Nama event maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi event wajib diisi.',
            'lokasi.required' => 'Lokasi seminar wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'batas_pendaftaran.required' => 'Batas pendaftaran wajib diisi.',
            'batas_pendaftaran.before_or_equal' => 'Batas pendaftaran tidak boleh melewati tanggal mulai.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.min' => 'Kuota minimal 1 peserta.',
            'harga_tiket.required' => 'Harga tiket wajib diisi.',
            'harga_tiket.min' => 'Harga tiket tidak boleh negatif.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Poster hanya boleh JPG, JPEG, atau PNG.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'status.required' => 'Status event wajib dipilih.',
            'status.in' => 'Status event tidak valid.',
        ];
    }
}