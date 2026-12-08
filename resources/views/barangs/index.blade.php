@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <div>

        <h2 class="fw-bold mb-0">
            <i class="bi bi-box-seam"></i>
            Data Barang
        </h2>

        <small class="text-muted">
            Kelola seluruh inventaris barang
        </small>

    </div>

</div>

<hr>

<form action="{{ route('barang.index') }}" method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari Barang..."
                value="{{ request('search') }}">
        </div>
        <div class="col-auto">
            <button
                type="submit"
                class="btn btn-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <a href="{{ route('barang.index') }}"
                class="btn btn-secondary">
                <i class="bi bi-arrow-clockwise"></i>
                Reset
            </a>

            <select name="status"
                    class="form-select d-inline-block ms-2"
                    style="width:220px"
                    onchange="this.form.submit()">

                <option value="">Semua Barang</option>

                <option value="aman"
                    {{ request('status') == 'aman' ? 'selected' : '' }}>
                    Stok Aman
                </option>

                <option value="menipis"
                    {{ request('status') == 'menipis' ? 'selected' : '' }}>
                    Stok Menipis
                </option>

                <option value="habis"
                    {{ request('status') == 'habis' ? 'selected' : '' }}>
                    Barang Habis
                </option>
                
            </select>

        </div>
    </div>
</form>

@if(auth()->user()->role === 'admin')
    <div class="d-flex gap-2 mb-3">
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Barang
        </a>

        <a href="{{ route('barang.pdf', request()->query()) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i>
        Export PDF
        </a>
    </div>
@endif

