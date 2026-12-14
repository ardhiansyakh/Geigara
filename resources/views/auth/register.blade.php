<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar akun baru untuk mengakses konsol pemantauan radiasi Geigara.">
    <title>Daftar Akun, Geigara Monitoring Radiasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@400;500&family=Atkinson+Hyperlegible+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/geigara.css">
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-aside" aria-label="Informasi instrumen Geigara">
            <a href="{{ route('login') }}" class="wordmark" aria-label="Geigara Beranda">
                <svg class="wordmark__mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <circle cx="12" cy="12" r="2.2" fill="currentColor" stroke="none"/>
                    <path d="M12 3v5M4.2 16.5l4.3-2.5M19.8 16.5l-4.3-2.5"/>
                </svg>
                <span>Geigara</span>
            </a>

            <div class="auth-aside__body">
                <h1>Buat akun operator pemantauan</h1>
                <p class="auth-aside__lead">
                    Akun baru otomatis mendapat akses lihat saja pada data radiasi, grafik, dan riwayat sensor. Administrator dapat menaikkan hak akses kapan saja.
                </p>

                <dl class="spec-list">
                    <div class="spec-list__row">
                        <dt>Hak akses awal</dt>
                        <dd>User biasa (lihat saja)</dd>
                    </div>
                    <div class="spec-list__row">
                        <dt>Sumber sensor</dt>
                        <dd>ESP32 Geiger-Muller, DHT22</dd>
                    </div>
                    <div class="spec-list__row">
                        <dt>Ekspor riwayat</dt>
                        <dd>CSV tersedia</dd>
                    </div>
                </dl>
            </div>

            <p class="panel-sub">THE INOTS, Unit Pemantauan Radiologi</p>
        </aside>

        <main class="auth-main">
            <div class="auth-panel">
                <div class="auth-panel__head">
                    <h2>Daftar akun baru</h2>
                    <p class="auth-panel__sub">Buat username dan password untuk mengakses dashboard.</p>
                </div>

                @if($errors->any())
                    <div class="alert-bar alert-bar--bad" role="alert">
                        <div class="alert-bar__content">
                            <span class="alert-bar__title">Pendaftaran belum berhasil</span>
                            <ul class="error-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" class="form-stack">
                    @csrf

                    <div class="field">
                        <label for="username" class="field__label">Username</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            autocomplete="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            placeholder="Contoh: operator1"
                            class="field__input"
                            @if($errors->has('username')) aria-invalid="true" @endif
                        >
                    </div>

                    <div class="field">
                        <div class="field__row">
                            <label for="name" class="field__label">Nama lengkap</label>
                            <span class="field__hint">Opsional</span>
                        </div>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            autocomplete="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Operator Rumah Sakit"
                            class="field__input"
                        >
                    </div>

                    <div class="field">
                        <label for="password" class="field__label">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
                            placeholder="Minimal 4 karakter"
                            class="field__input"
                            @if($errors->has('password')) aria-invalid="true" @endif
                        >
                    </div>

                    <div class="field">
                        <label for="password_confirmation" class="field__label">Konfirmasi password</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            placeholder="Ketik ulang password"
                            class="field__input"
                        >
                    </div>

                    <button type="submit" class="btn btn--primary btn--full">
                        Daftar dan masuk
                    </button>
                </form>

                <div class="auth-foot">
                    <span>Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="inline-link">Masuk di sini</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
