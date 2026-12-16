<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $kategoris = Kategori::withCount('produk')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kategori', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoris', 'search'));
    }

    public function create(): View
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateKategori($request);
        Kategori::create($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Kategori $kategori): View
    {
        $kategori->load(['produk' => fn ($q) => $q->latest()]);

        return view('admin.kategori.show', compact('kategori'));
    }

    public function edit(Kategori $kategori): View
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $this->validateKategori($request, $kategori->id);
        $kategori->update($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->produk()->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena masih digunakan oleh produk.");
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateKategori(Request $request, ?int $ignoreId = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : Str::slug((string) $request->input('nama_kategori', '')),
        ]);

        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('kategori', 'slug')->ignore($ignoreId),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ]);
    }
}