<div class="table-responsive">

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>

            <th>
                No
            </th>
            <th>
                Gambar
            </th>
            <th>
                <a href="{{ route('barang.index', array_merge(request()->query(), [
                    'sort' => 'nama_barang',
                    'direction' => ($sort == 'nama_barang' && $direction == 'asc') ? 'desc' : 'asc'
                ])) }}"
                class="text-white text-decoration-none d-flex align-items-center gap-1">

                    Nama Barang

                    @if($sort == 'nama_barang')

                        @if($direction == 'asc')
                            <i class="bi bi-sort-alpha-down"></i>
                    @else
                        <i class="bi bi-sort-alpha-up"></i>
                    @endif
                
                @else
                    <i class="bi bi-arrow-down-up"></i>
                @endif
                </a>
            </th>

            <th>
                <a href="{{ route('barang.index', array_merge(request()->query(), [
                    'sort' => 'harga',
                    'direction' => ($sort == 'harga' && $direction == 'asc') ? 'desc' : 'asc'
                ])) }}"
                class="text-white text-decoration-none d-flex align-items-center gap-1">

                    Harga

                    @if($sort == 'harga')

                        @if($direction == 'asc')
                            <i class="bi bi-sort-numeric-down ms-1"></i>
                        @else
                            <i class="bi bi-sort-numeric-up ms-1"></i>
                        @endif
                    @else
                        <i class="bi bi-arrow-down-up ms-1"></i>
                    @endif
                </a>
            </th>

            <th>
                <a href="{{ route('barang.index', array_merge(request()->query(), [
                    'sort' => 'stok',
                    'direction' => ($sort == 'stok' && $direction == 'asc') ? 'desc' : 'asc'
                ])) }}"
                class="text-white text-decoration-none d-flex align-items-center gap-1">

                    Stok

                    @if($sort == 'stok')
                        
                        @if($direction == 'asc')
                            <i class="bi bi-sort-numeric-down ms-1"></i>
                        @else
                            <i class="bi bi-sort-numeric-up ms-1"></i>
                        @endif

                    @else
                        <i class="bi bi-arrow-down-up ms-1"></i>
                    @endif
                </a>
            </th>
            
            <th>
                Aksi
            </th>

        </tr>

    </thead>

    <tbody>

        @forelse ($barangs as $barang)

        <tr>
            <td>{{ $barangs->firstItem() + $loop->index }}</td>
            
            <td class="text-center">
                @if($barang->gambar)
                    <img src="{{ asset('storage/' . $barang->gambar) }}" 
                         alt="{{ $barang->nama_barang }}" 
                         class="img-thumbnail" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                @else
                    <div class="d-flex justify-content-center align-items-center bg-light rounded border" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-image text-muted fs-4"></i>
                    </div>
                @endif
            </td>
            
            <td>{{ $barang->nama_barang }}</td>
            <td>
                Rp {{ number_format($barang->harga, 0, ',', '.') }}
            </td>

            <td style="width:260px">

                @php
                    $persen = min(($barang->stok / 30) * 100, 100);
                @endphp

                <div class="d-flex align-items-center">

                    <div class="progress flex-grow-1 me-2">

                        <div
                            class="progress-bar
                            @if($barang->stok == 0)
                                bg-danger
                            @elseif($barang->stok <= 10)
                                bg-warning
                            @else
                                bg-success
                            @endif"
                            style="width:{{ $persen }}%">
                        </div>

                    </div>

                    <span
                        class="badge
                        @if($barang->stok == 0)
                            bg-danger
                        @elseif($barang->stok <= 10)
                            bg-warning text-dark
                        @else
                            bg-success
                        @endif">

                        {{ $barang->stok }}

                    </span>

                </div>

                <div class="mt-1">

                    @if($barang->stok == 0)

                        <span class="badge bg-danger">
                            Barang Habis
                        </span>

                    @elseif($barang->stok <= 10)

                        <span class="badge bg-warning text-dark">
                            Stok Menipis
                        </span>

                    @else

                        <span class="badge bg-success">
                            Stok Aman
                        </span>

                    @endif

                 </div>

            </td>

            <td>

                @if(auth()->user()->role === 'admin')

                    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                        Edit
                    </a>

                    |

                    <form 
                        action="{{ route('barang.destroy', $barang->id) }}"
                        method="POST"
                        class="d-inline delete-form">

                        @csrf
                        @method('DELETE')

                        <button type="button"
                            class="btn btn-danger btn-sm btn-delete">

                            <i class="bi bi-trash"></i>
                            Hapus
                        </button>

                    </form>

                 @else

                     <a href="{{ route('barang.show', $barang->id) }}"
                       class="text-muted text-decoration-none">

                        <i class="bi bi-eye"></i>
                        Lihat

                    </a>
                    
                @endif
                
            </td>
        </tr>

        @empty

            <tr>
                <td colspan="6" class="text-center py-5">

                    <i class="bi bi-inbox display-1 text-secondary"></i>

                    <h5 class="mt-3">
                        Belum Ada Data Barang
                    </h5>

                    <p class="text-muted">
                        Silakan tambahkan barang terlebih dahulu.
                    </p>

                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('barang.create') }}"
                            class="btn btn-primary">

                            <i class="bi bi-plus-circle"></i>
                            Tambah Barang

                        </a>

                    @endif

                </td>
            </tr>

        @endforelse

    </tbody>
</table>

</div>

<br>

<strong>
    Total Data:
    {{ $barangs->total() }}
    Barang
</strong>

<div class="mt-3">
    {{ $barangs->links() }}
</div>

@endsection

@push('scripts')

<script>

    @if(session('success'))

        Swal.fire({

            icon:'success',

            title:'Berhasil',

            text:"{{ session('success') }}",

            timer:2000,

            showConfirmButton:false

        });

    @endif

    document.querySelectorAll('.btn-delete').forEach(button => {

        button.addEventListener('click', function () {

            const form = this.closest('form');

            Swal.fire({

                title: 'Hapus data?',

                text: 'Data yang dihapus tidak bisa dikembalikan!',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Ya, Hapus!',

                cancelButtonText: 'Batal'

            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });

    });

</script>

@endpush