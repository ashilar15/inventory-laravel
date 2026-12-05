<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();

        $totalStok = Barang::sum('stok');

        $totalNilai = Barang::sum(DB::raw('harga * stok'));

        $stokMenipis = Barang::whereBetween('stok', [1, 10])->count();

        $barangHabis = Barang::where('stok', 0)->count();

        // Grafik stok (yang sudah ada)
        $labels = Barang::pluck('nama_barang');
        $stok = Barang::pluck('stok');

        // Barang termahal
        $barangTermahal = Barang::orderByDesc('harga')
            ->take(5)
            ->get();

        // Semua barang
        $inventaris = Barang::all();

        return view('dashboard', compact(
            'totalBarang',
            'totalStok',
            'totalNilai',
            'stokMenipis',
            'barangHabis',
            'labels',
            'stok',
            'barangTermahal',
            'inventaris'
        ));
    }
}
