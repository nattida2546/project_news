<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข่าว - Dean</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background-color: #f4f7f6;
            margin: 0;
            display: flex;
        }

        /* sidebar fix */
        .sidebar {
            width: 250px;
            background: #601010;
            color: #fff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar a {
            color: #ecf0f1;
            display: block;
            padding: 12px 15px;
            text-decoration: none;
            transition: background-color 0.2s, padding-left 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover {
            background: #b73d22;
            border-left: 3px solid #3498db;
            padding-left: 20px;
        }
        .sidebar a.active {
            background: #b73d22;
            border-left: 3px solid #e74c3c;
            font-weight: bold;
        }

        .main-content {
            flex-grow: 1;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
        }

        .content-wrapper {
            flex-grow: 1;
            padding: 2rem;
        }

        .logout-container {
            text-align: center; 
            padding: 1rem; 
            border-top: 1px solid #444; 
        }
    </style>
</head>
<body>

    
    <div class="sidebar p-3">
        <div>
            <div class="text-center mb-4">
                @if(Auth::check() && Auth::user()->profile_image)
                    <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" 
                        alt="profile" width="100" height="100" 
                        class="rounded-circle mb-2" 
                        style="object-fit: cover;">
                @else
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" 
                        alt="default profile" width="100" height="100" 
                        class="rounded-circle mb-2" 
                        style="object-fit: cover;">
                @endif
                <div>
                    <span>{{ Auth::user()->name ?? Auth::user()->firstname ?? 'Dean' }}</span>
                </div>
            </div>

            <a href="{{ route('dean.dashboard') }}" class="{{ Request::is('dean/dashboard*') ? 'active' : '' }}">
                <i class="fas fa-chart-line fa-fw me-2"></i> รายงานคำร้อง
            </a>


            <a href="{{ route('dean.requests.index') }}" class="{{ Request::is('dean/requests*') ? 'active' : '' }}">
                <i class="fas fa-file-alt fa-fw me-2"></i> คำร้อง
            </a>

            <a href="{{ route('profile.show') }}" class="{{ Request::is('profile') ? 'active' : '' }}">
                <i class="fas fa-gear fa-fw me-2"></i> ตั้งค่าโปรไฟล์
            </a>
        </div>

    
        <div class="logout-container">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger w-100">
                    <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
                </button>
            </form>
        </div>
    </div>


    <main class="main-content">
        <div class="content-wrapper">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
