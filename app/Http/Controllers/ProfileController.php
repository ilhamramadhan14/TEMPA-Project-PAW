<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $pengguna = Auth::user();

        $daftarKeterampilan = [
            'Machine Learning', 'Computer Vision', 'PyTorch', 'TensorFlow',
            'OpenCV', 'YOLOv8', 'FastAPI', 'Python', 'UI/UX Design',
            'Flutter', 'Pitching', 'Penulisan Ilmiah', 'Fullstack Dev',
            'Backend Developer', 'Frontend Developer', 'Data Science',
            'Business Analyst', 'Desain Grafis',
        ];

        $daftarMinat = [
            'Kompetisi Teknologi',
            'Kompetisi Bisnis',
            'Lomba Karya Tulis',
            'Desain',
        ];

        $lamaranAktif = $pengguna->applications()->whereIn('status', ['pending', 'accepted'])->count();
        $timDiikuti = $pengguna->applications()->where('status', 'accepted')->count()
            + $pengguna->findings()->count();

        return view('profil.edit', compact(
            'pengguna',
            'daftarKeterampilan',
            'daftarMinat',
            'lamaranAktif',
            'timDiikuti'
        ));
    }

    public function update(Request $request)
    {
        $pengguna = Auth::user();

        $tervalidasi = $request->validate([
            'name' => 'required|string|max:255',
            'program_studi' => 'nullable|string|max:120',
            'angkatan' => 'nullable|string|max:10',
            'bio' => 'nullable|string|max:500',
            'keterampilan' => 'nullable|array',
            'keterampilan.*' => 'string|max:80',
            'minat_kompetisi' => 'nullable|array',
            'minat_kompetisi.*' => 'string|max:80',
            'portofolio_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'portofolio_url.url' => 'Format alamat portofolio harus berupa tautan valid (diawali https://).',
            'github_url.url' => 'Format alamat GitHub harus berupa tautan valid (diawali https://).',
        ]);

        $pengguna->update([
            'name' => $tervalidasi['name'],
            'program_studi' => $tervalidasi['program_studi'] ?? null,
            'angkatan' => $tervalidasi['angkatan'] ?? null,
            'bio' => $tervalidasi['bio'] ?? null,
            'keterampilan' => $tervalidasi['keterampilan'] ?? [],
            'minat_kompetisi' => $tervalidasi['minat_kompetisi'] ?? [],
            'portofolio_url' => $tervalidasi['portofolio_url'] ?? null,
            'github_url' => $tervalidasi['github_url'] ?? null,
        ]);

        return redirect()->route('profil.edit')
            ->with('success', 'Profil keahlian berhasil diperbarui dan tersinkronisasi dengan Skill-Gap Analyzer.');
    }
}