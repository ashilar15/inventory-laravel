@extends('layouts.master')

@section('content')

<h2 class="mb-4">
    Edit Barang
</h2>

@if ($errors->any())

<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>

@endif

<hr>

<form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">
            Barang
        </label>
        <input
            type="text"
            name="nama_barang"
            class="form-control"
            value="{{ old('nama_barang', $barang->nama_barang) }}"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">
            Harga
        </label>
        <input
            type="number"
            name="harga"
            class="form-control"
            value="{{ old('harga', $barang->harga) }}"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">
            Stok
        </label>
        <input
            type="number"
            name="stok"
            class="form-control"
            value="{{ old('stok', $barang->stok) }}"
            required>
    </div>

    <!-- TAMBAHAN BARU DI SINI -->
    <div class="mb-3">
        <label class="form-label">
            Gambar Barang
        </label>
        
        @if($barang->gambar)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $barang->gambar) }}" 
                 alt="{{ $barang->nama_barang }}" 
                 class="img-thumbnail" 
                 style="max-width: 200px; max-height: 200px;">
            <p class="text-muted small mt-1">Gambar saat ini</p>
        </div>
        @endif
        
        <input
            type="file"
            name="gambar"
            class="form-control"
            accept="image/*">
        <small class="text-muted">
            Kosongkan jika tidak ingin mengubah gambar
        </small>
    </div>
    <!-- AKHIR TAMBAHAN -->

    <div class="d-flex gap-2">

        <button class="btn btn-success">

            <i class="bi bi-save"></i>
            Update

        </button>

        <a href="{{ route('barang.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>

</form>
@endsection