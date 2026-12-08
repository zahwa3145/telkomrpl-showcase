@extends('layout')

@section('content')
<div class="p-5 mb-4 bg-dark text-white rounded-4 shadow-sm" style="background: linear-gradient(135deg, #18181b 60%, #991b1b 100%);">
    <div class="col-lg-8">
        <span class="badge bg-danger mb-2">JURUSAN REKAYASA PERANGKAT LUNAK</span>
        <h1 class="display-5 fw-bold">Etalase Karya & Portofolio Siswa Telkom</h1>
        <p class="lead text-light opacity-75">Temukan inovasi aplikasi web, mobile, dan desain UI/UX buatan siswa SMK Telkom yang siap terjun ke dunia industri & PKL.</p>
    </div>
</div>

<!-- Filter & Pencarian -->
<form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari judul aplikasi atau tech stack (misal: Laravel)...">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            <option value="Web App" {{ request('kategori') == 'Web App' ? 'selected' : '' }}>Web App</option>
            <option value="Mobile App" {{ request('kategori') == 'Mobile App' ? 'selected' : '' }}>Mobile App</option>
            <option value="UI/UX Design" {{ request('kategori') == 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
            <option value="Game / Desktop" {{ request('kategori') == 'Game / Desktop' ? 'selected' : '' }}>Game / Desktop</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-telkom w-100 fw-semibold">Filter Karya</button>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<!-- Daftar Kartu Proyek -->
<div class="row g-4">
    @forelse($projects as $project)
    <div class="col-md-4">
        <div class="card card-project h-100 shadow-sm">
            <div class="position-relative">
                <img src="{{ str_starts_with($project->gambar, 'data:image') ? $project->gambar : asset('storage/' . $project->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $project->judul }}">
                @if($project->is_featured)
                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 shadow">⭐ Pilihan Guru</span>
                @endif
            </div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-danger-subtle text-danger">{{ $project->kategori }}</span>
                    @if($project->user->siap_pkl)
                        <span class="badge bg-success-subtle text-success">✅ Siap PKL</span>
                    @endif
                </div>
                <h5 class="card-title fw-bold">{{ $project->judul }}</h5>
                <p class="text-muted small mb-2">Oleh: <strong>{{ $project->user->name }}</strong> ({{ $project->user->kelas ?? 'Guru' }})</p>
                <p class="card-text text-secondary small flex-grow-1">{{ Str::limit($project->deskripsi, 90) }}</p>
                <div class="mb-3">
                    <small class="text-dark fw-semibold">Tech: {{ $project->tech_stack }}</small>
                </div>
                <a href="{{ route('project.show', $project) }}" class="btn btn-outline-danger btn-sm w-100 fw-semibold">Lihat Detail Karya</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <h5 class="text-muted">Belum ada proyek yang diunggah.</h5>
        <p class="text-secondary">Jadilah siswa pertama yang memamerkan karyamu!</p>
    </div>
    @endforelse
</div>
@endsection
