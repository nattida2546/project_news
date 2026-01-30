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
            background-color: #9c0a0a;
            border-bottom: 2px solid #dee2e6;
        }
        .logo-font {
            font-family: 'Risque', cursive;
            font-size: 2.2rem;
            color: #ffffff;
        }
        .search-bar input { flex: 1; }
        .calendar-icon { min-width: 60px; }

        @media (max-width: 768px) {
            .logo-font { font-size: 1.8rem; }
        }
        @media (max-width: 576px) {
            .logo-font { font-size: 1.5rem; }
        }

        .main-nav {
            border-bottom: 2px solid #dee2e6;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(196, 196, 196, 0.05);
        }
        .main-nav .nav-link {
            color: #333;
            font-weight: 600;
            padding: 1rem 1.2rem;
        }
        .main-nav .nav-link:hover { color: #9c0a0a; }

        /* footer button UI */
        .footer-systems {
            background-color: #e8e8e8;
            padding: 25px 10px;
        }

        .footer-systems .system-box {
            width: 140px;
            height: 75px;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            padding: 10px;
            text-align: left;
            font-size: 0.85rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .footer-systems .system-title {
            font-size: 1rem;
        }

        .system-red { background-color: #ff3b30; }
        .system-purple { background-color: #6f3cd1; }
        .system-blue { background-color: #0667b3; }
        .system-pink { background-color: #d91b74; }
        .system-deeppink { background-color: #dc0dc1; }
        .system-indigo { background-color: #3e4da3; }
        .system-green { background-color: #0b7d75; }

        @media (max-width: 768px) {
            .footer-systems .system-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="top-header py-3">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6 text-center text-lg-start mb-3 mb-lg-0">
                        <h1 class="mb-0 fw-bold logo-font">คณะวิทยาศาสตร์และวิศวกรรมศาสตร์</h1>
                        <small class="text-white">ฝ่ายวิจัยและบริการวิชาการ</small>
                    </div>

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
                            class="btn btn-outline-light btn-lg calendar-icon me-2"
                            title="คลังข่าวย้อนหลัง">
                                <i class="fas fa-calendar-alt"></i>
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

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
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.news.category', 'ทุนการศึกษา') }}">ทุนวิจัย</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.contact') }}">ติดต่อเรา</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">
        @yield('content')
    </main>

    <div class="footer-systems">
        <div class="container d-flex flex-wrap justify-content-center gap-3">
           
            <a href="https://research.ku.ac.th/forest/Home.aspx" target="_blank" style="text-decoration: none;">
                 <div class="system-box system-red">
                ระบบสืบค้นข้อมูลงานวิจัย
                <div class="system-title">KU-Forest</div>
            </div>
            </a>
           
            <a href="https://www3.rdi.ku.ac.th/?p=1443" target="_blank" class="text-decoration-none">
                <div class="system-box system-purple">
                    ระบบงานวิจัยและงานสร้างสรรค์ มก.
                    <div class="system-title">KUR3</div>
                </div>
            </a>

            <a href="..." target="_blank" style="text-decoration: none;">
            <div class="system-box system-blue">
                ระบบติดตามงานวิจัย มก.
                <div class="system-title">Tracking</div>
            </div>
            </a>

            <a href="https://research.ku.ac.th/kur/login.aspx" target="_blank" style="text-decoration: none;">
            <div class="system-box system-pink">
                ระบบบริหารจัดการโครงการวิจัย
                <div class="system-title">KUR</div>
            </div>
            </a>

            <a href="https://www3.rdi.ku.ac.th/?p=35771" target="_blank" class="text-decoration-none">
            <div class="system-box system-deeppink">
                ระบบบริหารเงินอุดหนุนวิจัย
                <div class="system-title">KURX</div>
            </div>
            </a>

            <a href="https://www3.rdi.ku.ac.th/?page_id=4924" target="_blank" class="text-decoration-none">
            <div class="system-box system-indigo">
                ระบบสำนักงานอัตโนมัติ
                <div class="system-title">E-Office</div>
            </div>
            </a>

            <a href="...." target="_blank" style="text-decoration: none;">
                <div class="system-box system-green">
                ระบบฐานข้อมูลพัฒนาวิชาการ
                <div class="system-title">KUSERVICE</div>
            </div>
            </a>
            

        </div>
    </div>

    <footer class="text-center bg-dark text-white py-3 mt-auto">
        <p class="mb-0">&copy; จัดทำโดย ณัฐธิดา เพ็งน้ำคำ นันทิตา ไชยยงค์ พรรณรา ไชยโคตร</p><br>
        <p class="mb-0">สาขาวิศวกรรมคอมพิวเตอร์</p><br>
        <p class="mb-0">คณะวิทยาศาสตร์และวิศวกรรมศาสตร์</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
