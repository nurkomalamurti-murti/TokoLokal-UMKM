<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService)
    {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $produks = Produk::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        $total = 0;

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

        if (empty($items)) {
            session()->forget('cart');

            return redirect()->route('cart.index')->with('error', 'Produk di keranjang tidak tersedia.');
        }

        $pelanggan = $this->ensurePelanggan($request);

        return view('store.checkout', compact('items', 'total', 'pelanggan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'nama_pelanggan.required' => 'Nama penerima wajib diisi.',
            'no_hp.required' => 'Nomor HP penerima wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
            'alamat.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        $pelanggan = $this->ensurePelanggan($request);
        $pelanggan->update($validated);

        $rawItems = [];
        foreach ($cart as $produkId => $qty) {
            $rawItems[] = [
                'produk_id' => (int) $produkId,
                'jumlah' => (int) $qty,
            ];
        }

        try {
            $pesanan = $this->checkoutService->process($pelanggan, $rawItems);
        } catch (ValidationException $e) {
            $message = collect($e->errors())->flatten()->first() ?? 'Checkout gagal diproses.';

            return redirect()->route('cart.index')->with('error', $message);
        }

        session()->forget('cart');

        return redirect()
            ->route('pelanggan.pesanan.show', $pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dibuat! Terima kasih telah berbelanja.");
    }

    private function ensurePelanggan(Request $request): Pelanggan
    {
        $user = $request->user();

        return $user->pelanggan ?? Pelanggan::create([
            'user_id' => $user->id,
            'nama_pelanggan' => $user->name,
            'no_hp' => '-',
            'alamat' => '-',
        ]);
    }
}
