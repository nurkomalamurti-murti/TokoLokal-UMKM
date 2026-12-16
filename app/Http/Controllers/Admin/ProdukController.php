<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $kategoriId = $request->query('kategori_id');

        $produks = Produk::with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact('produks', 'kategoris', 'search', 'kategoriId'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduk($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->storeFoto($request);
        }

        Produk::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function show(Produk $produk): View
    {
        $produk->load('kategori');

        return view('admin.produk.show', compact('produk'));
    }

    public function edit(Produk $produk): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $data = $this->validateProduk($request, $produk->id);

        if ($request->hasFile('foto')) {
            if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $this->storeFoto($request);
        }

        $produk->update($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->detailPesanan()->exists()) {
            return redirect()
                ->route('admin.produk.index')
                ->with('error', "Produk \"{$produk->nama_produk}\" tidak dapat dihapus karena sudah tercatat dalam riwayat pesanan.");
        }

        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', "Produk \"{$produk->nama_produk}\" berhasil dihapus.");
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
            'slug' => [
                'required',
                'string',
                'max:170',
                Rule::unique('produk', 'slug')->ignore($ignoreId),
            ],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'kategori_id.required' => 'Kategori produk wajib dipilih.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'slug.unique' => 'Slug produk sudah digunakan.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga produk harus berupa angka.',
            'harga.min' => 'Harga produk tidak boleh negatif.',
            'stok.required' => 'Stok produk wajib diisi.',
            'stok.integer' => 'Stok produk harus berupa bilangan bulat.',
            'stok.min' => 'Stok produk tidak boleh negatif.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    private function storeFoto(Request $request): string
    {
        $file = $request->file('foto');
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();

        return $file->storeAs('produk', $filename, 'public');
    }
}
