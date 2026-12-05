<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Finding Partner - TEMPA</title>
    <link rel="stylesheet" href="{{ asset('css/findings.css') }}">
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
                <a href="{{ route('profil.edit') }}" class="user-greeting" title="Buka Profil Keahlian" style="text-decoration: none;">
                    Halo, {{ Auth::user()->name }}
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Keluar</button>
                    </form>
                    <a href="{{ route('findings.create') }}" class="btn-primary">+ Buat Finding Partner</a>
                @else
                    <a href="{{ route('login') }}" class="link-login">Masuk</a>
                    <a href="{{ route('findings.create') }}" class="btn-primary">+ Buat Finding Partner</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        <div class="badge-pill">01 - PUBLISH</div>
        <h1 class="page-title">Buat Finding Partner</h1>
        <p class="page-subtitle">Cantumkan informasi kompetisi, jumlah anggota yang dibutuhkan, keterampilan, dan tenggat pengajuan agar calon anggota yang cocok bisa menemukanmu.</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="create-layout">
            <form action="{{ route('findings.store') }}" method="POST" class="form-card" id="createFindingForm">
                @csrf
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Nama kompetisi</label>
                        <input type="text" name="nama_kompetisi" id="inputKompetisi" placeholder="Contoh: Gemastik" value="{{ old('nama_kompetisi') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" id="inputKategori">
                            @foreach (config('tempa.kategori') as $kategori)
                                <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Judul tim atau ide</label>
                    <input type="text" name="judul_tim" id="inputJudul" placeholder="Contoh: Tim Ecovision - Solusi AI Pendeteksi Sampah Sungai" value="{{ old('judul_tim') }}" required>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label>Tahap ide</label>
                        <select name="tahap_ide" id="inputTahap">
                            @foreach (config('tempa.tahap_ide') as $tahap)
                                <option value="{{ $tahap }}" @selected(old('tahap_ide') === $tahap)>{{ $tahap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Total anggota tim (termasuk kamu)</label>
                        <input type="number" name="anggota_dibutuhkan" min="2" max="10" value="{{ old('anggota_dibutuhkan', 2) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Tenggat pengajuan</label>
                        <input type="date" name="tenggat_pengajuan" value="{{ old('tenggat_pengajuan') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <div class="label-between">
                        <label>Keterampilan yang dibutuhkan</label>
                        <span id="skillCount" class="skill-counter">0 dipilih</span>
                    </div>
                    <div class="skill-pills" id="skillContainer">
                        @php
                            // Skill dari daftar baku + skill custom yang sempat dipilih sebelum validasi gagal.
                            $skillTersimpan = array_values(array_filter((array) old('keterampilan', []), 'is_string'));
                            $semuaSkill = array_values(array_unique(array_merge(config('tempa.keterampilan'), $skillTersimpan)));
                        @endphp
                        @foreach ($semuaSkill as $skill)
                            <label class="skill-checkbox">
                                <input type="checkbox" name="keterampilan[]" value="{{ $skill }}" class="skill-input" @checked(in_array($skill, $skillTersimpan, true))>
                                <span>{{ $skill }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="custom-skill-box">
                        <input type="text" id="customSkillInput" maxlength="80" placeholder="Masukkan skill lain yang belum tersedia...">
                        <button type="button" id="addCustomSkillBtn" class="btn-add-skill">+ Tambah</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kriteria dan deskripsi singkat</label>
                    <textarea name="deskripsi" id="inputDeskripsi" rows="4" placeholder="Ceritakan ide tim, target kompetisi, dan kriteria calon anggota." required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action_type" value="published" class="btn-primary">Publikasikan Finding Partner</button>
                    <button type="submit" name="action_type" value="draft" class="btn-secondary">Simpan Draft</button>
                </div>
            </form>

            <aside class="preview-wrapper">
                <div class="preview-card">
                    <div class="preview-header">PRATINJAU LOWONGAN</div>
                    <div class="card-tags">
                        <span class="tag tag-purple" id="prevKompetisi">Nama kompetisi</span>
                        <span class="tag tag-blue" id="prevKategori">{{ config('tempa.kategori')[0] }}</span>
                    </div>
                    <h3 class="preview-title" id="prevJudul">Judul tim atau ide kamu</h3>
                    <div class="roles-label">KETERAMPILAN YANG DICARI</div>
                    <div class="preview-skills" id="prevSkills">
                        <span class="tag tag-amber">Belum ada skill dipilih</span>
                    </div>
                    <p class="preview-desc" id="prevDeskripsi">Calon anggota akan melihat peran, tenggat, dan tombol Ajukan Diri.</p>
                </div>
                <p class="preview-note">Setelah dipublikasikan, pengajuan masuk ke dashboard Kelola Calon Anggota dan dianalisis oleh Skill-Gap Analyzer.</p>
            </aside>
        </div>
    </main>

    <script>
        (function () {
            const $ = (id) => document.getElementById(id);

            const inputKompetisi = $('inputKompetisi');
            const inputKategori = $('inputKategori');
            const inputJudul = $('inputJudul');
            const inputDeskripsi = $('inputDeskripsi');
            const skillContainer = $('skillContainer');
            const prevSkills = $('prevSkills');
            const customSkillInput = $('customSkillInput');

            function updateTextPreview() {
                $('prevKompetisi').textContent = inputKompetisi.value || 'Nama kompetisi';
                $('prevKategori').textContent = inputKategori.value;
                $('prevJudul').textContent = inputJudul.value || 'Judul tim atau ide kamu';
                $('prevDeskripsi').textContent = inputDeskripsi.value || 'Calon anggota akan melihat peran, tenggat, dan tombol Ajukan Diri.';
            }

            function updateSkillsPreview() {
                const checked = Array.from(document.querySelectorAll('.skill-input:checked')).map((el) => el.value);
                $('skillCount').textContent = checked.length + ' dipilih';

                prevSkills.replaceChildren();
                const labels = checked.length ? checked : ['Belum ada skill dipilih'];
                labels.forEach((teks) => {
                    const span = document.createElement('span');
                    span.className = 'tag tag-amber';
                    span.textContent = teks; // textContent: aman dari injeksi HTML
                    prevSkills.appendChild(span);
                });
            }

            function addCustomSkill() {
                const val = customSkillInput.value.trim().slice(0, 80);
                if (!val) return;

                // Jika skill sudah ada (tanpa membedakan huruf besar/kecil), cukup centang saja.
                const sudahAda = Array.from(document.querySelectorAll('.skill-input'))
                    .find((el) => el.value.toLowerCase() === val.toLowerCase());

                if (sudahAda) {
                    sudahAda.checked = true;
                } else {
                    const label = document.createElement('label');
                    label.className = 'skill-checkbox';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.name = 'keterampilan[]';
                    checkbox.value = val;
                    checkbox.className = 'skill-input';
                    checkbox.checked = true;

                    const teks = document.createElement('span');
                    teks.textContent = val;

                    label.appendChild(checkbox);
                    label.appendChild(teks);
                    skillContainer.appendChild(label);
                }

                customSkillInput.value = '';
                updateSkillsPreview();
            }

            inputKompetisi.addEventListener('input', updateTextPreview);
            inputKategori.addEventListener('change', updateTextPreview);
            inputJudul.addEventListener('input', updateTextPreview);
            inputDeskripsi.addEventListener('input', updateTextPreview);
            skillContainer.addEventListener('change', updateSkillsPreview);
            $('addCustomSkillBtn').addEventListener('click', addCustomSkill);

            customSkillInput.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    addCustomSkill();
                }
            });

            updateTextPreview();
            updateSkillsPreview();
        })();
    </script>
    <script src="{{ asset('js/animations.js') }}" defer></script>
</body>
</html>
