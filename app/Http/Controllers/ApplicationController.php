<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Finding;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function store(Request $request, $id)
    {
        $finding = Finding::findOrFail($id);

        if ($finding->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak dapat melamar pada lowongan yang kamu buat sendiri.');
        }

        // Draft belum dipublikasikan, jadi tidak boleh terlihat maupun dilamar orang lain.
        if ($finding->status === 'draft') {
            abort(404);
        }

        if (! $finding->masihBisaDilamar()) {
            return back()->with('error', 'Lowongan ini sudah ditutup, melewati tenggat, atau kuota anggotanya sudah penuh.');
        }

        $sudahMelamar = Application::where('finding_id', $finding->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($sudahMelamar) {
            return back()->with('error', 'Kamu sudah mengajukan diri pada tim ini sebelumnya.');
        }

        $tervalidasi = $request->validate([
            'role_dilamar' => ['required', 'string', 'max:100', Rule::in($finding->peranTerbuka())],
            'pesan_motivasi' => 'required|string|min:15|max:1000',
            'portofolio_link' => 'nullable|url|max:255',
        ], [
            'role_dilamar.required' => 'Pilih peran yang ingin dilamar.',
            'role_dilamar.in' => 'Peran yang dipilih tidak tersedia atau sudah terpenuhi.',
            'pesan_motivasi.required' => 'Pesan motivasi wajib diisi.',
            'pesan_motivasi.min' => 'Pesan motivasi minimal 15 karakter.',
            'portofolio_link.url' => 'Tautan portofolio harus berupa URL yang valid.',
        ]);

        try {
            Application::create([
                'finding_id' => $finding->id,
                'user_id' => Auth::id(),
                'role_dilamar' => $tervalidasi['role_dilamar'],
                'pesan_motivasi' => $tervalidasi['pesan_motivasi'],
                'portofolio_link' => $tervalidasi['portofolio_link'] ?? Auth::user()->portofolio_url,
                'status' => 'pending',
            ]);
        } catch (UniqueConstraintViolationException $e) {
            // Tombol kirim tertekan dua kali bersamaan.
            return back()->with('error', 'Kamu sudah mengajukan diri pada tim ini sebelumnya.');
        }

        return redirect()->route('findings.show', $finding->id)
            ->with('success', 'Pengajuan bergabung berhasil dikirim! Pantau statusnya di Dashboard Tim.');
    }

    public function dashboard(Request $request)
    {
        $pengguna = Auth::user();
        $tabAktif = $request->query('tab', 'lamaran');

        // Lamaran yang dikirim pengguna ke tim lain
        $lamaranSaya = Application::with(['finding.user'])
            ->where('user_id', $pengguna->id)
            ->latest()
            ->get();

        // Lowongan tim yang dibuat oleh pengguna (sebagai Ketua Tim)
        $timSaya = Finding::with(['applications.user'])
            ->where('user_id', $pengguna->id)
            ->latest()
            ->get();

        // Rekomendasi lowongan berdasarkan kecocokan skill profil pengguna (Skill-Gap Analyzer)
        $skillPengguna = $pengguna->keterampilan ?? [];

        $rekomendasi = Finding::with('user')
            ->where('user_id', '!=', $pengguna->id)
            ->where('status', 'published')
            ->get()
            ->filter(fn ($finding) => $finding->masihBisaDilamar())
            ->map(function ($finding) use ($skillPengguna) {
                $finding->skor_kecocokan = $finding->analisisKecocokan($skillPengguna)['skor'];

                return $finding;
            })
            ->sortByDesc('skor_kecocokan')
            ->values();

        // Ringkasan statistik
        $totalLamaranAktif = $lamaranSaya->whereIn('status', ['pending', 'accepted'])->count();
        $totalDiterima = $lamaranSaya->where('status', 'accepted')->count();
        $totalPelamarMasuk = $timSaya->sum(fn ($t) => $t->applications->where('status', 'pending')->count());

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

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $statusBaru = $request->input('status');
        $hasil = DB::transaction(function () use ($id, $statusBaru) {
            $application = Application::with('user')->lockForUpdate()->findOrFail($id);
            $finding = Finding::lockForUpdate()->findOrFail($application->finding_id);

            if ($finding->user_id !== Auth::id()) {
                abort(403, 'Anda tidak memiliki akses untuk memproses lamaran ini.');
            }

            $nama = $application->user->name;
            $statusSebelumnya = $application->status;

            if ($statusSebelumnya === $statusBaru) {
                $label = $statusBaru === 'accepted' ? 'diterima' : 'ditolak';

                return ['sukses' => false, 'pesan' => "Pengajuan dari {$nama} sudah berstatus {$label}."];
            }

            if ($statusBaru === 'accepted') {
                if ($finding->kuotaPenuh()) {
                    return ['sukses' => false, 'pesan' => 'Kuota anggota tim sudah penuh, pelamar tidak bisa diterima lagi.'];
                }

                $finding->anggota_terkumpul = $finding->anggota_terkumpul + 1;
                $this->ubahStatusPeran($finding, $application->role_dilamar, 'Dibutuhkan', 'Terpenuhi');
            } elseif ($statusSebelumnya === 'accepted') {
                // Pelamar yang sebelumnya diterima dibatalkan: kembalikan kuota dan peran.
                $finding->anggota_terkumpul = max(1, $finding->anggota_terkumpul - 1);

                $masihAdaYangDiterima = Application::where('finding_id', $finding->id)
                    ->where('status', 'accepted')
                    ->where('role_dilamar', $application->role_dilamar)
                    ->where('id', '!=', $application->id)
                    ->exists();

                if (! $masihAdaYangDiterima) {
                    $this->ubahStatusPeran($finding, $application->role_dilamar, 'Terpenuhi', 'Dibutuhkan');
                }
            }

            $application->update(['status' => $statusBaru]);
            $finding->save();

            $pesan = $statusBaru === 'accepted'
                ? "Pelamar {$nama} diterima dan formasi tim diperbarui."
                : "Pengajuan dari {$nama} telah ditolak.";

            return ['sukses' => true, 'pesan' => $pesan];
        });

        return back()->with($hasil['sukses'] ? 'success' : 'error', $hasil['pesan']);
    }

    /**
     * Ubah status satu peran pada lowongan (mis. Dibutuhkan -> Terpenuhi) berdasarkan nama peran.
     */
    private function ubahStatusPeran(Finding $finding, string $namaPeran, string $dari, string $ke): void
    {
        $peran = $finding->keterampilan ?? [];

        foreach ($peran as $indeks => $item) {
            if (strcasecmp($item['nama'] ?? '', $namaPeran) === 0 && ($item['status'] ?? 'Dibutuhkan') === $dari) {
                $peran[$indeks]['status'] = $ke;
                break;
            }
        }

        $finding->keterampilan = $peran;
    }
}
