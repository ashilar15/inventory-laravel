@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2>
            <i class="bi bi-box-seam"></i>
            Detail Barang
        </h2>

        <p class="text-muted mb-0">
            Informasi lengkap barang
        </p>
    </div>

    <div class="d-flex gap-2">

        @if(auth()->user()->role === 'admin')

            <a href="{{ route('barang.edit', $barang->id) }}"
                class="btn btn-warning">

                <i class="bi bi-pencil-square"></i>
                Edit

            </a>

        @endif

        <a href="{{ route('barang.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header bg-dark text-white">
        <i class="bi bi-info-circle"></i>
        Informasi Barang
    </div>

    <div class="card-body">
        {{-- TAMPILAN GAMBAR --}}
        <div class="text-center mb-4">
            @if($barang->gambar)
                <img src="{{ asset('storage/' . $barang->gambar) }}" 
                     alt="{{ $barang->nama_barang }}" 
                     class="img-fluid rounded shadow-sm" 
                     style="max-height: 300px;">
            @else
                <div class="bg-light p-5 rounded border d-inline-block">
                    <i class="bi bi-image display-1 text-muted"></i>
                    <p class="text-muted mt-2 mb-0">Tidak ada gambar</p>
                </div>
            @endif
        </div>
        {{-- AKHIR TAMPILAN GAMBAR --}}

        <div class="row mb-3">

            <div class="col-md-3 fw-bold">
                Nama Barang
            </div>

            <div class="col-md-9">
                {{ $barang->nama_barang }}
            </div>

        </div>

        <div class="row mb-3">

            <div class="col-md-3 fw-bold">
                Harga
            </div>

            <div class="col-md-9">
                Rp {{ number_format($barang->harga, 0, ',', '.') }}
            </div>

        </div>

        <div class="row mb-3">

            <div class="col-md-3 fw-bold">
                Stok
            </div>

            <div class="col-md-9">

                @if($barang->stok == 0)

                    <span class="badge bg-danger">
                        {{ $barang->stok }} - Barang Habis
                    </span>

                @elseif($barang->stok <= 10)

                    <span class="badge bg-warning text-dark">
                        {{ $barang->stok }} - Stok Menipis
                    </span>

                @else

                    <span class="badge bg-success">
                        {{ $barang->stok }} - Stok Aman
                    </span>

                @endif
            </div>

        </div>

        <hr>

        <div class="row mb-3">

            <div class="col-md-3 fw-bold">
                Dibuat
            </div>

            <div class="col-md-9">
                {{ $barang->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
            </div>

        </div>

        <div class="row">

            <div class="col-md-3 fw-bold">
                Terakhir Diubah
            </div>

            <div class="col-md-9">
                {{ $barang->updated_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
            </div>

        </div>

    </div>

</div>

@endsection