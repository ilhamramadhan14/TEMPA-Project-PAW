<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $finding->judul_tim }} - TEMPA</title>
    <link rel="stylesheet" href="/css/findings.css">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
</head>
<body>
    <div class="glow glow-hero-tr"></div>
    <div class="glow glow-hero-bl"></div>

    <header class="navbar">
        <div class="navbar-inner">
            <a href="/" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo TEMPA" style="height: 30px;">
            </a>
            <nav class="nav-links">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('findings.index') }}" class="{{ request()->routeIs('findings.index') || request()->routeIs('findings.show') ? 'active' : '' }}">Temukan Partner</a>
                <a href="{{ route('dashboard.tim') }}" class="{{ request()->routeIs('dashboard.tim') ? 'active' : '' }}">Dashboard Tim</a>
                <a href="{{ route('chat.index') }}" class="{{ request()->routeIs('chat.index') ? 'active' : '' }}">Chat</a>
            </nav>
            <div class="nav-actions">
                @auth
                    <a href="/profil" class="user-greeting" style="text-decoration:none;">👤 Halo, {{ explode(' ', Auth::user()->name)[0] }}</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Keluar</button>
                    </form>
                    <a href="{{ route('findings.create') }}" class="btn-primary">+ Buat Finding Partner</a>
                @else
                    <a href="{{ route('login') }}" class="link-login">Masuk</a>
                    <a href="{{ route('login') }}" class="btn-primary">+ Buat Finding Partner</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="{{ route('findings.index') }}">Temukan Partner</a>
            <span>›</span>
            <span>{{ $finding->nama_kompetisi }}</span>
            <span>›</span>
            <span class="breadcrumb-current">{{ \Illuminate\Support\Str::limit($finding->judul_tim, 32) }}</span>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @php
            $totalAnggota = max(1, $finding->anggota_dibutuhkan);
            $persenFormasi = min(100, round(($finding->anggota_terkumpul / $totalAnggota) * 100));
            $sisaHari = max(0, (int) \Carbon\Carbon::now()->diffInDays($finding->tenggat_pengajuan, false));
            $leaderName = $finding->user->name ?? 'Mahasiswa UB';
            $leaderInitial = mb_strtoupper(mb_substr($leaderName, 0, 1));
        @endphp

        <div class="detail-layout">
            <div class="detail-left">
                <section class="detail-card">
                    <div class="card-tags">
                        <span class="tag tag-purple">{{ $finding->nama_kompetisi }}</span>
                        <span class="tag tag-blue">{{ $finding->kategori }}</span>
                        <span class="tag tag-amber">Tahap: {{ $finding->tahap_ide }}</span>
                    </div>

                    <h1 class="detail-title">{{ $finding->judul_tim }}</h1>

                    <div class="leader-box">
                        <div class="leader-avatar">{{ $leaderInitial }}</div>
                        <div>
                            <div class="leader-name">{{ $leaderName }}</div>
                            <div class="leader-sub">
                                Ketua tim • {{ $finding->user->program_studi ?? 'Mahasiswa UB' }}
                            </div>
                        </div>
                    </div>

                    <h2 class="detail-section-heading">Tentang ide tim</h2>
                    <p class="detail-description">{{ $finding->deskripsi }}</p>
                </section>

                <section class="detail-card">
                    <h2 class="detail-section-heading" style="margin-top: 0;">Peran dalam tim</h2>

                    <div class="detail-role-list">
                        @foreach ($finding->keterampilan as $role)
                            @php
                                $isFilled = ($role['status'] ?? 'Dibutuhkan') === 'Terpenuhi';
                            @endphp
                            <div class="detail-role-item {{ $isFilled ? 'filled' : 'open' }}">
                                <div class="detail-role-top">
                                    <div class="detail-role-info">
                                        <span class="role-badge-icon {{ $isFilled ? 'green' : 'orange' }}">
                                            {{ $isFilled ? '✓' : '!' }}
                                        </span>
                                        <div>
                                            <div class="detail-role-name">{{ $role['nama'] }}</div>
                                            <div class="detail-role-sub">
                                                {{ $isFilled ? 'Diisi oleh anggota tim' : 'Masih dibutuhkan, 1 orang' }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="detail-role-status {{ $isFilled ? 'text-green' : 'text-orange' }}">
                                        {{ $isFilled ? 'Terpenuhi' : 'Dibuka' }}
                                    </span>
                                </div>

                                @if (!$isFilled)
                                    <div class="detail-skill-chips">
                                        <span class="mini-skill-chip">{{ $role['nama'] }}</span>
                                        <span class="mini-skill-chip">{{ $finding->kategori }}</span>
                                        <span class="mini-skill-chip">Kolaborasi Tim</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="detail-card">
                    <h2 class="detail-section-heading" style="margin-top: 0;">Kriteria calon anggota</h2>
                    <ul class="criteria-list">
                        <li>Memiliki pemahaman atau pengalaman pada bidang keahlian yang dilamar.</li>
                        <li>Bisa meluangkan waktu untuk sinkronisasi progres tim setiap minggu.</li>
                        <li>Bersedia berdiskusi lewat chat sebelum keputusan seleksi akhir.</li>
                    </ul>
                </section>
            </div>

            <aside class="detail-right">
                <div class="side-card">
                    <div class="card-meta" style="font-weight: 700; color: #0e0b1a;">
                        <span>Kesiapan Formasi Tim</span>
                        <span style="color: #4f3fd1;">{{ $persenFormasi }}%</span>
                    </div>
                    <div class="progress-bar" style="margin-bottom: 8px;">
                        <div class="progress-fill" style="width: {{ $persenFormasi }}%;"></div>
                    </div>
                    <div class="card-meta" style="margin-bottom: 18px;">
                        <span>{{ $finding->anggota_terkumpul }}/{{ $finding->anggota_dibutuhkan }} anggota terkumpul</span>
                        <span>Ditutup {{ $sisaHari }} hari lagi</span>
                    </div>

                    @guest
                        <a href="{{ route('login') }}" class="btn-gradient-full">Ajukan Diri</a>
                        <a href="{{ route('login') }}" class="btn-outline-full">💬 Tanya Ketua Tim</a>
                    @else
                        @if ($finding->user_id === Auth::id())
                            <a href="{{ route('dashboard.tim') }}" class="btn-gradient-full">Kelola Tim di Dashboard</a>
                        @elseif ($lamaranSaya)
                            <div class="alert-success" style="margin-bottom: 10px; font-size: 12px;">
                                Pengajuan dirimu sudah terkirim ke ketua tim.
                            </div>
                            <a href="{{ route('chat.index', ['application_id' => $lamaranSaya->id]) }}" class="btn-outline-full">💬 Buka Chat dengan Ketua Tim</a>
                        @elseif (! $finding->masihBisaDilamar())
                            <div class="alert-error" style="margin-bottom: 0; font-size: 12px;">
                                Lowongan ini sudah ditutup, melewati tenggat, atau kuotanya sudah penuh.
                            </div>
                        @else
                            <button type="button" onclick="toggleApplyForm()" class="btn-gradient-full" id="btnShowApply">
                                Ajukan Diri
                            </button>

                            <form action="{{ route('applications.store', $finding->id) }}" method="POST" id="applyFormBox" style="display: none; margin-top: 16px; padding-top: 16px; border-top: 1px solid #ece8fb;">
                                @csrf
                                <div class="form-group" style="margin-bottom: 12px;">
                                    <label style="font-size: 12px;">Pilih Peran yang Dilamar</label>
                                    <select name="role_dilamar" required style="padding: 9px 12px; font-size: 12.5px;">
                                        @foreach ($finding->peranTerbuka() as $namaPeran)
                                            <option value="{{ $namaPeran }}" @selected(old('role_dilamar') === $namaPeran)>{{ $namaPeran }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group" style="margin-bottom: 12px;">
                                    <label style="font-size: 12px;">Pesan Singkat & Pengalaman</label>
                                    <textarea name="pesan_motivasi" rows="3" required placeholder="Ceritakan singkat skill atau pengalamanmu..." style="padding: 9px 12px; font-size: 12.5px;">{{ old('pesan_motivasi') }}</textarea>
                                </div>

                                <div class="form-group" style="margin-bottom: 12px;">
                                    <label style="font-size: 12px;">Link Portofolio / GitHub (Opsional)</label>
                                    <input type="url" name="portofolio_link" value="{{ old('portofolio_link') }}" placeholder="https://github.com/..." style="padding: 9px 12px; font-size: 12.5px;">
                                </div>

                                @if ($errors->any())
                                    <div class="alert-error" style="margin-bottom: 12px; font-size: 12px;">
                                        @foreach ($errors->all() as $pesanError)
                                            <div>{{ $pesanError }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                <button type="submit" class="btn-gradient-full" style="margin-bottom: 0;">Kirim Pengajuan</button>
                            </form>
                        @endif
                    @endguest

                    <p class="side-helper-text">
                        Setelah mengajukan diri, ketua tim akan meninjau profilmu dan membuka chat sebelum memutuskan.
                    </p>
                </div>

                @guest
                    <div class="side-card">
                        <div class="preview-header" style="margin-bottom: 10px;">KECOCOKAN DENGAN PROFILMU</div>
                        <p class="side-helper-text" style="margin: 0;">
                            <a href="{{ route('login') }}">Masuk</a> untuk melihat seberapa cocok keterampilanmu dengan tim ini.
                        </p>
                    </div>
                @else
                    @if ($kecocokan)
                        <div class="side-card">
                            <div class="preview-header" style="margin-bottom: 10px;">KECOCOKAN DENGAN PROFILMU</div>

                            @if (empty(Auth::user()->keterampilan))
                                <p class="side-helper-text" style="margin: 0;">
                                    Lengkapi keterampilan di <a href="{{ route('profil.edit') }}">profilmu</a> untuk melihat skor kecocokan.
                                </p>
                            @else
                                <div class="match-score-row">
                                    <span class="match-percent">{{ $kecocokan['skor'] }}%</span>
                                    <span class="match-label">cocok dengan peran yang dibutuhkan tim</span>
                                </div>

                                <div class="match-chips">
                                    @foreach ($kecocokan['cocok'] as $namaPeran)
                                        <span class="chip-match-ok">{{ $namaPeran }}</span>
                                    @endforeach
                                    @foreach ($kecocokan['belum'] as $namaPeran)
                                        <span class="chip-match-gap">Belum ada: {{ $namaPeran }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                @endguest

                <div class="side-card">
                    <div class="preview-header" style="margin-bottom: 14px;">ALUR SETELAH MENGAJUKAN</div>
                    <ol class="flow-steps">
                        <li><span class="step-num">1</span> Pengajuan terkirim ke ketua tim</li>
                        <li><span class="step-num">2</span> Ketua meninjau profil dan skor kecocokan</li>
                        <li><span class="step-num">3</span> Chat singkat untuk saling mengenal</li>
                        <li><span class="step-num">4</span> Keputusan diterima atau ditolak</li>
                    </ol>
                </div>
            </aside>
        </div>
    </main>

    <footer class="footer">
        <span class="footer-brand">TEMPA</span>
        <span class="footer-tagline">Temukan Partner. Wujudkan Prestasi.</span>
    </footer>

    <script>
        function toggleApplyForm() {
            const box = document.getElementById('applyFormBox');
            if (!box) return;
            box.style.display = box.style.display === 'none' ? 'block' : 'none';
        }

        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                const box = document.getElementById('applyFormBox');
                if (box) box.style.display = 'block';
            });
        @endif
    </script>
    <script src="{{ asset('js/animations.js') }}" defer></script>
</body>
</html>
