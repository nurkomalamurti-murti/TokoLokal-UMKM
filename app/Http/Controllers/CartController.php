<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        if (! empty($cart)) {
            $produks = Produk::with('kategori')
                ->whereIn('id', array_keys($cart))
                ->get()
                ->keyBy('id');

            foreach ($cart as $produkId => $qty) {
                $produk = $produks->get((int) $produkId);
                if (! $produk) {
                    continue;
                }

                $qty = max(1, (int) $qty);
                $subtotal = (float) $produk->harga * $qty;
                $total += $subtotal;

                $items[] = [
                    'produk' => $produk,
                    'jumlah' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('store.cart', compact('items', 'total'));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'produk_id' => ['required', 'integer', 'exists:produk,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'produk_id.required' => 'Produk tidak ditemukan.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $produk = Produk::findOrFail($validated['produk_id']);
        $cart = session('cart', []);
        $currentQty = (int) ($cart[$produk->id] ?? 0);
        $newQty = $currentQty + (int) $validated['jumlah'];

        if ($produk->stok <= 0) {
            return back()->with('error', "Maaf, stok \"{$produk->nama_produk}\" sedang habis.");
        }

        if ($newQty > $produk->stok) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$produk->stok} unit) untuk \"{$produk->nama_produk}\".");
        }

        $cart[$produk->id] = $newQty;
        session(['cart' => $cart]);

        return back()->with('success', "\"{$produk->nama_produk}\" berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $cart = session('cart', []);
        $qty = (int) $validated['jumlah'];

        if ($qty === 0) {
            unset($cart[$produk->id]);
            session(['cart' => $cart]);

            return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
        }

        if ($qty > $produk->stok) {
            return redirect()->route('cart.index')->with('error', "Stok \"{$produk->nama_produk}\" hanya tersisa {$produk->stok} unit.");
        }

        $cart[$produk->id] = $qty;
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Jumlah keranjang berhasil diperbarui.');
    }

    public function remove(Produk $produk): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$produk->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja telah dikosongkan.');
    }
}
