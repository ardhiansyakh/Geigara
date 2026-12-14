<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Konsol pemantauan laju radiasi Geiger-Muller dan lingkungan ruang tunggu radiologi secara waktu nyata.">
    <title>Konsol Monitoring Radiasi, Geigara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@400;500&family=Atkinson+Hyperlegible+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/geigara.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <div class="container topbar__inner">
                <div class="brand-group">
                    <a href="{{ route('dashboard') }}" class="wordmark" aria-label="Geigara Beranda Konsol">
                        <svg class="wordmark__mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none"/>
                            <path d="M12 3v5M4.2 16.5l4.3-2.5M19.8 16.5l-4.3-2.5"/>
                        </svg>
                        <span>Geigara</span>
                    </a>

                    <span class="topbar__divider" aria-hidden="true"></span>

                    <div class="topbar__context">
                        <span class="topbar__title">Ruang Tunggu Radiologi, Sensor Geiger-Muller ESP32</span>
                        <span id="esp-status-indicator" class="sensor-pill" role="status" aria-live="polite">
                            <span id="esp-dot" class="sensor-dot" aria-hidden="true"></span>
                            <span id="esp-status-text">Alat ESP32 belum terhubung</span>
                        </span>
                    </div>
                </div>

                <div class="topbar__right">
                    <div class="clock-box" aria-label="Waktu konsol">
                        <span id="live-date" class="clock-box__date">Memuat tanggal&hellip;</span>
                        <span class="clock-box__time">
                            <span id="clock-hours">00</span>:<span id="clock-minutes">00</span>:<span id="clock-seconds" class="clock-box__sec">00</span>
                            <span class="clock-box__tz">WIB</span>
                        </span>
                    </div>

                    <div class="operator-bar">
                        <div class="operator-meta">
                            <div class="operator-meta__row">
                                <span>{{ Auth::user()->user ?? (Auth::user()->username ?? 'Admin') }}</span>
                                @if (Auth::user()->isAdmin())
                                    <span class="chip chip--accent">Admin</span>
                                @else
                                    <span class="chip">User biasa</span>
                                @endif
                            </div>
                            <span class="operator-meta__handle">&#64;{{ Auth::user()->user ?? (Auth::user()->username ?? 'admin') }}</span>
                        </div>

                        @if (Auth::user()->isAdmin())
                            <button type="button" onclick="openUserModal()" class="btn btn--sm" title="Kelola pengguna dan hak akses">
                                <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                <span class="btn__label-desktop">Kelola user</span>
                            </button>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn--quiet btn--sm" title="Keluar dari akun">
                                <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                <span class="btn__label-desktop">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="container main-console">
            <h1 class="visually-hidden">Konsol Monitoring Radiasi Ruang Tunggu Radiologi</h1>

            @if (session('success'))
                <div id="flash-alert" class="alert-bar alert-bar--ok" role="status">
                    <div class="alert-bar__content">
                        <span class="alert-bar__desc">{{ session('success') }}</span>
                    </div>
                    <button type="button" class="alert-bar__close" aria-label="Tutup notifikasi"
                        onclick="document.getElementById('flash-alert').hidden = true">
                        <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div id="flash-error" class="alert-bar alert-bar--bad" role="alert">
                    <div class="alert-bar__content">
                        <span class="alert-bar__desc">{{ session('error') }}</span>
                    </div>
                    <button type="button" class="alert-bar__close" aria-label="Tutup pesan kesalahan"
                        onclick="document.getElementById('flash-error').hidden = true">
                        <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <div id="status-alert-banner" class="alert-bar" role="alert" hidden>
                <div class="alert-bar__content">
                    <strong id="banner-title" class="alert-bar__title"></strong>
                    <span id="banner-desc" class="alert-bar__desc"></span>
                </div>
                <span id="banner-badge" class="chip chip--lg"></span>
            </div>

            <!-- SIGNATURE BENCH: Calibrated Geiger-Muller Readout + DHT22 Environment -->
            <section aria-label="Pembacaan instrumen saat ini">
                <div class="panels bench-grid">
                    <div id="card-status-box" class="dosimeter-lead">
                        <div class="dosimeter-lead__head">
                            <div class="dosimeter-lead__title">
                                <span class="panel-label">Laju radiasi ruang tunggu</span>
                                <span class="panel-sub">Tabung Geiger-Muller, ambang normal di bawah 50 CPM</span>
                            </div>
                            <span id="status-badge" class="chip chip--lg" role="status">
                                <span id="status-text">Alat offline</span>
                            </span>
                        </div>

                        <div class="dosimeter-readout">
                            <div class="reading-primary">
                                <span id="cpm-value" class="reading-figure reading-figure--muted">N/A</span>
                                <span class="reading-unit">CPM</span>
                            </div>

                            <div class="reading-secondary">
                                <span class="panel-sub">Konversi dosis</span>
                                <span class="reading-secondary__val"><span id="radiation-value">N/A</span>&nbsp;µSv/h</span>
                            </div>
                        </div>

                        <p id="status-desc" class="dosimeter-desc">
                            Alat deteksi (ESP32, sensor GM, DHT22) tidak terhubung. Konsol tidak membuat angka pembacaan secara mandiri.
                        </p>

                        <div class="scale-meter" aria-label="Skala laju radiasi 0 hingga 300 CPM">
                            <div class="scale-meter__track">
                                <div id="radiation-progress" class="scale-meter__fill"></div>
                            </div>
                            <div class="scale-meter__ticks">
                                <span>0</span>
                                <span>50 Aman</span>
                                <span>150 Waspada</span>
                                <span>300+ CPM</span>
                            </div>
                        </div>
                    </div>

                    <div class="env-stack">
                        <div class="env-cell">
                            <div class="env-cell__top">
                                <span class="panel-label">Suhu ruangan</span>
                                <span class="chip chip--cool">DHT22</span>
                            </div>

                            <div class="env-cell__reading">
                                <span id="temp-value" class="env-figure env-figure--muted">N/A</span>
                                <span class="env-unit">°C</span>
                            </div>

                            <div class="env-cell__foot">
                                <span>Konversi <strong class="measured text-ink"><span id="temp-f-value">N/A</span>&nbsp;°F</strong></span>
                                <span id="temp-status-text" class="text-muted">Menunggu alat</span>
                            </div>
                        </div>

                        <div class="env-cell">
                            <div class="env-cell__top">
                                <span class="panel-label">Kelembapan udara</span>
                                <span class="panel-sub">Ideal 45% sampai 70%</span>
                            </div>

                            <div class="env-cell__reading">
                                <span id="humidity-value" class="env-figure env-figure--muted">N/A</span>
                                <span class="env-unit">% RH</span>
                            </div>

                            <div class="env-cell__foot">
                                <span>Kondisi udara</span>
                                <span id="humidity-status-text" class="text-muted">Menunggu alat</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TELEMETRY CHARTS: Single Y-Axis Small Multiples -->
            <section aria-label="Grafik tren sensor waktu nyata">
                <div class="panels charts-grid">
                    <div class="chart-panel">
                        <div class="chart-panel__head">
                            <div>
                                <h2 class="chart-panel__title">Tren laju radiasi</h2>
                                <p class="panel-sub">Riwayat pembacaan CPM yang dikirim ESP32</p>
                            </div>
                            <span class="chart-legend-item">
                                <span class="chart-swatch" aria-hidden="true"></span>
                                <span>Radiasi (CPM)</span>
                            </span>
                        </div>
                        <div class="chart-canvas-wrap">
                            <canvas id="radiationChart" role="img" aria-label="Grafik garis laju radiasi dalam satuan CPM"></canvas>
                        </div>
                    </div>

                    <div class="chart-panel">
                        <div class="chart-panel__head">
                            <div>
                                <h2 class="chart-panel__title">Tren suhu ruangan</h2>
                                <p class="panel-sub">Sumbu terpisah agar skala temperatur terbaca akurat</p>
                            </div>
                            <span class="chart-legend-item">
                                <span class="chart-swatch chart-swatch--temp" aria-hidden="true"></span>
                                <span>Suhu (°C)</span>
                            </span>
                        </div>
                        <div class="chart-canvas-wrap">
                            <canvas id="tempChart" role="img" aria-label="Grafik garis suhu ruangan dalam derajat Celsius"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SENSOR AUDIT LOG TABLE -->
            <section class="log-section" aria-label="Log data sensor">
                <div class="section-bar">
                    <div class="section-bar__copy">
                        <h2>Log data sensor</h2>
                        <p class="panel-sub">Rekaman tersimpan otomatis ke database setiap kali ESP32 mengirim pembacaan.</p>
                    </div>
                    <div class="section-bar__actions">
                        <button type="button" onclick="exportToCSV()" class="btn btn--sm">
                            <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Ekspor CSV</span>
                        </button>

                        @if (Auth::user()->isAdmin())
                            <button type="button" onclick="clearAllData()" class="btn btn--danger btn--sm"
                                title="Kosongkan seluruh data di database">
                                <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                </svg>
                                <span>Kosongkan data</span>
                            </button>
                        @else
                            <span class="chip" title="Hanya Administrator yang dapat mengosongkan riwayat data">
                                Mode lihat saja
                            </span>
                        @endif
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Waktu</th>
                                <th scope="col">Radiasi</th>
                                <th scope="col">Dosis</th>
                                <th scope="col">Status</th>
                                <th scope="col">Suhu</th>
                                <th scope="col">Kelembapan</th>
                            </tr>
                        </thead>
                        <tbody id="telemetry-table-body">
                            <tr>
                                <td colspan="7" class="data-table__empty">
                                    Belum ada data dari ESP32. Hubungkan perangkat sensor untuk mulai merekam pembacaan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="log-meta-bar">
                    <span>Terakhir diperbarui: <strong id="last-update-time" class="measured">Belum ada data</strong></span>
                    <span>Interval pembaruan <strong class="measured">1,5 detik</strong></span>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="container site-footer__inner">
                <span>© 2026 THE INOTS, Sistem Monitoring Radiasi Ruang Tunggu Radiologi</span>
                <span>Sensor Geiger-Muller ESP32, satuan Counts Per Minute (CPM)</span>
            </div>
        </footer>
    </div>

    @if (Auth::user()->isAdmin())
        <div id="user-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="user-modal-title">
            <div class="modal-dialog">
                <div class="modal-dialog__head">
                    <div>
                        <h3 id="user-modal-title">Manajemen pengguna dan hak akses</h3>
                        <p class="panel-sub">Atur peran Administrator dan pengguna biasa secara langsung.</p>
                    </div>
                    <button type="button" class="alert-bar__close" onclick="closeUserModal()" aria-label="Tutup dialog">
                        <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div id="modal-alert" class="modal-alert" hidden></div>

                <div class="modal-dialog__body">
                    <div class="field__row">
                        <span class="panel-label">Daftar akun terdaftar</span>
                        <button type="button" onclick="loadUsersList()" class="btn btn--quiet btn--sm">
                            Muat ulang
                        </button>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Username</th>
                                    <th scope="col">Hak akses</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="user-list-tbody">
                                <tr>
                                    <td colspan="3" class="data-table__empty">Memuat daftar akun&hellip;</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="role-note">
                        <strong>Penjelasan hak akses</strong>
                        <ul>
                            <li><strong>Admin:</strong> Dapat mengosongkan riwayat data radiasi dan mengubah peran pengguna lain.</li>
                            <li><strong>User biasa:</strong> Hanya dapat melihat pembacaan, grafik, dan mengekspor riwayat log.</li>
                        </ul>
                    </div>
                </div>

                <div class="modal-dialog__foot">
                    <button type="button" onclick="closeUserModal()" class="btn btn--sm">Tutup</button>
                </div>
            </div>
        </div>
    @endif

    <script>
        const state = {
            chart: null,
            tempChart: null,
            historyRecords: [],
            lastId: 0,
        };

        function readToken(name) {
            return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // 1. Live digital instrument clock
        function updateClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            document.getElementById('live-date').innerText =
                `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
            document.getElementById('clock-hours').innerText = String(now.getHours()).padStart(2, '0');
            document.getElementById('clock-minutes').innerText = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('clock-seconds').innerText = String(now.getSeconds()).padStart(2, '0');
        }
        setInterval(updateClock, 1000);
        updateClock();

        // 2. Initialize single-axis charts using CSS tokens (no hardcoded hex)
        function initChart() {
            const cool = readToken('--color-cool');
            const accent = readToken('--color-accent');
            const rule = readToken('--color-rule');
            const muted = readToken('--color-muted');
            const paper2 = readToken('--color-paper-2');
            const ink = readToken('--color-ink');
            const monoFont = readToken('--font-outlier');

            const commonOptions = (unitLabel, minVal, maxVal) => ({
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: paper2,
                        titleColor: ink,
                        bodyColor: ink,
                        borderColor: rule,
                        borderWidth: 1,
                        padding: 10,
                        titleFont: { family: monoFont, size: 12 },
                        bodyFont: { family: monoFont, size: 12 }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { color: rule },
                        ticks: {
                            color: muted,
                            font: { family: monoFont, size: 11 },
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 7
                        }
                    },
                    y: {
                        suggestedMin: minVal,
                        suggestedMax: maxVal,
                        border: { display: false },
                        grid: { color: rule, lineWidth: 1 },
                        ticks: {
                            color: muted,
                            maxTicksLimit: 5,
                            font: { family: monoFont, size: 11 },
                            callback: val => `${val} ${unitLabel}`
                        }
                    }
                }
            });

            const radCtx = document.getElementById('radiationChart').getContext('2d');
            state.chart = new Chart(radCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Laju radiasi (CPM)',
                        data: [],
                        borderColor: cool,
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.2,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        pointBackgroundColor: cool
                    }]
                },
                options: commonOptions('CPM', 0, 100)
            });

            const tempCtx = document.getElementById('tempChart').getContext('2d');
            state.tempChart = new Chart(tempCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Suhu ruangan (°C)',
                        data: [],
                        borderColor: accent,
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.2,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        pointBackgroundColor: accent
                    }]
                },
                options: commonOptions('°C', 20, 40)
            });
        }

        // 3. Update radiation status UI
        function updateStatusUI(status, cpm, radiation) {
            const badge = document.getElementById('status-badge');
            const text = document.getElementById('status-text');
            const desc = document.getElementById('status-desc');
            const cardBox = document.getElementById('card-status-box');
            const banner = document.getElementById('status-alert-banner');
            const bannerTitle = document.getElementById('banner-title');
            const bannerDesc = document.getElementById('banner-desc');
            const bannerBadge = document.getElementById('banner-badge');
            const radProgress = document.getElementById('radiation-progress');

            const statusUpper = (status || 'AMAN').toUpperCase();

            if (statusUpper === 'AMAN') {
                badge.className = 'chip chip--lg chip--ok';
                cardBox.className = 'dosimeter-lead dosimeter-lead--ok';
                text.innerText = 'Aman';
                desc.innerText = 'Tingkat radiasi latar berada dalam batas normal untuk pasien dan pengunjung (di bawah 50 CPM).';
                radProgress.className = 'scale-meter__fill scale-meter__fill--ok';
                banner.hidden = true;
            } else if (statusUpper === 'WASPADA' || statusUpper === 'SEDANG') {
                badge.className = 'chip chip--lg chip--accent';
                cardBox.className = 'dosimeter-lead dosimeter-lead--warn';
                text.innerText = 'Waspada';
                desc.innerText = 'Tingkat radiasi meningkat pada rentang 50 sampai 150 CPM. Periksa ruang penyinaran.';
                radProgress.className = 'scale-meter__fill scale-meter__fill--warn';

                banner.hidden = false;
                banner.className = 'alert-bar alert-bar--warn';
                bannerTitle.innerText = 'Peringatan: status radiasi waspada';
                bannerDesc.innerText = `Laju radiasi terukur ${cpm} CPM (${radiation.toFixed(2)} µSv/h), melebihi batas latar normal 50 CPM.`;
                bannerBadge.className = 'chip chip--lg chip--accent';
                bannerBadge.innerText = 'Waspada';
            } else {
                badge.className = 'chip chip--lg chip--bad';
                cardBox.className = 'dosimeter-lead dosimeter-lead--bad';
                text.innerText = 'Berbahaya';
                desc.innerText = 'Radiasi tinggi di atas 150 CPM. Segera jalankan protokol evakuasi dan isolasi ruang tunggu.';
                radProgress.className = 'scale-meter__fill scale-meter__fill--bad';

                banner.hidden = false;
                banner.className = 'alert-bar alert-bar--bad';
                bannerTitle.innerText = 'Bahaya radiasi tinggi terdeteksi';
                bannerDesc.innerText = `Laju radiasi mencapai ${cpm} CPM (${radiation.toFixed(2)} µSv/h). Gunakan pelindung timbal dan lakukan evakuasi.`;
                bannerBadge.className = 'chip chip--lg chip--bad';
                bannerBadge.innerText = 'Berbahaya';
            }

            const ratio = Math.min(1, Math.max(0.02, cpm / 300));
            radProgress.style.transform = `scaleX(${ratio})`;
        }

        // 4. Disconnected / offline instrument state
        function setDisconnectedState(lastData) {
            const indicator = document.getElementById('esp-status-indicator');
            const espDot = document.getElementById('esp-dot');
            const espText = document.getElementById('esp-status-text');
            indicator.className = 'sensor-pill sensor-pill--offline';
            espDot.className = 'sensor-dot sensor-dot--offline';
            espText.innerText = 'ESP32 offline (tidak terhubung)';

            const badge = document.getElementById('status-badge');
            const text = document.getElementById('status-text');
            const desc = document.getElementById('status-desc');
            const cardBox = document.getElementById('card-status-box');
            const banner = document.getElementById('status-alert-banner');
            const radProgress = document.getElementById('radiation-progress');

            badge.className = 'chip chip--lg';
            cardBox.className = 'dosimeter-lead';
            text.innerText = 'Alat offline';
            desc.innerText = 'Alat deteksi (ESP32, sensor GM, DHT22) tidak terhubung. Konsol tidak membuat angka pembacaan secara mandiri.';
            radProgress.className = 'scale-meter__fill';
            radProgress.style.transform = 'scaleX(0)';
            if (banner) banner.hidden = true;

            const cpmEl = document.getElementById('cpm-value');
            cpmEl.innerText = 'N/A';
            cpmEl.className = 'reading-figure reading-figure--muted';
            document.getElementById('radiation-value').innerText = 'N/A';

            const tempEl = document.getElementById('temp-value');
            tempEl.innerText = 'N/A';
            tempEl.className = 'env-figure env-figure--muted';
            document.getElementById('temp-f-value').innerText = 'N/A';
            const tempStatusEl = document.getElementById('temp-status-text');
            tempStatusEl.innerText = 'Alat tidak terhubung';
            tempStatusEl.className = 'text-muted';

            const humEl = document.getElementById('humidity-value');
            humEl.innerText = 'N/A';
            humEl.className = 'env-figure env-figure--muted';
            const humStatusEl = document.getElementById('humidity-status-text');
            humStatusEl.innerText = 'Alat tidak terhubung';
            humStatusEl.className = 'text-muted';

            const lastUpdateEl = document.getElementById('last-update-time');
            if (lastData && lastData.time) {
                lastUpdateEl.innerText = `${lastData.time} WIB (rekaman terakhir, perangkat offline)`;
            } else {
                lastUpdateEl.innerText = 'Perangkat belum pernah terhubung';
            }
        }

        function setEmptyState() {
            setDisconnectedState(null);
        }

        // 5. Prepend a sensor record to the audit log table
        function prependTableRow(item) {
            const tbody = document.getElementById('telemetry-table-body');
            if (tbody.children.length === 1 && tbody.children[0].querySelector('.data-table__empty')) {
                tbody.innerHTML = '';
            }

            const cpmVal = parseInt(item.cpm || item.raw || 0, 10);
            const radVal = Number(item.radiation || (cpmVal / 153.8)).toFixed(3);
            const statusUpper = (item.status || 'AMAN').toUpperCase();
            const dateVal = escapeHtml(item.date || (item.timestamp ? item.timestamp.split(' ')[0] : 'N/A'));
            const timeVal = escapeHtml(item.time || (item.timestamp ? item.timestamp.split(' ')[1] : 'N/A'));

            let statusChip = '<span class="chip chip--ok">Aman</span>';
            let cpmClass = 'measured text-ok';
            if (statusUpper === 'WASPADA' || statusUpper === 'SEDANG') {
                statusChip = '<span class="chip chip--accent">Waspada</span>';
                cpmClass = 'measured text-warn';
            } else if (statusUpper !== 'AMAN') {
                statusChip = '<span class="chip chip--bad">Berbahaya</span>';
                cpmClass = 'measured text-bad';
            }

            const tempStr = item.temperature !== null && item.temperature !== undefined
                ? `${Number(item.temperature).toFixed(1)} °C` : 'N/A';
            const humStr = item.humidity !== null && item.humidity !== undefined
                ? `${Number(item.humidity).toFixed(1)} %` : 'N/A';

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="measured">${dateVal}</td>
                <td class="measured text-ink">${timeVal}</td>
                <td class="${cpmClass}">${cpmVal} CPM</td>
                <td class="measured">${radVal} µSv/h</td>
                <td>${statusChip}</td>
                <td class="measured">${tempStr}</td>
                <td class="measured">${humStr}</td>
            `;
            tbody.insertBefore(tr, tbody.firstChild);

            while (tbody.children.length > 25) {
                tbody.removeChild(tbody.lastChild);
            }
        }

        // 6. Real-time polling every 1.5s
        async function fetchLatestData() {
            try {
                const response = await fetch('/api/data-sensor/latest');
                if (!response.ok) return;
                const result = await response.json();

                if (result.has_data && result.data && result.is_online) {
                    const indicator = document.getElementById('esp-status-indicator');
                    const espDot = document.getElementById('esp-dot');
                    const espText = document.getElementById('esp-status-text');
                    indicator.className = 'sensor-pill sensor-pill--online';
                    espDot.className = 'sensor-dot sensor-dot--online';
                    espText.innerText = 'ESP32 online, menerima data';

                    const data = result.data;
                    const cpmVal = parseInt(data.cpm || data.raw || 0, 10);
                    const radVal = Number(data.radiation || (cpmVal / 153.8));
                    document.getElementById('last-update-time').innerText = `${data.time} WIB (aktif)`;

                    const cpmEl = document.getElementById('cpm-value');
                    cpmEl.innerText = cpmVal;
                    cpmEl.className = 'reading-figure';
                    document.getElementById('radiation-value').innerText = radVal.toFixed(3);

                    updateStatusUI(data.status, cpmVal, radVal);

                    if (data.temperature !== null && data.temperature !== undefined) {
                        const temp = Number(data.temperature);
                        const tempEl = document.getElementById('temp-value');
                        tempEl.innerText = temp.toFixed(1);
                        tempEl.className = 'env-figure';
                        document.getElementById('temp-f-value').innerText = ((temp * 9 / 5) + 32).toFixed(1);

                        let tempDesc = 'Normal';
                        let tempCls = 'text-ok';
                        if (temp > 33) { tempDesc = 'Hangat'; tempCls = 'text-warn'; }
                        else if (temp < 20) { tempDesc = 'Sejuk'; tempCls = 'text-cool'; }
                        const tempStatusEl = document.getElementById('temp-status-text');
                        tempStatusEl.innerText = tempDesc;
                        tempStatusEl.className = tempCls;
                    }

                    if (data.humidity !== null && data.humidity !== undefined) {
                        const hum = Number(data.humidity);
                        const humEl = document.getElementById('humidity-value');
                        humEl.innerText = hum.toFixed(1);
                        humEl.className = 'env-figure';

                        let humDesc = 'Optimal';
                        let humCls = 'text-ok';
                        if (hum < 40) { humDesc = 'Kering'; humCls = 'text-warn'; }
                        else if (hum > 70) { humDesc = 'Lembap tinggi'; humCls = 'text-warn'; }
                        const humStatusEl = document.getElementById('humidity-status-text');
                        humStatusEl.innerText = humDesc;
                        humStatusEl.className = humCls;
                    }

                    if (data.id !== state.lastId) {
                        state.lastId = data.id;
                        prependTableRow(data);
                        state.historyRecords.unshift(data);

                        if (state.chart) {
                            state.chart.data.labels.push(data.time);
                            state.chart.data.datasets[0].data.push(cpmVal);
                            if (state.chart.data.labels.length > 20) {
                                state.chart.data.labels.shift();
                                state.chart.data.datasets[0].data.shift();
                            }
                            state.chart.update();
                        }

                        if (state.tempChart) {
                            state.tempChart.data.labels.push(data.time);
                            state.tempChart.data.datasets[0].data.push(
                                data.temperature !== null ? Number(data.temperature) : null
                            );
                            if (state.tempChart.data.labels.length > 20) {
                                state.tempChart.data.labels.shift();
                                state.tempChart.data.datasets[0].data.shift();
                            }
                            state.tempChart.update();
                        }
                    }
                } else {
                    setDisconnectedState(result.data);
                }
            } catch (err) {
                console.error('Gagal mengambil data sensor:', err);
                setDisconnectedState(null);
            }
        }

        // 7. Initial history fetch
        async function loadInitialHistory() {
            try {
                const res = await fetch('/api/data-sensor/history?limit=15');
                if (!res.ok) return;
                const result = await res.json();
                if (result.status === 'success' && result.data && result.data.length > 0) {
                    const tbody = document.getElementById('telemetry-table-body');
                    tbody.innerHTML = '';

                    const labels = [];
                    const cpmData = [];
                    const temps = [];

                    result.data.forEach(item => {
                        const cpmVal = parseInt(item.cpm || item.raw || 0, 10);
                        labels.push(item.time);
                        cpmData.push(cpmVal);
                        temps.push(item.temperature !== null ? Number(item.temperature) : null);
                        prependTableRow(item);
                        state.historyRecords.push(item);
                        state.lastId = Math.max(state.lastId, item.id);
                    });

                    if (state.chart) {
                        state.chart.data.labels = [...labels];
                        state.chart.data.datasets[0].data = cpmData;
                        state.chart.update();
                    }
                    if (state.tempChart) {
                        state.tempChart.data.labels = [...labels];
                        state.tempChart.data.datasets[0].data = temps;
                        state.tempChart.update();
                    }
                } else {
                    setEmptyState();
                }
            } catch (e) {
                console.error('Gagal memuat riwayat:', e);
                setEmptyState();
            }
        }

        // 8. Clear all records (Admin only)
        async function clearAllData() {
            if (!confirm('Apakah Anda yakin ingin mengosongkan seluruh riwayat data radiasi di database?')) return;

            try {
                await fetch('/api/data-sensor/clear', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                state.historyRecords = [];
                state.lastId = 0;

                const tbody = document.getElementById('telemetry-table-body');
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="data-table__empty">
                            Belum ada data dari ESP32. Hubungkan perangkat sensor untuk mulai merekam pembacaan.
                        </td>
                    </tr>
                `;

                if (state.chart) {
                    state.chart.data.labels = [];
                    state.chart.data.datasets[0].data = [];
                    state.chart.update();
                }
                if (state.tempChart) {
                    state.tempChart.data.labels = [];
                    state.tempChart.data.datasets[0].data = [];
                    state.tempChart.update();
                }

                setEmptyState();
            } catch (err) {
                console.error('Gagal mengosongkan data:', err);
                window.location.href = '/dashboard?clear=1';
            }
        }

        // 9. Export CSV
        function exportToCSV() {
            if (state.historyRecords.length === 0) {
                alert('Belum ada data untuk diekspor.');
                return;
            }

            let csv = 'Tanggal,Waktu,Radiasi (CPM),Dosis (uSv/h),Status,Suhu (C),Kelembapan (%)\r\n';
            state.historyRecords.forEach(r => {
                const cpmVal = r.cpm || r.raw || 0;
                const radVal = Number(r.radiation || (cpmVal / 153.8)).toFixed(3);
                const dateVal = r.date || (r.timestamp ? r.timestamp.split(' ')[0] : '');
                const timeVal = r.time || (r.timestamp ? r.timestamp.split(' ')[1] : '');
                csv += `"${dateVal}","${timeVal}","${cpmVal}","${radVal}","${r.status}","${r.temperature ?? ''}","${r.humidity ?? ''}"\r\n`;
            });

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `data_radiasi_cpm_${Date.now()}.csv`;
            a.click();
            URL.revokeObjectURL(url);
        }

        window.addEventListener('DOMContentLoaded', async () => {
            setEmptyState();
            initChart();
            await loadInitialHistory();
            await fetchLatestData();
            setInterval(fetchLatestData, 1500);
        });

        // Admin user management modal
        function openUserModal() {
            const modal = document.getElementById('user-modal');
            if (modal) {
                modal.classList.add('is-open');
                loadUsersList();
            }
        }

        function closeUserModal() {
            const modal = document.getElementById('user-modal');
            if (modal) modal.classList.remove('is-open');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeUserModal();
        });

        document.addEventListener('click', (e) => {
            const modal = document.getElementById('user-modal');
            if (modal && e.target === modal) closeUserModal();
        });

        async function loadUsersList() {
            const tbody = document.getElementById('user-list-tbody');
            if (!tbody) return;
            tbody.innerHTML = '<tr><td colspan="3" class="data-table__empty">Memuat daftar akun…</td></tr>';

            try {
                const res = await fetch('/admin/users');
                const result = await res.json();
                if (result.status === 'success' && result.data) {
                    tbody.innerHTML = '';
                    result.data.forEach(u => {
                        const safeUser = escapeHtml(u.username);
                        const tr = document.createElement('tr');

                        const roleBadge = u.is_admin
                            ? '<span class="chip chip--accent">Admin</span>'
                            : '<span class="chip">User biasa</span>';

                        let actionBtn = '';
                        if (u.is_current) {
                            actionBtn = '<span class="panel-sub">Akun aktif</span>';
                        } else if (u.is_admin) {
                            actionBtn = `<button type="button" onclick="changeRole('${safeUser}', 'user')" class="btn btn--quiet btn--sm">Turunkan ke user</button>`;
                        } else {
                            actionBtn = `<button type="button" onclick="changeRole('${safeUser}', 'admin')" class="btn btn--sm">Jadikan admin</button>`;
                        }

                        tr.innerHTML = `
                            <td class="measured text-ink">${safeUser}</td>
                            <td>${roleBadge}</td>
                            <td>${actionBtn}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                }
            } catch (err) {
                tbody.innerHTML = '<tr><td colspan="3" class="data-table__empty text-bad">Gagal memuat pengguna. Coba muat ulang.</td></tr>';
            }
        }

        async function changeRole(username, newRole) {
            const roleName = newRole === 'admin'
                ? 'Administrator (akses penuh)'
                : 'User biasa (lihat saja)';
            if (!confirm(`Ubah hak akses pengguna '${username}' menjadi ${roleName}?`)) return;

            try {
                const res = await fetch(`/admin/users/${encodeURIComponent(username)}/role`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ role: newRole })
                });

                const result = await res.json();
                const alertBox = document.getElementById('modal-alert');
                if (result.status === 'success') {
                    alertBox.className = 'modal-alert modal-alert--ok';
                    alertBox.textContent = result.message;
                    alertBox.hidden = false;
                    await loadUsersList();
                } else {
                    alertBox.className = 'modal-alert modal-alert--bad';
                    alertBox.textContent = result.message;
                    alertBox.hidden = false;
                }
                setTimeout(() => {
                    if (alertBox) alertBox.hidden = true;
                }, 5000);
            } catch (e) {
                alert('Gagal mengubah role pengguna: ' + e.message);
            }
        }
    </script>
</body>
</html>
