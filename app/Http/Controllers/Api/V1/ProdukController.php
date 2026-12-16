<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProdukResource;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $kategoriId = $request->query('kategori_id');
        $kategoriSlug = trim((string) $request->query('kategori', ''));
        $perPage = min(50, max(1, (int) $request->query('per_page', 10)));

        $produks = Produk::with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->when($kategoriSlug !== '', function ($q) use ($kategoriSlug) {
                $q->whereHas('kategori', fn ($k) => $k->where('slug', $kategoriSlug));
            })
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil ditampilkan.',
            'data' => [
                'items' => ProdukResource::collection($produks->items()),
                'meta' => [
                    'current_page' => $produks->currentPage(),
                    'last_page' => $produks->lastPage(),
                    'per_page' => $produks->perPage(),
                    'total' => $produks->total(),
                ],
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $produk = Produk::with('kategori')->find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil ditampilkan.',
            'data' => new ProdukResource($produk),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateProduk($request);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $data['foto'] = $file->storeAs('produk', Str::uuid()->toString() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $produk = Produk::create($data)->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data' => new ProdukResource($produk),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $produk = Produk::find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $data = $this->validateProduk($request, $produk->id);

        if ($request->hasFile('foto')) {
            if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                Storage::disk('public')->delete($produk->foto);
            }
            $file = $request->file('foto');
            $data['foto'] = $file->storeAs('produk', Str::uuid()->toString() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $produk->update($data);
        $produk->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data' => new ProdukResource($produk),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $produk = Produk::find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        if ($produk->detailPesanan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak dapat dihapus karena sudah tercatat pada detail pesanan.',
                'data' => null,
            ], 422);
        }

        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus.',
            'data' => null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduk(Request $request, ?int $ignoreId = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : Str::slug((string) $request->input('nama_produk', '')),
        ]);

        return $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:170', Rule::unique('produk', 'slug')->ignore($ignoreId)],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);
    }
}
