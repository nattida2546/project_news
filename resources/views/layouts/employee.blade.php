<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข่าว - Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            background-color: #f4f7f6;
        }
        .sidebar {
            width: 250px;
            background: #150947;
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
            background: #34495e;
            border-left: 3px solid #3498db;
            padding-left: 20px;
        }
        .sidebar a.active {
            background: #34495e;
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

    <!-- Sidebar -->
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
                    <span class="fw-bold">{{ Auth::user()->firstname ?? 'Employee' }}</span>
                    <p class="small text-muted mb-0">
                        {{ Auth::user()->department ?? '-' }}
                    </p>
                </div>
            </div>

            <!-- Dashboard -->
            <a href="{{ route('employee.dashboard') }}" 
               class="{{ Request::is('employee/dashboard*') ? 'active' : '' }}">
                <i class="fas fa-chart-line fa-fw me-2"></i> รายงานภาพรวม
            </a>

@php
    $deptCategoryMap = [
        'ประชาสัมพันธ์'   => 'ประชาสัมพันธ์',
        'งานวิจัย'       => 'งานวิจัย',
        'บริการวิชาการ' => 'บริการวิชาการ',
        'นวัตกรรม'       => 'นวัตกรรม',
        'กิจกรรม'        => 'กิจกรรม',
        'ทุนวิจัย'       => 'ทุนวิจัย',
    ];
    $userDept = Auth::user()->department ?? null;
    $category = $deptCategoryMap[$userDept] ?? null;
@endphp

@if($category)
<a href="{{ route('employee.news.index', $category) }}" 
   class="{{ Request::is('employee/news*') ? 'active' : '' }}">
    <i class="fas fa-newspaper fa-fw me-2"></i> จัดการข่าวสาร: {{ $category }}
</a>
@endif

            <a href="{{ route('employee.banners.index') }}" 
               class="{{ Request::is('employee/banners*') ? 'active' : '' }}">
                <i class="fas fa-tags fa-fw me-2"></i> จัดการแบนเนอร์
            </a>

            <a href="{{ route('employee.documents.index') }}" 
               class="{{ Request::is('employee/documents*') ? 'active' : '' }}">
                <i class="fas fa-database fa-fw me-2"></i> คลังข้อมูล
            </a>

            <a href="{{ route('employee.summary.index') }}" 
               class="{{ Request::is('employee/summary*') ? 'active' : '' }}">
                <i class="fas fa-file-alt fa-fw me-2"></i> คลังข่าว
            </a>

            <a href="{{ route('profile.show') }}" class="{{ Request::is('profile') ? 'active' : '' }}">
                <i class="fas fa-gear fa-fw me-2"></i> ตั้งค่าโปรไฟล์
            </a>
        </div>

        <div class="logout-container">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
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
