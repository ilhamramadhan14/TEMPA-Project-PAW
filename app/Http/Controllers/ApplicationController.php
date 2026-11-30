<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Finding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request, $id)
    {
        $finding = Finding::findOrFail($id);

        if ($finding->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa melamar pada tim yang kamu buat sendiri.');
        }

        $exists = Application::where('finding_id', $finding->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu sudah mengajukan diri pada lowongan ini.');
        }

        $validated = $request->validate([
            'role_dilamar' => ['required', 'string', 'max:100'],
            'pesan_motivasi' => ['required', 'string', 'min:10'],
            'portofolio_link' => ['nullable', 'url', 'max:255'],
        ]);

        Application::create([
            'finding_id' => $finding->id,
            'user_id' => Auth::id(),
            'role_dilamar' => $validated['role_dilamar'],
            'pesan_motivasi' => $validated['pesan_motivasi'],
            'portofolio_link' => $validated['portofolio_link'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan diri berhasil dikirim ke ketua tim!');
    }
}