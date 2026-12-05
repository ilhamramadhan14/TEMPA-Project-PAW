<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Seleksi - TEMPA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/findings.css') }}">
    <style>
        .chat-layout {
            display: grid;
            grid-template-columns: 270px 1fr 270px;
            gap: 20px;
            margin-top: 24px;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .chat-layout { grid-template-columns: 1fr; }
        }
        .chat-panel {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            border: 1px solid #fff;
            border-radius: 22px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.05);
        }
        .thread-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            border-radius: 14px;
            text-decoration: none;
            margin-bottom: 8px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }
        .thread-item:hover { background: #f5f3ff; }
        .thread-item.active {
            background: #f5f3ff;
            border-color: #6366f1;
        }
        .thread-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .messages-box {
            height: 360px;
            overflow-y: auto;
            padding: 14px 6px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .bubble-wrap {
            display: flex;
            flex-direction: column;
            max-width: 78%;
        }
        .bubble-wrap.me { align-self: flex-end; align-items: flex-end; }
        .bubble-wrap.other { align-self: flex-start; align-items: flex-start; }
        .bubble {
            padding: 11px 15px;
            border-radius: 16px;
            font-size: 13.5px;
            line-height: 1.5;
        }
        .bubble.me {
            background: linear-gradient(135deg, #5b4ce6, #7c3aed);
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .bubble.other {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1f2937;
            border-bottom-left-radius: 4px;
        }
        .bubble-meta {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 4px;
        }
        .quick-chip {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 12px;
            color: #374151;
            cursor: pointer;
            margin: 0 6px 8px 0;
        }
        .quick-chip:hover { border-color: #6366f1; color: #4f46e5; }
        .chat-form {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .chat-input {
            flex: 1;
            padding: 11px 16px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            font-family: 'Inter', sans-serif;
            font-size: 13.5px;
        }
        .chat-send {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, #5b4ce6, #7c3aed);
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body class="tempa-body">
    <div class="glow-top-left"></div>
    <div class="glow-bottom-right"></div>

    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <svg width="26" height="26" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="28" height="28" rx="7" fill="url(#tempaGrad)"/>
                    <path d="M8 9.5H20V12.5H15.6V20H12.4V12.5H8V9.5Z" fill="white"/>
                    <defs>
                        <linearGradient id="tempaGrad" x1="0" y1="0" x2="28" y2="28" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#9333EA"/>
                            <stop offset="1" stop-color="#4F3FD1"/>
                        </linearGradient>
                    </defs>
                </svg>
                <span style="font-family:'Raleway',sans-serif;font-weight:800;font-size:18px;color:#4f3fd1;letter-spacing:3.4px;">TEMPA</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('findings.index') }}" class="{{ request()->routeIs('findings.index') || request()->routeIs('findings.show') ? 'active' : '' }}">Temukan Partner</a>
                <a href="{{ route('dashboard.tim') }}" class="{{ request()->routeIs('dashboard.tim') ? 'active' : '' }}">Dashboard Tim</a>
                <a href="{{ route('chat.index') }}" class="{{ request()->routeIs('chat.index') ? 'active' : '' }}">Chat</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('profil.edit') }}" class="user-greeting" title="Profil Keahlian" style="text-decoration:none;">
                    Halo, {{ Auth::user()->name }}
                </a>
                <a href="{{ route('findings.create') }}" class="btn-primary">+ Buat Finding Partner</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </div>
    </header>
    <main class="tempa-container" style="max-width: 1160px; margin: 34px auto 64px; padding: 0 20px;">
        <span style="display:inline-block;background:#ede9fe;color:#5b21b6;font-size:11px;font-weight:700;letter-spacing:0.06em;padding:5px 12px;border-radius:8px;">CHAT SELEKSI</span>
        <h1 style="font-family:'Raleway',sans-serif;font-size:32px;font-weight:800;color:#111827;margin:10px 0 4px;">
            Ngobrol dulu sebelum memutuskan
        </h1>

        @if (session('success'))
            <div style="margin-top:14px;padding:12px 16px;border-radius:14px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($percakapanAktif)
            @php
                $adalahKetua = $percakapanAktif->finding->user_id === Auth::id();
                $lawanBicara = $adalahKetua ? $percakapanAktif->user : $percakapanAktif->finding->user;
            @endphp

            <div class="chat-layout">
                {{-- KOLOM KIRI: DAFTAR PERCAKAPAN --}}
                <div class="chat-panel">
                    <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;color:#6b7280;margin-bottom:12px;">PERCAKAPAN</div>
                    @foreach ($daftarPercakapan as $item)
                        @php
                            $isLeaderItem = $item->finding->user_id === Auth::id();
                            $namaKontak = $isLeaderItem ? $item->user->name : $item->finding->user->name;
                            $subInfo = $isLeaderItem
                                ? 'Pelamar ' . $item->role_dilamar
                                : 'Ketua · ' . $item->finding->nama_kompetisi;
                        @endphp
                        <a href="{{ route('chat.index', ['application_id' => $item->id]) }}" class="thread-item {{ $item->id === $percakapanAktif->id ? 'active' : '' }}">
                            <div class="thread-avatar">{{ strtoupper(substr($namaKontak, 0, 1)) }}</div>
                            <div style="overflow:hidden;">
                                <div style="font-size:13.5px;font-weight:700;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $namaKontak }}
                                </div>
                                <div style="font-size:11.5px;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $subInfo }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- KOLOM TENGAH: RUANG PESAN --}}
                <div class="chat-panel">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:14px;border-bottom:1px solid #f1f5f9;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="thread-avatar">{{ strtoupper(substr($lawanBicara->name, 0, 1)) }}</div>
                            <div>
                                <div style="font-size:15px;font-weight:700;color:#111827;">{{ $lawanBicara->name }}</div>
                                <div style="font-size:12px;color:#6b7280;">
                                    {{ $percakapanAktif->role_dilamar }} · {{ $percakapanAktif->finding->judul_tim }}
                                </div>
                            </div>
                        </div>
                        <span style="background:#d1fae5;color:#065f46;font-size:11.5px;font-weight:700;padding:5px 11px;border-radius:999px;">
                            Match {{ $skorKecocokan }}%
                        </span>
                    </div>

                    <p style="font-size:12px;color:#6b7280;margin:12px 0 4px;">
                        Chat seleksi membantu ketua tim mengenal pelamar sebelum memutuskan menerima atau menolak.
                    </p>

                    <div class="messages-box" id="messagesBox">
                        {{-- Pesan Motivasi Awal Pelamar --}}
                        <div class="bubble-wrap {{ $percakapanAktif->user_id === Auth::id() ? 'me' : 'other' }}">
                            <div class="bubble {{ $percakapanAktif->user_id === Auth::id() ? 'me' : 'other' }}">
                                <strong>[Pengajuan Peran: {{ $percakapanAktif->role_dilamar }}]</strong><br>
                                {{ $percakapanAktif->pesan_motivasi }}
                            </div>
                            <span class="bubble-meta">{{ $percakapanAktif->user->name }} · {{ $percakapanAktif->created_at->format('H:i') }}</span>
                        </div>

                        @foreach ($percakapanAktif->messages as $msg)
                            @php $isMe = $msg->sender_id === Auth::id(); @endphp
                            <div class="bubble-wrap {{ $isMe ? 'me' : 'other' }}">
                                <div class="bubble {{ $isMe ? 'me' : 'other' }}">
                                    {{ $msg->isi_pesan }}
                                </div>
                                <span class="bubble-meta">{{ $msg->sender->name }} · {{ $msg->created_at->format('H:i') }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Quick Reply Chips --}}
                    <div style="margin-top:8px;">
                        @if ($adalahKetua)
                            <button type="button" class="quick-chip" onclick="isiPesan('Boleh kirim contoh hasil proyekmu?')">Boleh kirim contoh hasil proyekmu?</button>
                            <button type="button" class="quick-chip" onclick="isiPesan('Kapan kamu bisa mulai bergabung dan sinkronisasi tim?')">Kapan kamu bisa mulai bergabung?</button>
                        @else
                            <button type="button" class="quick-chip" onclick="isiPesan('Halo Kak, saya siap berdiskusi mengenai peran yang dilamar.')">Siap berdiskusi peran</button>
                            <button type="button" class="quick-chip" onclick="isiPesan('Saya bisa meluangkan waktu 8-10 jam per minggu untuk persiapan lomba.')">Ketersediaan waktu 8-10 jam/minggu</button>
                        @endif
                    </div>

                    <form action="{{ route('chat.store', $percakapanAktif->id) }}" method="POST" class="chat-form">
                        @csrf
                        <input type="text" id="inputPesan" name="isi_pesan" class="chat-input" placeholder="Tulis pesan..." required autocomplete="off">
                        <button type="submit" class="chat-send" title="Kirim">&#10148;</button>
                    </form>
                </div>

                {{-- KOLOM KANAN: PROFIL PELAMAR & KEPUTUSAN SELEKSI --}}
                <div style="display:flex;flex-direction:column;gap:16px;">
                    <div class="chat-panel">
                        <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;color:#6b7280;margin-bottom:12px;">PROFIL PELAMAR</div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                            <div class="thread-avatar">{{ strtoupper(substr($percakapanAktif->user->name, 0, 1)) }}</div>
                            <div>
                                <div style="font-size:14px;font-weight:700;color:#111827;">{{ $percakapanAktif->user->name }}</div>
                                <div style="font-size:12px;color:#6b7280;">
                                    {{ $percakapanAktif->user->program_studi ?: 'Mahasiswa' }}
                                    @if($percakapanAktif->user->angkatan) · {{ $percakapanAktif->user->angkatan }} @endif
                                </div>
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px;">
                            @forelse ($percakapanAktif->user->keterampilan ?? [] as $skill)
                                <span style="font-size:11px;font-weight:600;padding:4px 9px;border-radius:999px;background:#d1fae5;color:#065f46;">
                                    {{ $skill }}
                                </span>
                            @empty
                                <span style="font-size:12px;color:#9ca3af;">Belum ada skill di profil</span>
                            @endforelse
                        </div>

                        <div style="display:flex;gap:12px;font-size:12px;font-weight:600;">
                            @if ($percakapanAktif->portofolio_link || $percakapanAktif->user->portofolio_url)
                                <a href="{{ $percakapanAktif->portofolio_link ?: $percakapanAktif->user->portofolio_url }}" target="_blank" style="color:#4f46e5;text-decoration:none;">Portofolio web</a>
                            @endif
                            @if ($percakapanAktif->user->github_url)
                                <a href="{{ $percakapanAktif->user->github_url }}" target="_blank" style="color:#4f46e5;text-decoration:none;">GitHub</a>
                            @endif
                        </div>
                    </div>

                    <div class="chat-panel">
                        <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;color:#6b7280;margin-bottom:10px;">KEPUTUSAN SELEKSI</div>
                        <ul style="list-style:none;padding:0;margin:0 0 14px;font-size:12px;color:#374151;line-height:1.7;">
                            <li>✓ Profil dan skor kecocokan ditinjau</li>
                            <li>{{ $percakapanAktif->messages->count() > 0 ? '✓' : '○' }} Chat perkenalan dilakukan</li>
                        </ul>

                        @if ($adalahKetua && $percakapanAktif->status === 'pending')
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;">
                                <form action="{{ route('applications.updateStatus', $percakapanAktif->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" style="width:100%;padding:9px;border-radius:999px;border:none;background:#15803d;color:#fff;font-size:12.5px;font-weight:700;cursor:pointer;">
                                        Terima
                                    </button>
                                </form>
                                <form action="{{ route('applications.updateStatus', $percakapanAktif->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" style="width:100%;padding:9px;border-radius:999px;border:1px solid #fca5a5;background:#fff;color:#dc2626;font-size:12.5px;font-weight:700;cursor:pointer;">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @endif

                        <div style="font-size:12px;color:#4b5563;margin-bottom:10px;">
                            Kuota tim: <strong>{{ $percakapanAktif->finding->anggota_terkumpul }}/{{ $percakapanAktif->finding->anggota_dibutuhkan }}</strong> ·
                            Status: <strong>{{ ucfirst($percakapanAktif->status) }}</strong>
                        </div>

                        <a href="{{ route('dashboard.tim', ['tab' => 'tim']) }}" style="font-size:12px;font-weight:600;color:#4f46e5;text-decoration:none;">
                            Kembali ke Kelola Calon Anggota &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="chat-panel" style="margin-top:24px;text-align:center;padding:48px 20px;">
                <p style="color:#6b7280;margin-bottom:14px;">Belum ada percakapan seleksi. Ajukan diri ke lowongan atau tunggu pelamar masuk ke timmu.</p>
                <a href="{{ route('findings.index') }}" style="padding:10px 22px;border-radius:999px;background:linear-gradient(135deg,#5b4ce6,#7c3aed);color:#fff;font-size:13px;font-weight:600;text-decoration:none;">
                    Temukan Partner
                </a>
            </div>
        @endif
    </main>

    <script>
        const box = document.getElementById('messagesBox');
        if (box) box.scrollTop = box.scrollHeight;

        function isiPesan(teks) {
            const input = document.getElementById('inputPesan');
            input.value = teks;
            input.focus();
        }
    </script>
</body>
</html>