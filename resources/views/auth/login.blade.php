<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke konsol Geigara untuk memantau laju radiasi Geiger-Muller dan lingkungan ruang tunggu radiologi.">
    <title>Masuk, Geigara Monitoring Radiasi</title>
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
                <h1>Sistem Monitoring Radiasi Ruang Tunggu Radiologi</h1>
                <p class="auth-aside__lead">
                    Konsol pemantauan waktu nyata untuk sensor Geiger-Muller dan lingkungan DHT22 berbasis ESP32.
                </p>

                <dl class="spec-list">
                    <div class="spec-list__row">
                        <dt>Batas aman radiasi latar</dt>
                        <dd class="text-ok">&lt; 50 CPM</dd>
                    </div>
                    <div class="spec-list__row">
                        <dt>Ambang waspada</dt>
                        <dd class="text-warn">50 sampai 150 CPM</dd>
                    </div>
                    <div class="spec-list__row">
                        <dt>Ambang berbahaya</dt>
                        <dd class="text-bad">&gt; 150 CPM</dd>
                    </div>
                    <div class="spec-list__row">
                        <dt>Rentang kelembapan ideal</dt>
                        <dd>45% sampai 70% RH</dd>
                    </div>
                </dl>
            </div>

            <p class="panel-sub">THE INOTS, Unit Pemantauan Radiologi</p>
        </aside>

        <main class="auth-main">
            <div class="auth-panel">
                <div class="auth-panel__head">
                    <h2>Masuk ke konsol</h2>
                    <p class="auth-panel__sub">Gunakan username dan password akun operator Anda.</p>
                </div>

                @if(session('success'))
                    <div class="alert-bar alert-bar--ok" role="status">
                        <div class="alert-bar__content">
                            <span class="alert-bar__desc">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-bar alert-bar--bad" role="alert">
                        <div class="alert-bar__content">
                            <span class="alert-bar__title">Gagal masuk ke sistem</span>
                            <ul class="error-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="form-stack">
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
                            placeholder="Masukkan username"
                            class="field__input"
                            @if($errors->has('username')) aria-invalid="true" @endif
                        >
                    </div>

                    <div class="field">
                        <div class="field__row">
                            <label for="password" class="field__label">Password</label>
                            <a href="{{ route('password.forgot') }}" class="inline-link inline-link--xs">Lupa password?</a>
                        </div>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan password"
                            class="field__input"
                            @if($errors->has('password')) aria-invalid="true" @endif
                        >
                    </div>

                    <label class="check-row">
                        <input id="remember" name="remember" type="checkbox">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="btn btn--primary btn--full">
                        Masuk ke dashboard
                    </button>
                </form>

                <div class="auth-foot">
                    <span>Belum memiliki akun?</span>
                    <a href="{{ route('register') }}" class="inline-link">Daftar di sini</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
