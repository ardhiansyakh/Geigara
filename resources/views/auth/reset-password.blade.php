<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Atur ulang password baru untuk akun konsol Geigara.">
    <title>Password Baru, Geigara Monitoring Radiasi</title>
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
                <h1>Tetapkan password baru</h1>
                <p class="auth-aside__lead">
                    Password baru langsung menggantikan kredensial lama dan dapat langsung dipakai masuk ke konsol monitoring.
                </p>
            </div>

            <p class="panel-sub">THE INOTS, Unit Pemantauan Radiologi</p>
        </aside>

        <main class="auth-main">
            <div class="auth-panel">
                <div class="auth-panel__head">
                    <h2>Password baru</h2>
                    <p class="auth-panel__sub">Masukkan dan ulangi password baru untuk akun Anda.</p>
                </div>

                @if($errors->any())
                    <div class="alert-bar alert-bar--bad" role="alert">
                        <div class="alert-bar__content">
                            <span class="alert-bar__title">Gagal memperbarui password</span>
                            <ul class="error-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST" class="form-stack">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div class="field">
                        <label for="password" class="field__label">Password baru</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
                            autofocus
                            placeholder="Minimal 4 karakter"
                            class="field__input"
                            @if($errors->has('password')) aria-invalid="true" @endif
                        >
                    </div>

                    <div class="field">
                        <label for="password_confirmation" class="field__label">Ulangi password baru</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            placeholder="Ketik ulang password baru"
                            class="field__input"
                        >
                    </div>

                    <button type="submit" class="btn btn--primary btn--full">
                        Simpan password baru
                    </button>
                </form>

                <div class="auth-foot">
                    <a href="{{ route('login') }}" class="inline-link">Kembali ke halaman login</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
