<x-guest-layout>
    <x-slot:judul>Verifikasi email</x-slot>

    <h1 class="h2 mb-1">Verifikasi email</h1>
    <p class="text-secondary mb-4">
        Buka tautan yang kami kirim ke email Anda. Belum menerimanya? Kirim ulang di bawah ini.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success" role="status">Tautan verifikasi baru sudah dikirim.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary w-100">Kirim ulang email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="text-center mt-3">
        @csrf
        <button type="submit" class="btn btn-link">Keluar</button>
    </form>
</x-guest-layout>
