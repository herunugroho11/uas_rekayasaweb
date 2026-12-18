<?php

namespace App\Http\Controllers;

use App\Models\KategoriEvent;
use App\Http\Requests\StoreKategoriEventRequest;
use App\Http\Requests\UpdateKategoriEventRequest;

class KategoriEventController extends Controller
{
    public function index()
    {
        $kategori = KategoriEvent::latest()->paginate(10);

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(StoreKategoriEventRequest $request)
    {
        KategoriEvent::create($request->validated());

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori seminar berhasil ditambahkan.');
    }

    public function show(KategoriEvent $kategori_event)
    {
        return view('admin.kategori.show', compact('kategori_event'));
    }

    public function edit(KategoriEvent $kategori_event)
    {
        return view('admin.kategori.edit', compact('kategori_event'));
    }

    public function update(UpdateKategoriEventRequest $request, KategoriEvent $kategori_event)
    {
        $kategori_event->update($request->validated());

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori seminar berhasil diperbarui.');
    }

    public function destroy(KategoriEvent $kategori_event)
    {
        if ($kategori_event->events()->exists()) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh event.');
        }

        $kategori_event->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori seminar berhasil dihapus.');
    }
}
