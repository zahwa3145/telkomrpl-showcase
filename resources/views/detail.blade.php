@extends('layout')

@section('content')
<a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">← Kembali ke Galeri</a>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-7 bg-dark d-flex align-items-center justify-content-center">
            <img src="{{ str_starts_with($project->gambar, 'data:image') ? $project->gambar : asset('storage/' . $project->gambar) }}" class="img-fluid w-100" style="max-height: 480px; object-fit: cover;" alt="{{ $project->judul }}">
        </div>
        <div class="col-md-5 p-4 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex gap-2 mb-2">
                    <span class="badge bg-danger">{{ $project->kategori }}</span>
                    @if($project->is_featured)
                        <span class="badge bg-warning text-dark">⭐ Telkom Best Project</span>
                    @endif
                </div>
                <h2 class="fw-bold mb-1">{{ $project->judul }}</h2>
                <p class="text-muted mb-3">
                    Dibuat oleh <strong>{{ $project->user->name }}</strong>
                    @if($project->user->role === 'guru')
                        (Guru RPL)
                    @else
                        ({{ $project->user->kelas }} • NIS: {{ $project->user->nis }})
                    @endif
                    @if($project->user->siap_pkl)
                        <span class="badge bg-success ms-1">Siap PKL / Hire Me</span>
                    @endif
                </p>
                <hr>
                <h6 class="fw-bold">Deskripsi Aplikasi:</h6>
                <p class="text-secondary" style="white-space: pre-line;">{{ $project->deskripsi }}</p>
                
                <h6 class="fw-bold mt-3">Teknologi yang Digunakan:</h6>
                <p class="text-dark fw-semibold">{{ $project->tech_stack }}</p>

                @if($project->catatan_guru)
                    <div class="mt-3 p-3" style="background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px;">
                        <small class="fw-bold text-dark d-block">💬 Catatan Evaluasi Guru:</small>
                        <span class="small" style="color: #78350f;">{{ $project->catatan_guru }}</span>
                    </div>
                @endif
            </div>

            <div class="d-grid gap-2 mt-4">
                @if($project->link_demo)
                    <a href="{{ $project->link_demo }}" target="_blank" class="btn btn-telkom fw-semibold">🌐 Buka Live Demo</a>
                @endif
                @if($project->link_github)
                    <a href="{{ $project->link_github }}" target="_blank" class="btn btn-dark fw-semibold">💻 Lihat Source Code (GitHub)</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
