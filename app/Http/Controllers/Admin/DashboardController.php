<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $totalPelanggan = Pelanggan::count();
        $totalPesanan = Pesanan::count();

        $totalOmzet = (float) Pesanan::where('status', '!=', Pesanan::STATUS_DIBATALKAN)->sum('total_harga');
        $pesananMenunggu = Pesanan::where('status', Pesanan::STATUS_MENUNGGU)->count();
        $pesananSelesai = Pesanan::where('status', Pesanan::STATUS_SELESAI)->count();

        $pesananTerbaru = Pesanan::with('pelanggan')
            ->latest('tanggal_pesanan')
            ->take(6)
            ->get();

        $produkStokMenipis = Produk::with('kategori')
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalPelanggan',
            'totalPesanan',
            'totalOmzet',
            'pesananMenunggu',
            'pesananSelesai',
            'pesananTerbaru',
            'produkStokMenipis'
        ));
    }
}
