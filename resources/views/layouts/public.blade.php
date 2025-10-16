<!DOCTYPE html> 
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Risque&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body { background-color: #fff; }
        .top-header {
            background-color: #F7A9A5;
            border-bottom: 2px solid #dee2e6;
        }
        .logo-font {
            font-family: 'Risque', cursive;
            font-size: 2.2rem;
            color: #650000;
        }
        .search-bar input { flex: 1; }
        .calendar-icon { min-width: 60px; }

        /* แท็บเล็ต */
        @media (max-width: 768px) {
            .logo-font { font-size: 1.8rem; }
        }
        /* มือถือ */
        @media (max-width: 576px) {
            .logo-font { font-size: 1.5rem; }
        }

        /* ✅ Navbar */
        .main-nav {
            border-bottom: 2px solid #dee2e6;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .main-nav .nav-link {
            color: #333;
            font-weight: 600;
            padding: 1rem 1.2rem;
        }
        .main-nav .nav-link:hover { color: #ff69b4; }
    </style>
</head>
<body>
    <header>
        <!-- ✅ Desktop: โลโก้ซ้าย + ค้นหาขวา | Mobile: โลโก้บน + ค้นหาล่าง -->
        <div class="top-header py-3">
            <div class="container">
                <div class="row align-items-center">
                    
                    <div class="col-12 col-lg-6 text-center text-lg-start mb-3 mb-lg-0">
                        <h1 class="mb-0 fw-bold logo-font">SCIENQ NEWS</h1>
                        <small class="text-dark">ข่าวสารและบริการวิชาการ</small>
                    </div>

                    <!-- ✅ ช่องค้นหา + ปฏิทิน -->
                    <div class="col-12 col-lg-6">
                        <form action="{{ route('public.search') }}" method="GET" class="d-flex search-bar justify-content-center justify-content-lg-end">
                            <input 
                                class="form-control form-control-lg me-2" 
                                type="search" 
                                name="q" 
                                placeholder="ค้นหา..." 
                                aria-label="Search" 
                                value="{{ request('q') }}" 
                                required>

                            <a href="{{ route('public.archive') }}" 
                            class="btn btn-outline-secondary btn-lg calendar-icon me-2" 
                            title="คลังข่าวย้อนหลัง">
                                <i class="fas fa-calendar-alt"></i>
                            </a>

                           <a href="{{ route('login') }}" 
                                class="btn btn-outline-secondary btn-lg user-icon" 
                                title="เข้าสู่ระบบ" 
                                target="_blank" 
                                rel="noopener noreferrer">
                                    <i class="fas fa-user"></i>
                            </a>

                        </form>
                    </div>


                </div>
            </div>
        </div>

        <!-- ✅ Navbar -->
        <nav class="main-nav navbar navbar-expand-lg navbar-light">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#navbarNav" aria-controls="navbarNav" 
                        aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.index') }}">หน้าแรก</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'ประชาสัมพันธ์') }}">ประชาสัมพันธ์</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'งานวิจัย') }}">งานวิจัย</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'บริการวิชาการ') }}">บริการวิชาการ</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'นวัตกรรม') }}">นวัตกรรม</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'กิจกรรม') }}">กิจกรรม</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'ทุนการศึกษา') }}">ทุนการศึกษา</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.contact') }}">ติดต่อเรา</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">
        @yield('content')
    </main>

    <footer class="text-center bg-dark text-white py-3 mt-auto">
        <p class="mb-0">&copy; {{ date('Y') }} SCIENQ NEWS</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>
