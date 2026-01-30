@extends('layouts.public')

@section('content')
<div class="container my-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    {{-- 📰 หัวข้อข่าว --}}
                    <h1 class="fw-bold mb-3 text-dark" style="font-size: 1.9rem; line-height: 1.4;">
                        {{ $news->title }}
                    </h1>

                    {{-- 📅 หมวดหมู่ / วันที่ / ผู้เขียน --}}
                    <div class="d-flex justify-content-between text-muted mb-4 border-bottom pb-3 flex-wrap">
                        <div>
                            <div class="mb-1">
                                <i class="fas fa-tag me-2 text-secondary"></i>
                                <strong>{{ $news->category }}</strong>
                                {{ $news->subcategory ? ' › ' . $news->subcategory : '' }}
                            </div>

                            <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                                <div>
                                    <i class="fas fa-user me-2 text-secondary"></i>
                                    {{ $news->employee->firstname ?? 'N/A' }} {{ $news->employee->lastname ?? '' }}
                                </div>
                                <div class="vr mx-1"></div>
                                <div>
                                    <i class="fas fa-clock me-2 text-secondary"></i>
                                    ประกาศเมื่อ:
                                    {{ $news->created_at->timezone('Asia/Bangkok')->translatedFormat('d F Y เวลา H:i') }} น.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 🖼️ รูปภาพข่าว หรือข้อความหมวดหมู่แทน --}}
                    @if(!empty($news->image))
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $news->image) }}" 
                                 class="img-fluid rounded shadow-sm border" 
                                 style="max-height: 480px; object-fit: cover;" 
                                 alt="{{ $news->title }}">
                        </div>
                    @else
                        <div class="text-center my-4 py-5 border rounded shadow-sm" style="background-color:#fff5f7;">
                            <h5 class="fw-bold text-dark mb-2">ข่าวหมวดหมู่: {{ $news->category }}</h5>
                            @if($news->subcategory)
                                <p class="text-muted mb-0">หมวดหมู่ย่อย: {{ $news->subcategory }}</p>
                            @endif
                        </div>
                    @endif

                    {{-- 🔗 ปุ่มแชร์ --}}
                    @php
                        $url = urlencode(request()->fullUrl());
                        $title = urlencode($news->title);
                    @endphp
                    <div class="mb-5 text-center">
                        <h5 class="fw-bold mb-3">แชร์ข่าวนี้</h5>
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank"
                               class="btn btn-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                               style="width:42px; height:42px;"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}" target="_blank"
                               class="btn btn-info rounded-circle shadow-sm text-white d-flex align-items-center justify-content-center"
                               style="width:42px; height:42px;"><i class="fab fa-twitter"></i></a>
                            <a href="https://social-plugins.line.me/lineit/share?url={{ $url }}" target="_blank"
                               class="btn btn-success rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                               style="width:42px; height:42px;"><i class="fab fa-line"></i></a>
                        </div>
                    </div>

                    {{-- 📝 เนื้อหาข่าว --}}
                   <div class="news-content">
                    {!! nl2br(e($news->content)) !!}
                     </div>

                    {{-- 🖼️ แกลเลอรี่ภาพ --}}
                    @if(!empty($news->activity_images))
                        <h4 class="mt-5 mb-3 border-start border-3 border-primary ps-3">แกลเลอรี่ภาพกิจกรรม</h4>
                        <div class="row g-2">
                            @foreach($news->activity_images as $img)
                                <div class="col-md-4 col-6">
                                    <a href="{{ asset('storage/' . $img) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $img) }}" 
                                             class="img-fluid rounded shadow-sm border"
                                             style="height: 150px; object-fit: cover;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- 📎 กรณีมีเอกสารและไม่มีเอกสารแนบ --}}
                    {{-- <div class="text-center mt-5">
                        <a href="{{ $news->document_path ? asset('storage/' . $news->document_path) : '#' }}" 
                           target="_blank"
                           class="btn btn-outline-primary px-4 py-2 shadow-sm"
                           id="downloadBtn">
                            <i class="fas fa-file-download me-2"></i> ดาวน์โหลดเอกสารแนบทั้งหมด
                        </a>
                    </div> --}}

                    {{-- 📎 ดาวน์โหลดเอกสารแนบ (แสดงเฉพาะเมื่อมีไฟล์) --}}
                    @if(!empty($news->document_path))
                        <div class="text-center mt-5">
                            <a href="{{ asset('storage/' . $news->document_path) }}" 
                            target="_blank"
                            class="btn btn-outline-primary px-4 py-2 shadow-sm"
                            id="downloadBtn">
                                <i class="fas fa-file-download me-2"></i> ดาวน์โหลดเอกสารแนบทั้งหมด
                            </a>
                        </div>
                    @endif


                    {{-- <div class="mt-5 me-2 text-secondary">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary px-4 py-2">
                            <i class="fas fa-arrow-left me-1"></i> กลับไปหน้าที่แล้ว
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>

        {{-- 🔸 Sidebar --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4 text-center p-3" style="background-color: #fff5f7;">
                @if($dean && $dean->profile_image)
                    <img src="{{ asset('storage/' . $dean->profile_image) }}" 
                         alt="Dean" class="rounded-circle mx-auto mb-3 border shadow-sm" 
                         style="width: 120px; height: 120px; object-fit: cover;">
                @else
                    <img src="https://placehold.co/120x120/FFC0CB/650000?text=Dean" 
                         alt="Dean" class="rounded-circle mx-auto mb-3 border shadow-sm" 
                         style="width: 120px; height: 120px; object-fit: cover;">
                @endif

                <h5 class="fw-bold text-danger mb-3">รองคณบดีฝ่ายวิจัยและบริการวิชาการ</h5>
                <p class="small text-muted mb-2">
                    {{ $dean->department ?? 'คณะวิทยาศาสตร์และวิศวกรรมศาสตร์ มหาวิทยาลัยเกษตรศาสตร์' }}
                </p>

                <a href="{{ route('public.request.create', $dean->id ?? 1) }}" class="btn btn-danger mt-2" >
                    <i class="fas fa-envelope"></i> ส่งคำร้อง
                </a>
            </div>

            {{-- 📰 ข่าวล่าสุด --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-danger text-white fw-bold">ข่าวล่าสุด</div>
                <div class="list-group list-group-flush">
                    @foreach($featuredNews as $item)
                        <a href="{{ route('public.news.show', $item->id) }}" 
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" 
                                     class="rounded me-3 shadow-sm border"
                                     style="width: 70px; height: 50px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center me-3 border rounded shadow-sm bg-light"
                                     style="width: 70px; height: 50px; font-size: 0.8rem;">
                                    {{ $item->category }}
                                </div>
                            @endif
                            <div class="small text-truncate">{{ $item->title }}</div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- 📢 ข่าวประชาสัมพันธ์ --}}
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">ข่าวประชาสัมพันธ์</div>
                <div class="list-group list-group-flush">
                    @foreach($announcementNews as $item)
                        <a href="{{ route('public.news.show', $item->id) }}" 
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" 
                                     class="rounded me-3 shadow-sm border"
                                     style="width: 70px; height: 50px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center me-3 border rounded shadow-sm bg-light"
                                     style="width: 70px; height: 50px; font-size: 0.8rem;">
                                    {{ $item->category }}
                                </div>
                            @endif
                            <div class="small text-truncate">{{ $item->title }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ SweetAlert แจ้งเตือนเมื่อไม่มีเอกสาร --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('downloadBtn');
    const hasFile = @json(!empty($news->document_path));

    btn.addEventListener('click', function (e) {
        if (!hasFile) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'ไม่มีเอกสารแนบ',
                text: 'ข่าวนี้ไม่มีเอกสารให้ดาวน์โหลด',
                confirmButtonText: 'ตกลง',
                confirmButtonColor: '#198754',
            });
        }
    });
});
</script>
@endsection
