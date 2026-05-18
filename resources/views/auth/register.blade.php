<!DOCTYPE html>
<html>
<head>
    <title>KPOP Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card border-0 shadow-lg p-4" style="width:380px; border-radius:14px">

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">KPOP Store</h3>
            <p class="text-muted small mb-0">Buat akun baru</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label small text-muted">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control shadow-sm"
                       placeholder="Masukkan nama" required>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small text-muted">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control shadow-sm"
                       placeholder="Masukkan email" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small text-muted">Password</label>
                <input type="password" name="password"
                       class="form-control shadow-sm"
                       placeholder="Masukkan password" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small text-muted">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control shadow-sm"
                       placeholder="Ulangi password" required>
            </div>

            <div class="d-grid mb-3">
                <button class="btn btn-dark shadow-sm">
                    Daftar
                </button>
            </div>

            <div class="text-center">
                <small class="text-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-dark">
                        Login disini
                    </a>
                </small>
            </div>

        </form>

    </div>

</div>

</body>
</html>
