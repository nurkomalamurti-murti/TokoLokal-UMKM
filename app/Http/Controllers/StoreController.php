<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function home(): View
    {
        $kategoris = Kategori::withCount('produk')
            ->orderBy('nama_kategori')
            ->get();

        $produkUnggulan = Produk::with('kategori')
            ->where('stok', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('store.home', compact('kategoris', 'produkUnggulan'));
    }

    public function produkIndex(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $kategoriSlug = trim((string) $request->query('kategori', ''));
        $sort = (string) $request->query('sort', 'terbaru');

        $query = Produk::with('kategori')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategoriSlug !== '', function ($q) use ($kategoriSlug) {
                $q->whereHas('kategori', fn ($k) => $k->where('slug', $kategoriSlug));
            });

        match ($sort) {
            'termurah' => $query->orderBy('harga'),
            'termahal' => $query->orderByDesc('harga'),
            default => $query->latest(),
        };

        $produks = $query->paginate(9)->withQueryString();
        $kategoris = Kategori::withCount('produk')->orderBy('nama_kategori')->get();

        return view('store.produk.index', compact('produks', 'kategoris', 'search', 'kategoriSlug', 'sort'));
    }

    public function produkShow(string $slug): View
    {
        $produk = Produk::with('kategori')->where('slug', $slug)->firstOrFail();

        $produkTerkait = Produk::with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->latest()
            ->take(4)
            ->get();

        return view('store.produk.show', compact('produk', 'produkTerkait'));
    }
}
