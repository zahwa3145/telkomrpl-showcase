@extends('layout')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h4 class="fw-bold text-center mb-1">Login TelkomRPL</h4>
            <p class="text-muted text-center small mb-4">Masuk untuk mengelola portofolio karyamu</p>

            @if($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-telkom w-100 fw-semibold">Masuk</button>
            </form>
            <p class="text-center small mt-3 mb-0">Belum punya akun siswa? <a href="{{ route('register') }}" class="text-danger fw-semibold">Daftar di sini</a></p>
        </div>
    </div>
</div>
@endsection