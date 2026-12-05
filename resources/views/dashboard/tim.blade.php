<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tim - TEMPA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/findings.css') }}">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin: 26px 0;
        }
        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid #fff;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 10px 28px rgba(79, 70, 229, 0.05);
        }
        .stat-label { font-size: 12px; color: #6b7280; font-weight: 500; margin-bottom: 8px; }
        .stat-val { font-family: 'Raleway', sans-serif; font-size: 28px; font-weight: 800; }
        .tab-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }
        .tab-btn {
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            background: #eef2ff;
            color: #4f46e5;
            transition: all 0.2s ease;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, #5b4ce6, #7c3aed);
            color: #fff;
            box-shadow: 0 6px 16px rgba(91, 76, 230, 0.25);
        }
        .app-card {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #fff;
            border-radius: 20px;
            padding: 22px 24px;
            margin-bottom: 18px;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.05);
        }
        .step-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 18px 0 14px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }
        @media (max-width: 700px) {
            .step-row { grid-template-columns: repeat(2, 1fr); }
        }
        .step-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #9ca3af;
        }
        .step-dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            background: #e5e7eb;
            color: #6b7280;
        }
        .step-item.done { color: #111827; }
        .step-item.done .step-dot { background: #10b981; color: #fff; }
        .step-item.current { color: #111827; }
        .step-item.current .step-dot { background: #5b4ce6; color: #fff; }
        .step-item.rejected { color: #dc2626; }
        .step-item.rejected .step-dot { background: #ef4444; color: #fff; }
        .note-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 12.5px;
            color: #4b5563;
        }
        .kelola-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px;
            margin-top: 14px;
        }
        @media (max-width: 850px) {
            .kelola-grid { grid-template-columns: 1fr; }
        }
        .gap-bar-bg {
            height: 8px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
            margin: 6px 0 12px;
        }
        .gap-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #059669);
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

    <main class="tempa-container" style="max-width: 1120px; margin: 36px auto 64px; padding: 0 20px;">
        <h1 style="font-family:'Raleway',sans-serif;font-size:34px;font-weight:800;color:#4f46e5;margin:0 0 6px;">
            Halo, {{ $pengguna->name }}
        </h1>
        <p style="color:#4b5563;font-size:14.5px;margin:0;">
            Pantau semua lamaranmu, kelola formasi tim, dan temukan rekan yang cocok dengan keterampilanmu.
        </p>

        @if (session('success'))
            <div style="margin-top:18px;padding:13px 18px;border-radius:14px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13.5px;font-weight:500;">
                {{ session('success') }}
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Lamaran Aktif</div>
                <div class="stat-val" style="color:#4f46e5;">{{ $totalLamaranAktif }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pelamar Masuk (Tim Saya)</div>
                <div class="stat-val" style="color:#d97706;">{{ $totalPelamarMasuk }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Lamaran Diterima</div>
                <div class="stat-val" style="color:#059669;">{{ $totalDiterima }}</div>
            </div>
            <div class="stat-card">
                <div style="display:flex;justify-content:space-between;font-size:12px;color:#6b7280;font-weight:600;">
                    <span>Kelengkapan Profil</span>
                    <span style="color:#4f46e5;">{{ $pengguna->kelengkapan_profil }}%</span>
                </div>
                <div class="gap-bar-bg" style="margin:10px 0 8px;">
                    <div class="gap-bar-fill" style="width:{{ $pengguna->kelengkapan_profil }}%;background:linear-gradient(90deg,#6366f1,#8b5cf6);"></div>
                </div>
                <a href="{{ route('profil.edit') }}" style="font-size:12px;font-weight:600;color:#4f46e5;text-decoration:none;">
                    Lengkapi profil &rarr;
                </a>
            </div>
        </div>

        <div class="tab-bar">
            <a href="{{ route('dashboard.tim', ['tab' => 'lamaran']) }}" class="tab-btn {{ $tabAktif === 'lamaran' ? 'active' : '' }}">
                Lamaran Saya ({{ $lamaranSaya->count() }})
            </a>
            <a href="{{ route('dashboard.tim', ['tab' => 'rekomendasi']) }}" class="tab-btn {{ $tabAktif === 'rekomendasi' ? 'active' : '' }}">
                Rekomendasi untukmu ({{ $rekomendasi->count() }})
            </a>
            <a href="{{ route('dashboard.tim', ['tab' => 'tim']) }}" class="tab-btn {{ $tabAktif === 'tim' ? 'active' : '' }}">
                Kelola Tim Saya ({{ $timSaya->count() }})
            </a>
        </div>

        {{-- TAB 1: LAMARAN SAYA --}}
        @if ($tabAktif === 'lamaran')
            @forelse ($lamaranSaya as $app)
                <div class="app-card">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
                        <div>
                            <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">
                                <span style="background:#ede9fe;color:#5b21b6;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                    {{ $app->finding->nama_kompetisi }}
                                </span>
                                @if ($app->status === 'pending')
                                    <span style="background:#fef3c7;color:#b45309;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                        Menunggu review
                                    </span>
                                @elseif ($app->status === 'accepted')
                                    <span style="background:#d1fae5;color:#065f46;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                        Diterima
                                    </span>
                                @else
                                    <span style="background:#fee2e2;color:#b91c1c;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                        Ditolak
                                    </span>
                                @endif
                            </div>
                            <h3 style="font-family:'Raleway',sans-serif;font-size:18px;font-weight:800;color:#111827;margin:0 0 4px;">
                                {{ $app->finding->judul_tim }}
                            </h3>
                            <p style="font-size:13px;color:#4b5563;margin:0;">
                                Peran yang dilamar: <strong>{{ $app->role_dilamar }}</strong> · Dikirim {{ $app->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <a href="{{ route('findings.show', $app->finding->id) }}" style="padding:8px 16px;border-radius:999px;border:1px solid #d1d5db;background:#fff;color:#111827;font-size:12.5px;font-weight:600;text-decoration:none;">
                            Lihat Lowongan
                        </a>
                    </div>

                    {{-- Indikator 4 Tahap --}}
                    <div class="step-row">
                        <div class="step-item done">
                            <span class="step-dot">✓</span>
                            <span>Terkirim</span>
                        </div>
                        <div class="step-item {{ $app->status === 'pending' ? 'current' : 'done' }}">
                            <span class="step-dot">{{ $app->status === 'pending' ? '2' : '✓' }}</span>
                            <span>Ditinjau</span>
                        </div>
                        <div class="step-item {{ $app->status !== 'pending' ? 'done' : '' }}">
                            <span class="step-dot">{{ $app->status !== 'pending' ? '✓' : '3' }}</span>
                            <span>Seleksi</span>
                        </div>
                        @if ($app->status === 'accepted')
                            <div class="step-item done">
                                <span class="step-dot">✓</span>
                                <span>Diterima</span>
                            </div>
                        @elseif ($app->status === 'rejected')
                            <div class="step-item rejected">
                                <span class="step-dot">✕</span>
                                <span>Ditolak</span>
                            </div>
                        @else
                            <div class="step-item">
                                <span class="step-dot">4</span>
                                <span>Keputusan</span>
                            </div>
                        @endif
                    </div>

                    <div class="note-box">
                        @if ($app->status === 'pending')
                            Ketua tim ({{ $app->finding->user->name }}) sedang meninjau profil dan portofoliomu.
                        @elseif ($app->status === 'accepted')
                            Selamat! Kamu resmi diterima bergabung dalam tim <strong>{{ $app->finding->judul_tim }}</strong>.
                        @else
                            Ketua tim memilih kandidat lain. Cek tab <strong>Rekomendasi untukmu</strong> untuk lowongan dengan kebutuhan serupa.
                        @endif
                    </div>
                </div>
            @empty
                <div class="app-card" style="text-align:center;padding:40px 20px;">
                    <p style="color:#6b7280;margin-bottom:14px;">Kamu belum mengirimkan lamaran ke tim mana pun.</p>
                    <a href="{{ route('findings.index') }}" style="padding:10px 22px;border-radius:999px;background:linear-gradient(135deg,#5b4ce6,#7c3aed);color:#fff;font-size:13px;font-weight:600;text-decoration:none;">
                        Cari Lowongan Tim
                    </a>
                </div>
            @endforelse
        @endif

        {{-- TAB 2: REKOMENDASI UNTUKMU (SKILL-GAP ANALYZER) --}}
        @if ($tabAktif === 'rekomendasi')
            @if (empty($pengguna->keterampilan))
                <div style="margin-bottom:18px;padding:14px 18px;border-radius:14px;background:#fefce8;border:1px solid #fde047;color:#854d0e;font-size:13px;">
                    Profil keahlianmu masih kosong. <a href="{{ route('profil.edit') }}" style="font-weight:700;color:#4f46e5;">Isi keterampilan di Profil Saya</a> agar Skill-Gap Analyzer dapat menghitung skor kecocokan secara otomatis.
                </div>
            @endif

            @foreach ($rekomendasi as $rec)
                <div class="app-card">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
                        <div>
                            <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">
                                <span style="background:#ede9fe;color:#5b21b6;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                    {{ $rec->nama_kompetisi }}
                                </span>
                                <span style="background:#d1fae5;color:#065f46;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                    Kecocokan Skill: {{ $rec->skor_kecocokan }}%
                                </span>
                            </div>
                            <h3 style="font-family:'Raleway',sans-serif;font-size:18px;font-weight:800;color:#111827;margin:0 0 6px;">
                                {{ $rec->judul_tim }}
                            </h3>
                            <p style="font-size:13px;color:#4b5563;margin:0 0 10px;">
                                Ketua: {{ $rec->user->name }} · Terkumpul {{ $rec->anggota_terkumpul }}/{{ $rec->anggota_dibutuhkan }} anggota
                            </p>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                @foreach ($rec->keterampilan ?? [] as $role)
                                    <span style="font-size:11.5px;padding:4px 10px;border-radius:999px;background:{{ ($role['status'] ?? '') === 'Dibutuhkan' ? '#fef3c7' : '#e0e7ff' }};color:{{ ($role['status'] ?? '') === 'Dibutuhkan' ? '#92400e' : '#3730a3' }};font-weight:600;">
                                        {{ $role['nama'] ?? '' }} ({{ $role['status'] ?? 'Dibutuhkan' }})
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ route('findings.show', $rec->id) }}" style="padding:9px 18px;border-radius:999px;background:linear-gradient(135deg,#5b4ce6,#7c3aed);color:#fff;font-size:12.5px;font-weight:600;text-decoration:none;">
                            Lihat & Ajukan Diri
                        </a>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- TAB 3: KELOLA TIM SAYA & SKILL-GAP ANALYZER FORMASI --}}
        @if ($tabAktif === 'tim')
            @forelse ($timSaya as $tim)
                @php
                    $persenFormasi = $tim->anggota_dibutuhkan > 0
                        ? min(100, round(($tim->anggota_terkumpul / $tim->anggota_dibutuhkan) * 100))
                        : 0;
                @endphp
                <div class="app-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                        <div>
                            <span style="background:#ede9fe;color:#5b21b6;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">
                                {{ $tim->nama_kompetisi }}
                            </span>
                            <h3 style="font-family:'Raleway',sans-serif;font-size:19px;font-weight:800;color:#111827;margin:8px 0 2px;">
                                {{ $tim->judul_tim }}
                            </h3>
                        </div>
                        <a href="{{ route('findings.show', $tim->id) }}" style="font-size:12.5px;font-weight:600;color:#4f46e5;text-decoration:none;">
                            Buka Halaman Lowongan &rarr;
                        </a>
                    </div>

                    <div class="kelola-grid">
                        {{-- Daftar Pelamar Masuk --}}
                        <div>
                            <h4 style="font-size:13.5px;font-weight:700;color:#1f2937;margin:0 0 10px;">
                                Pelamar Masuk ({{ $tim->applications->count() }})
                            </h4>
                            @forelse ($tim->applications as $pelamar)
                                <div style="border:1px solid #e5e7eb;border-radius:14px;padding:14px;margin-bottom:10px;background:#fff;">
                                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                                        <div>
                                            <strong style="font-size:14px;color:#111827;">{{ $pelamar->user->name }}</strong>
                                            <span style="font-size:12px;color:#6b7280;"> · Melamar: <strong>{{ $pelamar->role_dilamar }}</strong></span>
                                        </div>
                                        <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;background:{{ $pelamar->status === 'accepted' ? '#d1fae5' : ($pelamar->status === 'rejected' ? '#fee2e2' : '#fef3c7') }};color:{{ $pelamar->status === 'accepted' ? '#065f46' : ($pelamar->status === 'rejected' ? '#b91c1c' : '#b45309') }};">
                                            {{ strtoupper($pelamar->status) }}
                                        </span>
                                    </div>
                                    <p style="font-size:12.5px;color:#4b5563;margin:8px 0;">{{ $pelamar->pesan_motivasi }}</p>

                                    @if ($pelamar->portofolio_link)
                                        <a href="{{ $pelamar->portofolio_link }}" target="_blank" style="font-size:12px;color:#4f46e5;text-decoration:none;display:inline-block;margin-bottom:8px;">
                                            Lihat Portofolio / GitHub &nearr;
                                        </a>
                                    @endif

                                    @if ($pelamar->status === 'pending')
                                        <div style="display:flex;gap:8px;margin-top:6px;">
                                            <form action="{{ route('applications.updateStatus', $pelamar->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="accepted">
                                                <button type="submit" style="padding:6px 14px;border-radius:999px;border:none;background:#10b981;color:#fff;font-size:12px;font-weight:600;cursor:pointer;">
                                                    ✓ Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('applications.updateStatus', $pelamar->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" style="padding:6px 14px;border-radius:999px;border:1px solid #fca5a5;background:#fff;color:#dc2626;font-size:12px;font-weight:600;cursor:pointer;">
                                                    ✕ Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p style="font-size:13px;color:#6b7280;">Belum ada pelamar yang mengajukan diri ke tim ini.</p>
                            @endforelse
                        </div>

                        {{-- Kartu Skill-Gap Analyzer Formasi Tim --}}
                        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:16px;padding:16px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;color:#4f46e5;margin-bottom:6px;">
                                SKILL-GAP ANALYZER
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:700;color:#111827;">
                                <span>Kesiapan Formasi</span>
                                <span>{{ $tim->anggota_terkumpul }}/{{ $tim->anggota_dibutuhkan }} ({{ $persenFormasi }}%)</span>
                            </div>
                            <div class="gap-bar-bg">
                                <div class="gap-bar-fill" style="width:{{ $persenFormasi }}%;"></div>
                            </div>

                            <div style="font-size:12px;font-weight:600;color:#374151;margin-bottom:8px;">Status Kebutuhan Peran:</div>
                            @foreach ($tim->keterampilan ?? [] as $role)
                                @php $terpenuhi = ($role['status'] ?? '') === 'Terpenuhi'; @endphp
                                <div style="display:flex;justify-content:space-between;align-items:center;font-size:12.5px;padding:6px 10px;border-radius:10px;background:#fff;margin-bottom:6px;border:1px solid #e5e7eb;">
                                    <span style="font-weight:600;color:#1f2937;">{{ $role['nama'] ?? '' }}</span>
                                    <span style="font-size:11px;font-weight:700;color:{{ $terpenuhi ? '#059669' : '#d97706' }};">
                                        {{ $terpenuhi ? '● Terpenuhi' : '○ Celah Skill' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="app-card" style="text-align:center;padding:40px 20px;">
                    <p style="color:#6b7280;margin-bottom:14px;">Kamu belum membuat lowongan tim kompetisi.</p>
                    <a href="{{ route('findings.create') }}" style="padding:10px 22px;border-radius:999px;background:linear-gradient(135deg,#5b4ce6,#7c3aed);color:#fff;font-size:13px;font-weight:600;text-decoration:none;">
                        + Buat Finding Partner
                    </a>
                </div>
            @endforelse
        @endif
    </main>
</body>
</html>