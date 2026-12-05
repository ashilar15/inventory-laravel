<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportPdfController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';
        $status = $request->status;

        $barangs = Barang::query();

        if ($search) {
            $barangs->where('nama_barang', 'like', "%{$search}%");
        }

        if ($status === 'aman') {
            $barangs->where('stok', '>', 10);
        }

        if ($status === 'menipis') {
            $barangs->whereBetween('stok', [1, 10]);
        }

        if ($status === 'habis') {
            $barangs->where('stok', 0);
        }

        $barangs = $barangs->orderBy($sort, $direction)->get();

        $pdf = Pdf::loadView('barangs.pdf', compact('barangs'));

        return $pdf->download('Data_Barang.pdf');
    }
}
