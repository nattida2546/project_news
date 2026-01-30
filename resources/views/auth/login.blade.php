<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>เข้าสู่ระบบ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url("{{ asset('storage/backgrounds/มกฉกส.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Prompt', sans-serif;
        }
        .glass-card {
            background: rgba(254,239,239,0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.18);
        }
        .glass-header { background: rgba(254,239,239,0.25); border-radius: 15px 15px 0 0; }
        .btn-accent { background:#941f1f; color:#fff; border:none; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card glass-card shadow-lg" style="width:400px;">
        <div class="card-header glass-header text-center text-dark py-3">
            <h3>เข้าสู่ระบบ</h3>
        </div>
        <div class="card-body">
            @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-dark">อีเมล</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label text-dark">รหัสผ่าน</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-dark" for="remember">จดจำฉัน</label>
                    </div>
                    <a href="{{ route('password.reset') }}" class="text-decoration-none text-dark small">ลืมรหัสผ่าน?</a>
                </div>
                <button type="submit" class="btn btn-accent w-100">เข้าสู่ระบบ</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
