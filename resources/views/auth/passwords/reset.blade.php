<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ตั้งรหัสผ่านใหม่</title>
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
            border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            border: 1px solid rgba(255,255,255,0.14);
        }
        .glass-header { background: rgba(254,239,239,0.12); border-radius: 12px 12px 0 0; }
        .btn-accent { background:#088c29; color:#fff; border:none; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card glass-card shadow-lg" style="width:420px; max-width:96vw;">
        <div class="card-header glass-header text-center text-dark py-3">
            <h4 class="mb-0">ตั้งรหัสผ่านใหม่</h4>
        </div>

        <div class="card-body p-4">
            @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.reset.update') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">อีเมล</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">รหัสผ่านใหม่</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-accent w-100">ตั้งรหัสผ่านใหม่</button>
                <div class="text-center my-2">
                    <a href="{{ route('login') }}" class="btn btn-danger w-100 mb-3" style="background-color: #941f1f">กลับหน้าเข้าสู่ระบบ</a>
                    
                </div>
                
                
            </form>

            
        </div>
    </div>
</div>
</body>
</html>
