<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('user')->orderByDesc('is_featured')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->cari . '%')
                  ->orWhere('tech_stack', 'like', '%' . $request->cari . '%');
            });
        }

        $projects = $query->get();
        return view('home', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('detail', compact('project'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        $projects = $user->role === 'guru' 
            ? Project::with('user')->latest()->get() 
            : $user->projects()->latest()->get();

        $stats = [
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_karya' => Project::count(),
            'siap_pkl'    => User::where('role', 'siswa')->where('siap_pkl', true)->count(),
        ];

        return view('dashboard', compact('projects', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'tech_stack' => 'required|string',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'link_github' => 'nullable|url',
            'link_demo' => 'nullable|url',
        ]);

        // Ubah gambar menjadi Base64 agar aman di server Vercel (serverless)
        $file = $request->file('gambar');
        $mimeType = $file->getMimeType();
        $base64Gambar = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));

        Project::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tech_stack' => $request->tech_stack,
            'deskripsi' => $request->deskripsi,
            'gambar' => $base64Gambar,
            'link_github' => $request->link_github,
            'link_demo' => $request->link_demo,
        ]);

        return back()->with('success', 'Karya berhasil diunggah ke TelkomRPL Showcase!');
    }

    public function toggleFeature(Project $project)
    {
        if (Auth::user()->role !== 'guru') abort(403);
        
        $project->is_featured = !$project->is_featured;
        $project->save();

        return back()->with('success', 'Status Pilihan Guru berhasil diubah!');
    }

    public function saveFeedback(Request $request, Project $project)
    {
        if (Auth::user()->role !== 'guru') abort(403);

        $request->validate(['catatan_guru' => 'nullable|string|max:500']);
        $project->catatan_guru = $request->catatan_guru;
        $project->save();

        return back()->with('success', 'Catatan / Feedback guru berhasil disimpan!');
    }

    public function destroy(Project $project)
    {
        if (Auth::id() !== $project->user_id && Auth::user()->role !== 'guru') {
            abort(403);
        }

        if (!str_starts_with($project->gambar, 'data:image')) {
            Storage::disk('public')->delete($project->gambar);
        }
        $project->delete();

        return back()->with('success', 'Karya berhasil dihapus.');
    }
}
