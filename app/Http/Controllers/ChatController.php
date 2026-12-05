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

            // Skor kecocokan pelamar terhadap kebutuhan peran lowongan (logika dipakai bersama dengan dashboard)
            $skorKecocokan = $percakapanAktif->finding
                ->analisisKecocokan($percakapanAktif->user->keterampilan)['skor'];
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
