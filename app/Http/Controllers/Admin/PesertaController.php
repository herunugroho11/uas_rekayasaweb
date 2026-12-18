<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $query = Peserta::with('user')->latest();

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', '%' . $cari . '%')
                    ->orWhere('nim', 'like', '%' . $cari . '%')
                    ->orWhere('no_hp', 'like', '%' . $cari . '%')
                    ->orWhereHas('user', function ($userQuery) use ($cari) {
                        $userQuery->where('email', 'like', '%' . $cari . '%');
                    });
            });
        }

        $peserta = $query->paginate(10)->withQueryString();

        return view('admin.peserta.index', compact('peserta', 'cari'));
    }
}
