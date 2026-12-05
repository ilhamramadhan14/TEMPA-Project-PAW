<?php

namespace App\Http\Controllers;

use App\Models\Finding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FindingController extends Controller
{
    public function index(Request $request)
    {
        $ambil = fn (string $kunci): string => is_string($nilai = $request->query($kunci)) ? trim($nilai) : '';

        $status = $ambil('status');
        if (! in_array($status, ['published', 'closed'], true)) {
            $status = 'published';
        }

        $query = Finding::with('user')->where('status', $status);

        if (($search = $ambil('search')) !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kompetisi', 'like', "%{$search}%")
                  ->orWhere('judul_tim', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (($kategori = $ambil('kategori')) !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if (($tahapIde = $ambil('tahap_ide')) !== '' && $tahapIde !== 'Semua') {
            $query->where('tahap_ide', $tahapIde);
        }

        $findings = $query->latest()->get();
        if (($keterampilan = $ambil('keterampilan')) !== '' && $keterampilan !== 'Semua') {
            $findings = $findings
                ->filter(fn ($finding) => collect($finding->keterampilan ?? [])
                    ->contains(fn ($peran) => ($peran['nama'] ?? null) === $keterampilan))
                ->values();
        }

        return view('findings.index', compact('findings'));
    }

    public function create()
    {
        return view('findings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kompetisi' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(config('tempa.kategori'))],
            'judul_tim' => ['required', 'string', 'max:255'],
            'tahap_ide' => ['required', Rule::in(config('tempa.tahap_ide'))],
            // Ketua tim sudah dihitung sebagai 1 anggota, jadi total tim minimal 2.
            'anggota_dibutuhkan' => ['required', 'integer', 'min:2', 'max:10'],
            'tenggat_pengajuan' => ['required', 'date', 'after_or_equal:today'],
            'keterampilan' => ['required', 'array', 'min:1', 'max:15'],
            'keterampilan.*' => ['bail', 'required', 'string', 'max:80'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'action_type' => ['required', 'in:published,draft'],
        ], [
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'tahap_ide.in' => 'Tahap ide yang dipilih tidak valid.',
            'anggota_dibutuhkan.min' => 'Jumlah anggota minimal 2 (ketua tim sudah dihitung sebagai 1 anggota).',
            'keterampilan.required' => 'Pilih minimal satu keterampilan yang dibutuhkan.',
        ]);

        // Buang duplikat tanpa membedakan huruf besar/kecil ("Python" dan "python" dianggap sama).
        $formattedSkills = collect($validated['keterampilan'])
            ->unique(fn ($skill) => mb_strtolower($skill))
            ->map(fn ($skill) => ['nama' => $skill, 'status' => 'Dibutuhkan'])
            ->values()
            ->all();

        Finding::create([
            'user_id' => Auth::id(),
            'nama_kompetisi' => $validated['nama_kompetisi'],
            'kategori' => $validated['kategori'],
            'judul_tim' => $validated['judul_tim'],
            'tahap_ide' => $validated['tahap_ide'],
            'anggota_dibutuhkan' => $validated['anggota_dibutuhkan'],
            'anggota_terkumpul' => 1,
            'tenggat_pengajuan' => $validated['tenggat_pengajuan'],
            'keterampilan' => $formattedSkills,
            'deskripsi' => $validated['deskripsi'],
            'status' => $validated['action_type'],
        ]);

        $pesan = $validated['action_type'] === 'published'
            ? 'Lowongan Finding Partner berhasil dipublikasikan!'
            : 'Lowongan berhasil disimpan sebagai draft.';

        return redirect()->route('findings.index')->with('success', $pesan);
    }

    public function show($id)
    {
        $finding = Finding::with('user')->findOrFail($id);

        // Draft hanya boleh dilihat oleh pemiliknya.
        if ($finding->status === 'draft' && $finding->user_id !== Auth::id()) {
            abort(404);
        }

        $lamaranSaya = Auth::check()
            ? $finding->applications()->where('user_id', Auth::id())->first()
            : null;

        $kecocokan = (Auth::check() && $finding->user_id !== Auth::id())
            ? $finding->analisisKecocokan(Auth::user()->keterampilan)
            : null;

        $sudahMelamar = $lamaranSaya !== null;

        return view('findings.show', compact('finding', 'sudahMelamar', 'lamaranSaya', 'kecocokan'));
    }
}
