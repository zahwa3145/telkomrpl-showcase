@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Halo, {{ Auth::user()->name }} 👋</h3>
        <small class="text-muted">Role: <strong class="text-uppercase text-danger">{{ Auth::user()->role }}</strong> | Kelas: {{ Auth::user()->kelas ?? '-' }}</small>
    </div>

    @if(Auth::user()->role === 'siswa')
    <form action="{{ route('toggle.pkl') }}" method="POST">
        @csrf
        <button class="btn {{ Auth::user()->siap_pkl ? 'btn-success' : 'btn-outline-secondary' }} btn-sm fw-semibold">
            {{ Auth::user()->siap_pkl ? '✅ Status: Siap PKL (Aktif)' : '⚪ Tandai Siap PKL' }}
        </button>
    </form>
    @endif
</div>

<!-- Kartu Statistik Ringkas & Kelola Akun Guru (Khusus Guru) -->
@if(Auth::user()->role === 'guru')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-4" style="border-left: 5px solid #dc2626;">
            <small class="text-muted fw-bold text-uppercase">Total Siswa Terdaftar</small>
            <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_siswa'] }} <span class="small fw-normal text-muted">Siswa</span></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4" style="border-left: 5px solid #1f2937;">
            <small class="text-muted fw-bold text-uppercase">Total Karya Terkumpul</small>
            <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_karya'] }} <span class="small fw-normal text-muted">Proyek</span></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4" style="border-left: 5px solid #16a34a;">
            <small class="text-muted fw-bold text-uppercase">Siswa Siap PKL</small>
            <h2 class="fw-bold mb-0 mt-1 text-success">{{ $stats['siap_pkl'] }} <span class="small fw-normal text-muted">Siswa</span></h2>
        </div>
    </div>
</div>

<!-- Form Tambah Akun Guru Baru -->
<div class="card p-4 mb-4" style="border-top: 4px solid #1f2937;">
    <h5 class="fw-bold mb-2">👩‍🏫 Tambah Akun Guru Baru</h5>
    <p class="small text-muted mb-3">Buat akun khusus untuk rekan guru produktif RPL agar dapat melakukan kurasi, memberi feedback, dan mengelola karya siswa.</p>
    <form action="{{ route('guru.store') }}" method="POST" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Nama Lengkap Guru</label>
            <input type="text" name="name" class="form-control" placeholder="Contoh: Pak Budi Santoso, S.Kom" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Email Guru</label>
            <input type="email" name="email" class="form-control" placeholder="budi@smktelkom.sch.id" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Password Awal</label>
            <input type="text" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100 fw-semibold">+ Buat Akun</button>
        </div>
    </form>
</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Form Upload Karya -->
    <div class="col-md-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">📤 Unggah Karya Baru</h5>
            <form action="{{ route('project.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Judul Aplikasi / Proyek</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Sistem Kasir Kantin Telkom" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Web App">Web App</option>
                        <option value="Mobile App">Mobile App</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="Game / Desktop">Game / Desktop</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Tech Stack</label>
                    <input type="text" name="tech_stack" class="form-control" placeholder="Contoh: Laravel 13, MySQL, Bootstrap" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Screenshot Tampilan (JPG/PNG, Max 2MB)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Deskripsi Singkat & Fitur</label>
                    <textarea name="deskripsi" rows="3" class="form-control" placeholder="Jelaskan kegunaan aplikasi ini..." required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Link GitHub (Opsional)</label>
                    <input type="url" name="link_github" class="form-control" placeholder="https://github.com">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Link Live Demo (Opsional)</label>
                    <input type="url" name="link_demo" class="form-control" placeholder="https://aplikasi-kamu.com">
                </div>
                <button type="submit" class="btn btn-telkom w-100 fw-semibold">Publikasikan Karya</button>
            </form>
        </div>
    </div>

    <!-- Daftar Karya -->
    <div class="col-md-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">
                {{ Auth::user()->role === 'guru' ? '📋 Semua Karya Siswa (Kurasi & Feedback Guru)' : '📁 Daftar Karya Saya' }}
            </h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Karya & Catatan Guru</th>
                            <th>Pembuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $p)
                        <tr>
                            <td>
                                <strong>{{ $p->judul }}</strong><br>
                                <small class="text-muted">{{ $p->kategori }}</small>
                                @if($p->is_featured)
                                    <span class="badge bg-warning text-dark">⭐ Pilihan Guru</span>
                                @endif

                                @if(Auth::user()->role === 'guru')
                                    <form action="{{ route('project.feedback', $p) }}" method="POST" class="mt-2 d-flex gap-1">
                                        @csrf
                                        <input type="text" name="catatan_guru" value="{{ $p->catatan_guru }}" class="form-control" style="padding: 5px 8px; font-size: 0.8rem;" placeholder="Tulis feedback / nilai...">
                                        <button class="btn btn-dark btn-sm">Simpan</button>
                                    </form>
                                @elseif($p->catatan_guru)
                                    <div class="mt-1 small" style="background: #fef3c7; color: #92400e; padding: 6px 10px; border-radius: 6px;">
                                        💬 <strong>Feedback Guru:</strong> {{ $p->catatan_guru }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <small>{{ $p->user->name }}<br>({{ $p->user->kelas ?? 'Guru' }})</small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @if(Auth::user()->role === 'guru')
                                    <form action="{{ route('project.feature', $p) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-warning btn-sm" title="Tandai Karya Terbaik">⭐</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('project.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus karya ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data karya.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
