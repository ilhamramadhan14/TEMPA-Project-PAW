<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $pengguna = Auth::user();

        $daftarKeterampilan = config('tempa.keterampilan');
        $daftarMinat = config('tempa.kategori');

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
            // Kolom users.angkatan bertipe YEAR, jadi harus tepat 4 digit.
            'angkatan' => 'nullable|digits:4',
            'bio' => 'nullable|string|max:500',
            'keterampilan' => 'nullable|array',
            'keterampilan.*' => ['string', 'max:80', Rule::in(config('tempa.keterampilan'))],
            'minat_kompetisi' => 'nullable|array',
            'minat_kompetisi.*' => ['string', 'max:80', Rule::in(config('tempa.kategori'))],
            'portofolio_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'angkatan.digits' => 'Angkatan harus berupa 4 digit tahun (contoh: 2025).',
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
