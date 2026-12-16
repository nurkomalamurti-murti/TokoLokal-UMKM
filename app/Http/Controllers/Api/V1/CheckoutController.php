<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesananResource;
use App\Models\Pelanggan;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'integer', 'exists:produk,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user();
        $pelanggan = $user->pelanggan ?? Pelanggan::create([
            'user_id' => $user->id,
            'nama_pelanggan' => $user->name,
            'no_hp' => '-',
            'alamat' => '-',
        ]);

        $pesanan = $this->checkoutService->process($pelanggan, $validated['items']);

        return response()->json([
            'success' => true,
            'message' => 'Checkout berhasil diproses.',
            'data' => new PesananResource($pesanan),
        ], 201);
    }
}
