<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - TEMPA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/findings.css') }}">
    <style>
        .profil-grid {
            display: grid;
            grid-template-columns: 310px 1fr;
            gap: 28px;
            align-items: start;
            margin-top: 28px;
        }
        @media (max-width: 900px) {
            .profil-grid { grid-template-columns: 1fr; }
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 22px;
            padding: 26px;
            box-shadow: 0 12px 35px rgba(79, 70, 229, 0.06);
        }
        .avatar-circle {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-family: 'Raleway', sans-serif;
            font-size: 32px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            box-shadow: 0 10px 24px rgba(99, 102, 241, 0.28);
        }
        .progress-track {
            width: 100%;
            height: 7px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
            margin: 8px 0 10px;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 999px;
            transition: width 0.3s ease;
        }
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 640px) {
            .form-row-2 { grid-template-columns: 1fr; }
        }
        .field-group { margin-bottom: 18px; }
        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1e1b4b;
            margin-bottom: 7px;
        }
        .field-input, .field-textarea {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 13.5px;
            color: #1f2937;
            box-sizing: border-box;
        }
        .field-input:focus, .field-textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }
        .pill-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }
        .pill-check input { display: none; }
        .pill-check span {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid #d8dee9;
            background: #fff;
            color: #374151;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .pill-check input:checked + span {
            background: linear-gradient(135deg, #5b4ce6, #7c3aed);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(91, 76, 230, 0.24);
        }
        .btn-primary-tempa {
            background: linear-gradient(135deg, #5b4ce6, #7c3aed);
            color: #fff;
            border: none;
            padding: 11px 24px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(91, 76, 230, 0.26);
        }
        .btn-secondary-tempa {
            background: #fff;
            color: #374151;
            border: 1px solid #d1d5db;
            padding: 10px 22px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-block;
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
        <span style="display:inline-block;background:#ede9fe;color:#5b21b6;font-size:11px;font-weight:700;letter-spacing:0.06em;padding:5px 12px;border-radius:8px;">PROFIL KEAHLIAN</span>
        <h1 style="font-family:'Raleway',sans-serif;font-size:34px;font-weight:800;color:#111827;margin:10px 0 6px;">Profil Saya</h1>
        <p style="color:#4b5563;font-size:14.5px;margin:0;">Keterampilan di profil ini dipakai Skill-Gap Analyzer untuk menghitung kecocokanmu dengan setiap lowongan.</p>

        @if (session('success'))
            <div style="margin-top:18px;padding:13px 18px;border-radius:14px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13.5px;font-weight:500;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="margin-top:18px;padding:13px 18px;border-radius:14px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13.5px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profil-grid">
            {{-- Kolom Kiri: Kartu Ringkasan & Riwayat --}}
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="card-glass" style="text-align:center;">
                    <div class="avatar-circle">{{ strtoupper(substr($pengguna->name, 0, 1)) }}</div>
                    <h2 style="font-family:'Raleway',sans-serif;font-size:19px;font-weight:800;color:#111827;margin:0;">{{ $pengguna->name }}</h2>
                    <p style="color:#6b7280;font-size:12.5px;margin:4px 0 18px;">
                        {{ $pengguna->program_studi ?: 'Program Studi belum diisi' }}
                        @if($pengguna->angkatan) · Angkatan {{ $pengguna->angkatan }} @endif
                    </p>

                    <div style="text-align:left;">
                        <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:600;">
                            <span style="color:#374151;">Kelengkapan profil</span>
                            <span style="color:#5b4ce6;">{{ $pengguna->kelengkapan_profil }}%</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ $pengguna->kelengkapan_profil }}%;"></div>
                        </div>
                        <p style="font-size:11.5px;color:#6b7280;line-height:1.45;margin:0;">
                            Tambahkan lebih banyak keterampilan dan tautan portofolio agar skor kecocokanmu lebih akurat.
                        </p>
                    </div>
                </div>

                <div class="card-glass">
                    <div style="font-size:11px;font-weight:700;letter-spacing:0.06em;color:#6b7280;margin-bottom:12px;">RIWAYAT DI TEMPA</div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px;">
                        <span style="color:#374151;">Lamaran aktif</span>
                        <strong style="color:#111827;">{{ $lamaranAktif }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:14px;">
                        <span style="color:#374151;">Tim yang diikuti</span>
                        <strong style="color:#111827;">{{ $timDiikuti }}</strong>
                    </div>
                    <a href="{{ route('dashboard.tim') }}" style="font-size:12.5px;font-weight:600;color:#5b4ce6;text-decoration:none;">
                        Lihat dashboard &rarr;
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Formulir Edit Profil Keahlian --}}
            <form action="{{ route('profil.update') }}" method="POST" class="card-glass">
                @csrf
                @method('PUT')

                <div class="form-row-2">
                    <div class="field-group">
                        <label class="field-label" for="name">Nama lengkap</label>
                        <input type="text" id="name" name="name" class="field-input" value="{{ old('name', $pengguna->name) }}" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="program_studi">Program studi</label>
                        <input type="text" id="program_studi" name="program_studi" class="field-input" placeholder="Contoh: Teknologi Informasi" value="{{ old('program_studi', $pengguna->program_studi) }}">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="field-group">
                        <label class="field-label" for="angkatan">Angkatan</label>
                        <input type="text" id="angkatan" name="angkatan" class="field-input" placeholder="Contoh: 2025" value="{{ old('angkatan', $pengguna->angkatan) }}">
                    </div>
                    <div></div>
                </div>

                <div class="field-group">
                    <label class="field-label" for="bio">Bio singkat</label>
                    <textarea id="bio" name="bio" rows="3" class="field-textarea" placeholder="Ceritakan fokus keahlian dan tujuan kompetisimu...">{{ old('bio', $pengguna->bio) }}</textarea>
                </div>

                @php
                    $skillTerpilih = old('keterampilan', $pengguna->keterampilan ?? []);
                    $minatTerpilih = old('minat_kompetisi', $pengguna->minat_kompetisi ?? []);
                @endphp

                <div class="field-group">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <label class="field-label" style="margin:0;">Keterampilan</label>
                        <span id="jumlahSkill" style="font-size:12px;color:#6b7280;">{{ count($skillTerpilih) }} dipilih</span>
                    </div>
                    <div class="pill-wrap">
                        @foreach ($daftarKeterampilan as $skill)
                            <label class="pill-check">
                                <input type="checkbox" name="keterampilan[]" value="{{ $skill }}" class="skill-checkbox" {{ in_array($skill, $skillTerpilih) ? 'checked' : '' }}>
                                <span>{{ $skill }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label">Minat kompetisi</label>
                    <div class="pill-wrap">
                        @foreach ($daftarMinat as $minat)
                            <label class="pill-check">
                                <input type="checkbox" name="minat_kompetisi[]" value="{{ $minat }}" {{ in_array($minat, $minatTerpilih) ? 'checked' : '' }}>
                                <span>{{ $minat }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="field-group">
                        <label class="field-label" for="portofolio_url">Portofolio web</label>
                        <input type="url" id="portofolio_url" name="portofolio_url" class="field-input" placeholder="https://portofolio-kamu.com" value="{{ old('portofolio_url', $pengguna->portofolio_url) }}">
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="github_url">GitHub</label>
                        <input type="url" id="github_url" name="github_url" class="field-input" placeholder="https://github.com/username" value="{{ old('github_url', $pengguna->github_url) }}">
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:8px;">
                    <button type="submit" class="btn-primary-tempa">Simpan Profil</button>
                    <a href="{{ route('findings.index') }}" class="btn-secondary-tempa">Lewati dulu</a>
                </div>
            </form>
        </div>
    </main>

    <script>
        const checkboxes = document.querySelectorAll('.skill-checkbox');
        const counterEl = document.getElementById('jumlahSkill');
        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const aktif = document.querySelectorAll('.skill-checkbox:checked').length;
                counterEl.textContent = aktif + ' dipilih';
            });
        });
    </script>
</body>
</html>