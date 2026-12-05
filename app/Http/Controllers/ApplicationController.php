<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Finding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request,$id)
    {
        $finding = Finding::findOrFail($id);

        if ($finding->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak dapat melamar pada lowongan yang kamu buat sendiri.');
        }

        $sudahMelamar = Application::where('finding_id',$finding->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($sudahMelamar) {
            return back()->with('error', 'Kamu sudah mengajukan diri pada tim ini sebelumnya.');
        }

        $tervalidasi =$request->validate([
            'role_dilamar' => 'required|string|max:100',
            'pesan_motivasi' => 'required|string|min:15|max:1000',
            'portofolio_link' => 'nullable|url|max:255',
        ], [
            'role_dilamar.required' => 'Pilih peran yang ingin dilamar.',
            'pesan_motivasi.required' => 'Pesan motivasi wajib diisi.',
            'pesan_motivasi.min' => 'Pesan motivasi minimal 15 karakter.',
            'portofolio_link.url' => 'Tautan portofolio harus berupa URL yang valid.',
        ]);

        Application::create([
            'finding_id' => $finding->id,
            'user_id' => Auth::id(),
            'role_dilamar' => $tervalidasi['role_dilamar'],
            'pesan_motivasi' => $tervalidasi['pesan_motivasi'],
            'portofolio_link' => $tervalidasi['portofolio_link'] ?? Auth::user()->portofolio_url,
            'status' => 'pending',
        ]);

        return redirect()->route('findings.show', $finding->id)
            ->with('success', 'Pengajuan bergabung berhasil dikirim! Pantau statusnya di Dashboard Tim.');
    }

    public function dashboard(Request $request)
    {
        $pengguna = Auth::user();
        $tabAktif =$request->query('tab', 'lamaran');

        //Lamaran yang dikirim pengguna ke tim lain
        $lamaranSaya = Application::with(['finding.user'])
            ->where('user_id', $pengguna->id)
            ->latest()
            ->get();

        //Lowongan tim yang dibuat oleh pengguna (sebagai Ketua Tim)
        $timSaya = Finding::with(['applications.user'])
            ->where('user_id', $pengguna->id)
            ->latest()
            ->get();

        //Rekomendasi lowongan berdasarkan kecocokan skill profil pengguna (Skill-Gap Analyzer)
        $skillPengguna = collect($pengguna->keterampilan ?? [])
            ->map(fn($s) => strtolower(trim($s)))
            ->toArray();

        $rekomendasi = Finding::with('user')
            ->where('user_id', '!=', $pengguna->id)
            ->where('status', 'published')
            ->get()
            ->map(function ($finding) use ($skillPengguna) {
                $keterampilanTim = collect($finding->keterampilan ?? []);
                $dibutuhkan =$keterampilanTim->where('status', 'Dibutuhkan');

                if ($dibutuhkan->isEmpty()) {
                    $dibutuhkan =$keterampilanTim;
                }

                $totalPeran = max(1, $dibutuhkan->count());$cocok = 0;

                foreach ($dibutuhkan as$item) {
                    $namaRole = strtolower(trim($item['nama'] ?? ''));
                    foreach ($skillPengguna as$skill) {
                        if ($skill !== '' && (str_contains($namaRole, $skill) || str_contains($skill, $namaRole))) {$cocok++;
                            break;
                        }
                    }
                }

                $finding->skor_kecocokan = count($skillPengguna) > 0
                    ? (int) round(($cocok / $totalPeran) * 100)
                    : 0;

                return $finding;
            })
            ->sortByDesc('skor_kecocokan')
            ->values();

        //Ringkasan statistik
        $totalLamaranAktif =$lamaranSaya->whereIn('status', ['pending', 'accepted'])->count();
        $totalDiterima =$lamaranSaya->where('status', 'accepted')->count();
        $totalPelamarMasuk =$timSaya->sum(fn($t) =>$t->applications->where('status', 'pending')->count());

        return view('dashboard.tim', compact(
            'pengguna',
            'tabAktif',
            'lamaranSaya',
            'timSaya',
            'rekomendasi',
            'totalLamaranAktif',
            'totalDiterima',
            'totalPelamarMasuk'
        ));
    }

    public function updateStatus(Request $request,$id)
    {
        $application = Application::with('finding')->findOrFail($id);

        if ($application->finding->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk memproses lamaran ini.');
        }

        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $statusSebelumnya =$application->status;
        $application->update(['status' =>$request->status]);

        $finding =$application->finding;

        //Jika baru diterima, perbarui kuota anggota terkumpul & tandai role terpenuhi
        if ($request->status === 'accepted' && $statusSebelumnya !== 'accepted') {$finding->anggota_terkumpul = min($finding->anggota_dibutuhkan,$finding->anggota_terkumpul + 1);

            $keterampilan =$finding->keterampilan ?? [];
            foreach ($keterampilan as &$role) {
                if (strcasecmp($role['nama'] ?? '',$application->role_dilamar) === 0 && ($role['status'] ?? '') === 'Dibutuhkan') {$role['status'] = 'Terpenuhi';
                    break;
                }
            }
            unset($role);
            $finding->keterampilan =$keterampilan;
            $finding->save();
        }

        $pesan =$request->status === 'accepted'
            ? "Pelamar {$application->user->name} diterima dan formasi tim diperbarui."
            : "Pengajuan dari {$application->user->name} telah ditolak.";

        return back()->with('success', $pesan);
    }
}