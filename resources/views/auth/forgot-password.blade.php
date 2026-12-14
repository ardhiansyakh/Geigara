<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Buat tautan pengaturan ulang password akun operator Geigara.">
    <title>Lupa Password, Geigara Monitoring Radiasi</title>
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
                <h1>Pemulihan akses akun</h1>
                <p class="auth-aside__lead">
                    Masukkan username yang terdaftar untuk membuat token pengaturan ulang password akun Anda.
                </p>
            </div>

            <p class="panel-sub">THE INOTS, Unit Pemantauan Radiologi</p>
        </aside>

        <main class="auth-main">
            <div class="auth-panel">
                <div class="auth-panel__head">
                    <h2>Lupa password</h2>
                    <p class="auth-panel__sub">Masukkan username akun Anda untuk membuat tautan reset.</p>
                </div>

                @if (session('status'))
                    <div class="alert-bar alert-bar--ok" role="status">
                        <div class="alert-bar__content">
                            <span class="alert-bar__title">{{ session('status') }}</span>
                            @if (session('reset_url'))
                                <p class="alert-bar__desc">Klik tombol di bawah untuk membuat password baru:</p>
                                <div>
                                    <a href="{{ session('reset_url') }}" class="btn btn--sm">
                                        Buka halaman password baru
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-bar alert-bar--bad" role="alert">
                        <div class="alert-bar__content">
                            <span class="alert-bar__title">Permintaan belum berhasil</span>
                            <ul class="error-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST" class="form-stack">
                    @csrf

                    <div class="field">
                        <label for="username" class="field__label">Username akun</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            autocomplete="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            placeholder="Masukkan username akun Anda"
                            class="field__input"
                            @if($errors->has('username')) aria-invalid="true" @endif
                        >
                    </div>

                    <button type="submit" class="btn btn--primary btn--full">
                        Kirim tautan reset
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
