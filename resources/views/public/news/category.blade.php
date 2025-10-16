@extends('layouts.public')

@section('content')
<div class="container my-5">

    {{-- 🔸 หัวข้อหมวดข่าว --}}
    <div class="text-center mb-4">
        <h3 class="fw-bold text-danger">
            <i class="fas fa-folder-open me-2"></i> {{ $category }}
        </h3>
        <div class="border-bottom border-2 border-danger w-25 mx-auto mt-2"></div>
    </div>

    {{-- 📰 รายการข่าว --}}
    @if($allNews->isEmpty())
        <div class="alert alert-info text-center shadow-sm py-4">
            ยังไม่มีข่าวในหมวดหมู่นี้
        </div>
    @else
        <div class="row g-4">
            @foreach ($allNews as $news)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden news-card">

                        {{-- 🖼️ รูปข่าวหรือหมวดหมู่แทน --}}
                        @if($news->image)
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $news->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $news->title }}" 
                                     style="height:200px; object-fit:cover;">
                                
                                {{-- 🔖 แสดงหมวดย่อย ถ้าไม่มีให้ใช้หมวดหลักแทน --}}
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                                    {{ $news->subcategory ?? $news->category }}
                                </span>
                            </div>
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light border-bottom" 
                                 style="height:200px;">
                                <span class="fw-bold text-muted">
                                    {{ $news->subcategory ?? $news->category }}
                                </span>
                            </div>
                        @endif

                        {{-- 📝 เนื้อหาภายในการ์ด --}}
                        <div class="card-body d-flex flex-column">

                            {{-- 📰 ชื่อข่าว --}}
                            <p class="fw-bold mb-2 text-dark">
                                {{ $news->title }}
                            </p>

                           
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
            {{ $allNews->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    @endif
</div>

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
