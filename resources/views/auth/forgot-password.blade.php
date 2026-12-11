<x-guest-layout>
    <x-slot:judul>Lupa password</x-slot>

    <h1 class="h2 mb-1">Lupa password</h1>
    <p class="text-secondary mb-4">Masukkan email akun Anda untuk menerima tautan pembuatan password baru.</p>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Kirim tautan</button>
    </form>

    <p class="text-center mt-4 mb-0">
        <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>
