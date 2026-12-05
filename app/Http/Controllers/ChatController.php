<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $penggunaId = Auth::id();

        // Ambil semua pengajuan di mana pengguna berperan sebagai Ketua Tim atau Pelamar
        $daftarPercakapan = Application::with(['finding.user', 'user', 'messages.sender'])
            ->where(function ($query) use ($penggunaId) {
                $query->where('user_id', $penggunaId)
                    ->orWhereHas('finding', function ($q) use ($penggunaId) {
                        $q->where('user_id', $penggunaId);
                    });
            })
            ->latest('updated_at')
            ->get();

        $selectedId = $request->query('application_id');
        $percakapanAktif = $selectedId
            ? $daftarPercakapan->firstWhere('id', (int) $selectedId)
            : $daftarPercakapan->first();

        $skorKecocokan = 0;

        if ($percakapanAktif) {
            // Tandai pesan dari lawan bicara sebagai sudah dibaca
            Message::where('application_id', $percakapanAktif->id)
                ->where('sender_id', '!=', $penggunaId)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            // Hitung skor kecocokan pelamar terhadap kebutuhan peran lowongan
            $skillPelamar = collect($percakapanAktif->user->keterampilan ?? [])
                ->map(fn($s) => strtolower(trim($s)))
                ->toArray();

            $dibutuhkan = collect($percakapanAktif->finding->keterampilan ?? [])
                ->where('status', 'Dibutuhkan');

            if ($dibutuhkan->isEmpty()) {
                $dibutuhkan = collect($percakapanAktif->finding->keterampilan ?? []);
            }

            $total = max(1, $dibutuhkan->count());
            $cocok = 0;

            foreach ($dibutuhkan as $item) {
                $namaRole = strtolower(trim($item['nama'] ?? ''));
                foreach ($skillPelamar as $skill) {
                    if ($skill !== '' && (str_contains($namaRole, $skill) || str_contains($skill, $namaRole))) {
                        $cocok++;
                        break;
                    }
                }
            }

            $skorKecocokan = count($skillPelamar) > 0
                ? (int) round(($cocok / $total) * 100)
                : 0;
        }

        return view('chat.index', compact(
            'daftarPercakapan',
            'percakapanAktif',
            'skorKecocokan'
        ));
    }

    public function store(Request $request, $applicationId)
    {
        $application = Application::with('finding')->findOrFail($applicationId);
        $penggunaId = Auth::id();

        $adalahPelamar = $application->user_id === $penggunaId;
        $adalahKetua = $application->finding->user_id === $penggunaId;

        if (!$adalahPelamar && !$adalahKetua) {
            abort(403, 'Anda tidak memiliki akses ke percakapan ini.');
        }

        $tervalidasi = $request->validate([
            'isi_pesan' => 'required|string|max:1000',
        ], [
            'isi_pesan.required' => 'Pesan tidak boleh kosong.',
        ]);

        Message::create([
            'application_id' => $application->id,
            'sender_id' => $penggunaId,
            'isi_pesan' => $tervalidasi['isi_pesan'],
            'is_read' => false,
        ]);

        $application->touch();

        return redirect()->route('chat.index', ['application_id' => $application->id]);
    }
}