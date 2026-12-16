<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganAreaController extends Controller
{
    public function pesananIndex(Request $request): View
    {
        $pelanggan = $this->ensurePelanggan($request);

        $pesanans = Pesanan::with('detailPesanan.produk')
            ->where('pelanggan_id', $pelanggan->id)
            ->latest('tanggal_pesanan')
            ->paginate(10);

        return view('pelanggan.pesanan.index', compact('pesanans', 'pelanggan'));
    }

    public function pesananShow(Request $request, Pesanan $pesanan): View
    {
        $pelanggan = $this->ensurePelanggan($request);

        if ($pesanan->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
        }

        $pesanan->load(['pelanggan', 'detailPesanan.produk']);

        return view('pelanggan.pesanan.show', compact('pesanan'));
    }

    public function profilEdit(Request $request): View
    {
        $user = $request->user();
        $pelanggan = $this->ensurePelanggan($request);

        return view('pelanggan.profil', compact('user', 'pelanggan'));
    }

    public function profilUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        $user = $request->user();
        $user->update(['name' => $validated['name']]);

        $pelanggan = $this->ensurePelanggan($request);
        $pelanggan->update([
            'nama_pelanggan' => $validated['name'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
        ]);

        return redirect()
            ->route('pelanggan.profil')
            ->with('success', 'Profil Anda berhasil diperbarui.');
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
