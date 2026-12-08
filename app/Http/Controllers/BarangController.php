<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $search = $request->search;

        $sort = $request->sort ?? 'id';

        $direction = $request->direction ?? 'asc';

        $status = $request->status;

        $barangs = Barang::query();

        //Search
        if ($search) {
            $barangs->where('nama_barang', 'like', "%{$search}%");
        }

        //Filter Stok
        if ($status === 'aman') {
            $barangs->where('stok', '>', 10);
        }

        if ($status === 'menipis') {
            $barangs->whereBetween('stok', [1, 10]);
        }

        if ($status === 'habis') {
            $barangs->where('stok', 0);
        }

        //Sorting
        $barangs->orderBy($sort, $direction);

        $barangs = $barangs
            ->paginate(5)
            ->withQueryString();

        return view('barangs.index', compact(
            'barangs',
            'sort',
            'direction',
            'status'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barangs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_barang' => 'required|max:255',
                'harga' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nama_barang.required' => 'Nama barang wajib diisi.',
                'nama_barang.max' => 'Nama barang maksimal 255 karakter.',
                'harga.required' => 'Harga wajib diisi.',
                'harga.numeric' => 'Harga harus berupa angka.',
                'harga.min' => 'Harga tidak boleh kurang dari 0.',
                'stok.required' => 'Stok wajib diisi.',
                'stok.integer' => 'Stok harus berupa angka bulat.',
                'stok.min' => 'Stok tidak boleh kurang dari 0.',
                'gambar.image' => 'File harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            ]
        );

        // Simpan gambar jika ada
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
        }

        DB::transaction(function () use ($request, $gambarPath) {

            $barang = Barang::create([
                'nama_barang' => $request->nama_barang,
                'harga' => $request->harga,
                'stok' => $request->stok,
                'gambar' => $gambarPath,
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'aktivitas' => 'create',
                'deskripsi' => 'Menambahkan barang ' . $barang->nama_barang,
            ]);
        });

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barangs.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        // 1. Validasi
        $request->validate(
            [
                'nama_barang' => 'required|max:255',
                'harga' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nama_barang.required' => 'Nama barang wajib diisi.',
                'nama_barang.max' => 'Nama barang maksimal 255 karakter.',
                'harga.required' => 'Harga wajib diisi.',
                'harga.numeric' => 'Harga harus berupa angka.',
                'harga.min' => 'Harga tidak boleh kurang dari 0.',
                'stok.required' => 'Stok wajib diisi.',
                'stok.integer' => 'Stok harus berupa angka bulat.',
                'stok.min' => 'Stok tidak boleh kurang dari 0.',
                'gambar.image' => 'File harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            ]
        );

        // 2. Simpan nilai gambar LAMA sebelum apa pun berubah
        $gambarLama = $barang->gambar;
        $namaLama = $barang->nama_barang; // simpan nama LAMA sebelum di-update (fix Temuan B)

        // 3. Siapkan data update
        $data = [
            'nama_barang' => $request->nama_barang,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ];

        // 4. Kalau ada gambar baru, simpan dulu (belum hapus yang lama)
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        DB::transaction(function () use ($barang, $data, $namaLama) {
            // 5. Update data barang ke database
            $barang->update($data);

            // Susun deskripsi sesuai perubahan
            $deskripsi = $namaLama !== $barang->nama_barang
                ? "Mengubah barang {$namaLama} menjadi {$barang->nama_barang}"
                : "Mengubah barang {$namaLama}";

            if (isset($data['gambar'])) {
                $deskripsi .= ' (gambar diperbarui)';
            }

            // 6. Catat Activity Log
            ActivityLog::create([
                'user_id' => Auth::id(),
                'aktivitas' => 'update',
                'deskripsi' => $deskripsi,
            ]);
        });

        // 7. Baru hapus gambar lama, SETELAH update berhasil
        if ($request->hasFile('gambar') && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        // 8. Kembali ke halaman barang
        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        // 1. Simpan data yang dibutuhkan sebelum dihapus
        $namaBarang = $barang->nama_barang;
        $gambarPath = $barang->gambar;

        DB::transaction(function () use ($barang, $namaBarang) {

            // 2. Hapus data dari database
            $barang->delete();

            // 4. Catat Activity Log
            ActivityLog::create([
                'user_id' => Auth::id(),
                'aktivitas' => 'delete',
                'deskripsi' => 'Menghapus barang ' . $namaBarang,
            ]);
        });

        // 3. Hapus file gambar dari storage jika ada
        if ($gambarPath) {
            Storage::disk('public')->delete($gambarPath);
        }

        // 5. Redirect
        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
