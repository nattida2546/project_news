<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>เปลี่ยนรหัสผ่าน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url("{{ asset('storage/backgrounds/มกฉกส.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Prompt', sans-serif;
        }
        .glass-card {
            background: rgba(254, 239, 239, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255,255,255,0.18);
        }
        .glass-header {
            background: rgba(254, 239, 239, 0.12);
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card glass-card" style="width:420px;">
        <div class="card-header glass-header text-center text-dark py-3">
            <h4 class="mb-0">เปลี่ยนรหัสผ่าน</h4>
        </div>
        <div class="card-body p-4">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.change.post') }}">
                @csrf

                <div class="mb-3">
                    <label for="current_password" class="form-label text-dark">รหัสผ่านปัจจุบัน</label>
                    <input id="current_password" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label text-dark">รหัสผ่านใหม่</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">อย่างน้อย 8 ตัวอักษร ประกอบด้วยตัวอักษรและตัวเลข</div>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label text-dark">ยืนยันรหัสผ่านใหม่</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn w-100" style="background-color:#941f1f; color:white; font-weight:bold;">
                    บันทึกการเปลี่ยนรหัสผ่าน
                </button>
                <div class="text-center my-2">
                    <a href="{{ route('profile.show') }}" class="btn btn-white w-100 mb-3" style="background-color: #d1c70f; color: #fff; ">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
