<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $cari = request('cari');

        $query = Event::with('kategori')->latest();

        if ($cari) {
            $query->where('nama_event', 'like', '%' . $cari . '%');
        }

        $event = $query->paginate(10)->withQueryString();

        return view('admin.event.index', compact('event'));
    }

    public function create()
    {
        $kategori = KategoriEvent::orderBy('nama_kategori')->get();

        return view('admin.event.create', compact('kategori'));
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, &$data) {
            if ($request->hasFile('poster')) {
                $data['poster'] = $request->file('poster')
                    ->store('poster-event', 'public');
            }

            Event::create($data);
        });

        return redirect()->route('event.index')
            ->with('success', 'Event seminar berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        $event->load('kategori');

        return view('admin.event.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $kategori = KategoriEvent::orderBy('nama_kategori')->get();

        return view('admin.event.edit', compact('event', 'kategori'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $event, &$data) {
            if ($request->hasFile('poster')) {
                if ($event->poster) {
                    Storage::disk('public')->delete($event->poster);
                }

                $data['poster'] = $request->file('poster')
                    ->store('poster-event', 'public');
            }

            $event->update($data);
        });

        return redirect()->route('event.index')
            ->with('success', 'Event seminar berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        DB::transaction(function () use ($event) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }

            $event->delete();
        });

        return redirect()->route('event.index')
            ->with('success', 'Event seminar berhasil dihapus.');
    }
}
