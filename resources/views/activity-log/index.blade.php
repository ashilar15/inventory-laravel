@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h2 class="fw-bold mb-0">
            <i class="bi bi-clock-history"></i>
            Activity Log
        </h2>

        <small class="text-muted">
            Riwayat aktivitas pengguna di aplikasi
        </small>
    </div>

</div>

<hr>
{{-- Form Filter Activity Log --}}
<form action="{{ route('activity-log.index') }}" method="GET" class="mb-4">
    <div class="row g-2 align-items-end">
        
        {{-- Filter User --}}
        <div class="col-md-3">
            <label class="form-label small fw-bold">Filter User</label>
            <select name="user_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua User</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Aktivitas --}}
        <div class="col-md-3">
            <label class="form-label small fw-bold">Jenis Aktivitas</label>
            <select name="aktivitas" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Aktivitas</option>
                <option value="create" {{ request('aktivitas') == 'create' ? 'selected' : '' }}>Create (Tambah)</option>
                <option value="update" {{ request('aktivitas') == 'update' ? 'selected' : '' }}>Update (Edit)</option>
                <option value="delete" {{ request('aktivitas') == 'delete' ? 'selected' : '' }}>Delete (Hapus)</option>
                <option value="login" {{ request('aktivitas') == 'login' ? 'selected' : '' }}>Login</option>
                <option value="logout" {{ request('aktivitas') == 'logout' ? 'selected' : '' }}>Logout</option>
            </select>
        </div>

        {{-- Filter Tanggal --}}
        <div class="col-md-3">
            <label class="form-label small fw-bold">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ request('date') }}" onchange="this.form.submit()">
        </div>

        {{-- Tombol Reset --}}
        <div class="col-md-3">
            <a href="{{ route('activity-log.index') }}" class="btn btn-secondary w-100">
                <i class="bi bi-arrow-clockwise"></i> Reset Filter
            </a>
        </div>

    </div>
</form>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Deskripsi</th>
                <th>Waktu</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($logs as $log)

                <tr>
                    <td>{{ $logs->firstItem() + $loop->index }}</td>

                    <td>
                        {{ $log->user->name ?? 'User Terhapus' }}
                    </td>

                    <td>
                        <span
                            class="badge
                            @if($log->aktivitas == 'create')
                                bg-success
                            @elseif($log->aktivitas == 'update')
                                bg-warning text-dark
                            @elseif($log->aktivitas == 'delete')
                                bg-danger
                            @elseif($log->aktivitas == 'login')
                                bg-primary
                            @elseif($log->aktivitas == 'logout')
                                bg-secondary
                            @else
                                bg-dark
                            @endif">

                            {{ ucfirst($log->aktivitas) }}

                        </span>
                    </td>

                    <td>{{ $log->deskripsi }}</td>

                    <td>{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center py-5">

                        <i class="bi bi-inbox display-1 text-secondary"></i>

                        <h5 class="mt-3">
                            Belum Ada Aktivitas
                        </h5>

                        <p class="text-muted">
                            Riwayat aktivitas akan muncul di sini.
                        </p>

                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-3">
    {{ $logs->links() }}
</div>

@endsection