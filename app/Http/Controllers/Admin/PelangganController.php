<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $pelanggans = Pelanggan::with('user')
            ->withCount('pesanan')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_pelanggan', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggans', 'search'));
    }

    public function show(Pelanggan $pelanggan): View
    {
        $pelanggan->load([
            'user',
            'pesanan' => fn ($q) => $q->with('detailPesanan')->latest('tanggal_pesanan'),
        ]);

        return view('admin.pelanggan.show', compact('pelanggan'));
    }
}
