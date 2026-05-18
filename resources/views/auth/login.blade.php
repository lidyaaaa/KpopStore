<!DOCTYPE html>
<html>
<head>
    <title>Login — KPOP Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f1f3f5">

<div class="container vh-100 d-flex align-items-center justify-content-center">

    <div class="card border-0 shadow-sm p-4" style="width:350px; border-radius:10px">

        <div class="text-center mb-4">
            <h4 class="fw-bold mb-1">KPOP Store</h4>
            <small class="text-muted">Silakan login ke akun kamu</small>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       class="form-control"
                       required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control"
                       required>
            </div>

            <button class="btn btn-dark w-100 mb-3">
                Login
            </button>

            <div class="text-center">
                <small class="text-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-dark fw-semibold">
                        Daftar sekarang
                    </a>
                </small>
            </div>

        </form>

    </div>

</div>

</body>
</html>
