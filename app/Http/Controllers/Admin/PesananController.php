<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $pesanans = Pesanan::with(['pelanggan.user', 'detailPesanan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_pesanan', 'like', "%{$search}%")
                        ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        $statusList = Pesanan::STATUS_LIST;

        return view('admin.pesanan.index', compact('pesanans', 'search', 'status', 'statusList'));
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['pelanggan.user', 'detailPesanan.produk.kategori']);
        $allowedStatuses = Pesanan::ALLOWED_TRANSITIONS[$pesanan->status] ?? [$pesanan->status];

        return view('admin.pesanan.show', compact('pesanan', 'allowedStatuses'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Pesanan::STATUS_LIST)],
        ]);

        $nextStatus = $validated['status'];

        if (! $pesanan->canTransitionTo($nextStatus)) {
            return back()->with('error', "Status tidak dapat diubah dari \"{$pesanan->status}\" ke \"{$nextStatus}\".");
        }

        DB::transaction(function () use ($pesanan, $nextStatus) {
            $previousStatus = $pesanan->status;
            $pesanan->update(['status' => $nextStatus]);

            // Kembalikan stok produk jika pesanan dibatalkan dari status aktif.
            if ($previousStatus !== Pesanan::STATUS_DIBATALKAN && $nextStatus === Pesanan::STATUS_DIBATALKAN) {
                $pesanan->load('detailPesanan.produk');
                foreach ($pesanan->detailPesanan as $detail) {
                    if ($detail->produk) {
                        $detail->produk->increment('stok', $detail->jumlah);
                    }
                }
            }
        });

        return back()->with('success', "Status pesanan {$pesanan->kode_pesanan} diperbarui menjadi \"{$nextStatus}\".");
    }
}
