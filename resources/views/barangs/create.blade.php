@extends('layouts.master')

@section('content')

<h2 class="mb-4">
    Tambah Barang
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

<form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="mb-3">
        <label class="form-label">
            Nama Barang
        </label>

        <input
            type="text"
            name="nama_barang"
            class="form-control @error('nama_barang') is-invalid @enderror"
            value="{{ old('nama_barang') }}"
            required>

        @error('nama_barang')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
        @enderror
        
    </div>

    <div class="mb-3">
        <label class="form-label">
            Harga
        </label>
        <input
            type="number"
            name="harga"
            class="form-control @error('harga') is-invalid @enderror"
            value="{{ old('harga') }}"
            required>

        @error('harga')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">
        <label class="form-label">
            Stok
        </label>
        <input
            type="number"
            name="stok"
            class="form-control @error('stok') is-invalid @enderror"
            value="{{ old('stok') }}"
            required>

        @error('stok')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">
        <label class="form-label">
            Gambar Barang
        </label>
        
        <input 
            type="file" 
            name="gambar" 
            class="form-control @error('gambar') is-invalid @enderror" 
            accept="image/*">
        
        @error('gambar')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <small class="text-muted">
            Format: JPG, PNG. Maksimal 2MB.
        </small>
    </div>

    <div class="d-flex gap-2">

        <button class="btn btn-primary">
            <i class="bi bi-check-circle"></i>
            Simpan
        </button>

        <a href="{{ route('barang.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>
</form>
@endsection