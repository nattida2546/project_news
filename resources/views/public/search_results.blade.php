@extends('layouts.public')

@section('content')
<div class="container my-5">

    {{-- 🔍 หัวข้อผลการค้นหา --}}
    <h2 class="mb-4 text-center fw-bold">
        ผลการค้นหา 
        @if(!empty($searchTerm))
            <span class="text-danger">"{{ $searchTerm }}"</span>
        @endif
    </h2>

    {{-- ❌ ถ้าไม่พบผลลัพธ์ --}}
    @if($results->isEmpty())
        <div class="text-center p-5 bg-light rounded shadow-sm">
            <h4>ไม่พบผลการค้นหา</h4>
            <p class="text-muted">ไม่มีข่าวที่ตรงกับคำค้นหาของคุณ</p>
        </div>
    @else
        {{-- ✅ แสดงผลลัพธ์ที่ค้นพบ --}}
        <div class="row g-4">
            @foreach ($results as $news)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden news-card">

                        {{-- 🖼️ รูปภาพข่าว --}}
                        @if($news->image)
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $news->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $news->title }}" 
                                     style="height: 200px; object-fit: cover;">
                                @if($news->subcategory || $news->category)
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                                        {{ $news->subcategory ?? $news->category }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                                <span class="fw-bold text-muted">
                                    {{ $news->subcategory ?? $news->category ?? 'ไม่มีหมวดหมู่' }}
                                </span>
                            </div>
                        @endif

                        {{-- 📰 เนื้อหาภายในการ์ด --}}
                        <div class="card-body d-flex flex-column">

                            {{-- 🧾 ชื่อข่าว --}}
                            <p class="fw-bold mb-2 text-dark">{{ $news->title }}</p>

                            {{-- 📅 วันที่ + ปุ่มอ่านเพิ่มเติม --}}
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

        {{-- 📄 ตัวแบ่งหน้า --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $results->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    @endif
</div>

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
