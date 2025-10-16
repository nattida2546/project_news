<!DOCTYPE html> 
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            /* ✅ พื้นหลังเป็นภาพมหาวิทยาลัย */
            background: url("{{ asset('storage/backgrounds/มกฉกส.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Prompt', sans-serif;
        }

        /* ✅ Glass Effect สำหรับการ์ด */
        .glass-card {
            background: rgba(254, 239, 239, 0.25); 
            backdrop-filter: blur(10px);          
            -webkit-backdrop-filter: blur(10px); 
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .glass-header {
            background: rgba(254, 239, 239, 0.25)ห;
            border-radius: 15px 15px 0 0;
        }

        .glass-header h3 {
            margin: 0;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card glass-card shadow-lg" style="width: 400px;">
        <div class="card-header glass-header text-center text-white">
            <h3>เข้าสู่ระบบ</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label text-dark">อีเมล</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label text-dark">รหัสผ่าน</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn w-100" style="background-color:#941f1f; color:white; font-weight:bold;">
    เข้าสู่ระบบ
</button>

            </form>
        </div>
    </div>
</div>
</body>
</html>
