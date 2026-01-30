<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข่าว - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f7f6;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #000000;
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

        /* Content */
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

        /* Dropdown */
        .custom-dropdown {
            background-color: #061733 !important;
            border: none;
            padding: 0;
        }
        .custom-dropdown .dropdown-item {
            color: #fff !important;
        }
        .custom-dropdown .dropdown-item:hover {
            background-color: #2a1970 !important;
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
                    <span>{{ Auth::user()->name ?? Auth::user()->firstname ?? 'Admin' }}</span>
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="{{ Request::is('admin/dashboard*') ? 'active' : '' }}">
                <i class="fas fa-chart-line fa-fw me-2"></i> รายงานภาพรวม
            </a>

            <div class="dropdown w-100 mt-2">
                <button class="btn w-100 text-start dropdown-toggle {{ Request::is('admin/news*') ? 'active' : '' }}"
                        type="button" id="dropdownNews" data-bs-toggle="dropdown" aria-expanded="false"
                        style="background-color:#000000; color:#fff; border:none;">
                    <i class="fas fa-newspaper fa-fw me-2"></i> จัดการข่าวสาร
                </button>
                <ul class="dropdown-menu w-100 custom-dropdown" aria-labelledby="dropdownNews">
                    <li>
                        <a class="dropdown-item text-white" href="{{ route('admin.news.index') }}">ทั้งหมด</a>
                    </li>
                    <li><hr class="dropdown-divider bg-light"></li>
                    @php
                        $categories = ['ประชาสัมพันธ์','งานวิจัย','บริการวิชาการ','นวัตกรรม','กิจกรรม','ทุนวิจัย'];
                    @endphp
                    @foreach($categories as $cat)
                        <li>
                            <a class="dropdown-item text-white" href="{{ route('admin.news.category', $cat) }}">
                                {{ $cat }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <a href="{{ route('admin.employees.index') }}" class="{{ Request::is('admin/employees*') ? 'active' : '' }}">
                <i class="fas fa-users fa-fw me-2"></i> จัดการเจ้าหน้าที่
            </a>

            <a href="{{ route('admin.banners.index') }}" class="{{ Request::is('admin/banners*') ? 'active' : '' }}">
                <i class="fas fa-tags fa-fw me-2"></i> จัดการแบนเนอร์
            </a>
            <a href="{{ route('admin.documents.index') }}" class="{{ Request::is('admin/documents*') ? 'active' : '' }}">
                <i class="fas fa-database fa-fw me-2"></i> คลังข้อมูล
            </a>

            <a href="{{ route('admin.summary.index') }}" class="{{ Request::is('admin/summary*') ? 'active' : '' }}">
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
