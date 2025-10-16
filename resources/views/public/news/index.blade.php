@extends('layouts.public')

@section('content')

    {{-- 🖼️ ส่วนแบนเนอร์ Carousel --}}
    @if($banners->isNotEmpty())
    <div id="carouselExampleInterval" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner rounded shadow-sm overflow-hidden">
            @foreach($banners as $key => $banner)
                @php
                    $images = is_array($banner->image_path)
                        ? $banner->image_path
                        : (json_decode($banner->image_path, true) ?: [$banner->image_path]);
                    $firstImage = $images[0] ?? null;
                @endphp

                @if($firstImage)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" data-bs-interval="5000">
                    @if($banner->link_url)
                        <a href="{{ $banner->link_url }}" target="_blank">
                    @endif

                    <img src="{{ asset('storage/' . $firstImage) }}"
                         class="d-block w-100"
                         alt="{{ $banner->alt_text ?? 'banner' }}"
                         style="max-height: 400px; object-fit: cover;">

                    @if($banner->alt_text)
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                            <h5>{{ $banner->alt_text }}</h5>
                        </div>
                    @endif

                    @if($banner->link_url)
                        </a>
                    @endif
                </div>
                @endif
            @endforeach
        </div>

        {{-- ปุ่มเลื่อนแบนเนอร์ --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    @endif


    {{-- 🔹 แสดงข่าวแยกตามหมวดหมู่ --}}
    @foreach ($newsByCategory as $category => $newsItems)
        @if($newsItems->isNotEmpty())
        <section class="mb-5">
            {{-- หัวข้อหมวดข่าว --}}
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-2">
                @php
                    $icons = [
                        'ประชาสัมพันธ์' => 'fa-bullhorn',
                        'งานวิจัย' => 'fa-flask',
                        'บริการวิชาการ' => 'fa-handshake-angle',
                        'นวัตกรรม' => 'fa-lightbulb',
                        'กิจกรรม' => 'fa-calendar-check',
                    ];
                    $icon = $icons[$category] ?? 'fa-newspaper';
                @endphp
                <h2 class="h5 fw-bold text-danger mb-0">
                    <i class="fas {{ $icon }} me-2"></i> {{ $category }}
                </h2>
                <a href="{{ route('public.news.category', $category) }}" class="text-muted text-decoration-none small">
                    ดูทั้งหมด <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            {{-- ข่าวในหมวดหมู่นี้ --}}
            <div class="row g-4">
                @foreach ($newsItems as $news)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden news-card">

                        {{-- รูปภาพข่าว --}}
                        @if($news->image)
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $news->image) }}"
                                     class="card-img-top"
                                     alt="{{ $news->title }}"
                                     style="height: 200px; object-fit: cover;">

                                {{-- ✅ ถ้าไม่มีหมวดหมู่ย่อย ให้ใช้หมวดหมู่หลัก --}}
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                                    {{ $news->subcategory ?? $news->category }}
                                </span>
                            </div>
                        @else
                            {{-- ✅ ถ้าไม่มีรูป ให้แสดงชื่อหมวดหมู่ (หรือหมวดย่อยถ้ามี) --}}
                            <div class="d-flex align-items-center justify-content-center bg-light border-bottom" 
                                 style="height:200px;">
                                <span class="fw-bold text-muted">
                                    {{ $news->subcategory ?? $news->category }}
                                </span>
                            </div>
                        @endif

                        {{-- เนื้อหาภายในการ์ด --}}
                        <div class="card-body d-flex flex-column">
                            {{-- ชื่อข่าว --}}
                            <p class="fw-bold mb-2 text-dark">
                                {{ Str::limit($news->title, 80) }}
                            </p>
                            {{-- วันที่ + ปุ่มอ่านเพิ่มเติม --}}
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $news->created_at->timezone('Asia/Bangkok')->translatedFormat('d F Y') }}
                                </small>
                                <a href="{{ route('public.news.show', $news->id) }}" 
                                   class="btn btn-outline-danger btn-sm">
                                   <i class="fas fa-book-open me-1"></i> อ่านเพิ่มเติม
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    @endforeach

{{-- 🎨 เอฟเฟกต์ hover --}}
<style>
.news-card {
    transition: all 0.25s ease;
}
.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
</style>

@endsection
