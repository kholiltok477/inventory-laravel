<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Register Kasir — PT. Gagah Perkasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg-dark:#d7ccc8;
            --bg-mid:#a1887f;
            --bg-light:#efebe9;
            --card: rgba(255, 255, 255, 1);
            --accent-1: #5d4037;
            --accent-2: #8d6e63;
            --muted: rgba(0,0,0,0.65);
        }
        html,body{height:100%;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;}
        body{
            margin:0;
            background:
                radial-gradient(700px 330px at 8% 12%, rgba(93,64,55,0.06), transparent 8%),
                radial-gradient(500px 240px at 88% 88%, rgba(141,110,99,0.04), transparent 8%),
                linear-gradient(180deg,var(--bg-dark),var(--bg-mid));
            -webkit-font-smoothing:antialiased;
            color:#111827;
        }

        .center-wrap{min-height:100vh; display:flex; align-items:center; justify-content:center; padding:2rem;}
        .auth-card{ width:100%; max-width:540px; background: linear-gradient(180deg, var(--card), rgba(255,255,255,0.02)); border:1px solid rgba(255,255,255,0.06); border-radius:14px; padding:1.75rem; box-shadow: 0 10px 30px rgba(2,6,23,0.6); backdrop-filter: blur(6px); }

        .brand { font-weight:700; letter-spacing:0.3px; color:#111827; margin-bottom:0.75rem; display:flex; align-items:center; gap:.6rem; }
        .logo-dot{width:12px;height:12px;border-radius:50%; background:linear-gradient(90deg,var(--accent-1),var(--accent-2)); box-shadow:0 6px 18px rgba(4,22,40,0.45);}

        label.small-muted{font-size:.85rem;color:var(--muted);}    

        .form-control { background: rgba(255,255,255,0.9); border:1px solid #a1887f; color:#111827; }
        .form-control:focus{ box-shadow: 0 8px 30px rgba(4,22,40,0.25); border-color: rgba(11,97,179,0.7); }

        .btn-primary { background: linear-gradient(90deg,var(--accent-1),var(--accent-2)); border:none; font-weight:600; box-shadow: 0 8px 26px rgba(12,24,60,0.45); }

        .role-badge { display:inline-block; padding:.18rem .5rem; font-size:.75rem; background:rgba(255,255,255,0.9); border:1px solid #a1887f; border-radius:999px; color:#111827; }

        @media (max-width:540px){ .auth-card{ padding:1rem; border-radius:12px; } }
    </style>
</head>
<body>
    <div class="center-wrap">
        <div class="auth-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="brand">
                        <span class="logo-dot" aria-hidden="true"></span>
                        <span>PT. Gagah Perkasa</span>
                    </div>
                    <div class="label small-muted">Pendaftaran Kasir / Gudang</div>
                </div>
                <div class="role-badge">Kasir / Gudang</div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-3">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small-muted">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control @error('name') is-invalid @enderror" placeholder="Nama Anda">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small-muted">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') is-invalid @enderror" placeholder="nama@contoh.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small-muted">Password</label>
                    <div class="input-group">
                        <input id="password" type="password" name="password" required class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">👁</button>
                    </div>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label small-muted">Konfirmasi Password</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required class="form-control" placeholder="Konfirmasi password">
                </div>

                <div class="d-grid mb-2">
                    <button type="submit" class="btn btn-primary btn-lg">Daftar Sebagai Kasir</button>
                </div>

                <div class="small text-center text-muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></div>
            </form>

            <div style="text-align:center; color:rgba(0,0,0,0.72); margin-top:12px; font-size:.85rem">Pendaftaran hanya untuk Kasir/Gudang — Admin dibuat oleh administrator.</div>
        </div>
    </div>

    <script>
        (function(){
            const pwd = document.getElementById('password');
            const btn = document.getElementById('togglePassword');
            if(!pwd || !btn) return;
            btn.addEventListener('click', () => {
                const t = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
                pwd.setAttribute('type', t);
            });
        })();
    </script>
</body>
</html>
