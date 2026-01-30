@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-3 rounded shadow-sm" style="background-color:#ff69b4;">
    <h4 class="text-white mb-2 mb-md-0">จัดการแบนเนอร์หน้าแรก</h4>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-light text-success fw-bold btn-sm px-3 py-1 mt-2 mt-md-0">
        + เพิ่มแบนเนอร์ใหม่
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 14%;">รูปภาพ</th>
                        <th style="width: 20%;">ข้อความกำกับ</th>
                        <th style="width: 20%;">ลิงก์</th>
                        <th style="width: 20%;">ระยะเวลาแสดงผล</th>
                        <th style="width: 10%;">สถานะ</th>
                        <th style="width: 8%;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                    <tr style="vertical-align: middle;">
                        {{-- ✅ รูปภาพ --}}
                        <td>
                            <img src="{{ asset('storage/' . $banner->image_path) }}" 
                                 alt="{{ $banner->alt_text }}" 
                                 class="img-thumbnail shadow-sm"
                                 style="max-height: 60px; width: auto; object-fit: cover;">
                        </td>

                        {{-- ✅ ข้อความกำกับ --}}
                        <td style="white-space: normal; word-wrap: break-word; font-size: 0.9rem;">
                            {{ $banner->alt_text ?? '-' }}
                        </td>

                        {{-- ✅ ลิงก์ --}}
                        <td style="white-space: normal; word-break: break-all; font-size: 0.9rem;">
                            @if($banner->link_url)
                                <a href="{{ $banner->link_url }}" target="_blank" class="text-decoration-none text-primary">
                                    {{ $banner->link_url }}
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        {{-- ✅ ช่วงเวลาแสดงผล --}}
                        <td style="white-space: normal; font-size: 0.9rem;">
                            @if($banner->start_date)
                                <div>
                                    <strong>เริ่ม:</strong> {{ \Carbon\Carbon::parse($banner->start_date)->format('d/m/Y') }}
                                </div>
                                <div>
                                    <strong>สิ้นสุด:</strong>
                                    {{ $banner->end_date ? \Carbon\Carbon::parse($banner->end_date)->format('d/m/Y') : 'ไม่มีกำหนด' }}
                                </div>
                            @else
                                <span class="text-muted">ไม่มีกำหนดเวลา</span>
                            @endif
                        </td>

                        {{-- ✅ สถานะ --}}
                        <td>
                            @if (!$banner->is_active)
                                <span class="badge bg-secondary">ปิดใช้งาน</span>
                            @elseif ($banner->end_date && \Carbon\Carbon::parse($banner->end_date)->isPast())
                                <span class="badge bg-danger">หมดอายุ</span>
                            @elseif ($banner->start_date && \Carbon\Carbon::parse($banner->start_date)->isFuture())
                                <span class="badge bg-warning text-dark">รอแสดงผล</span>
                            @else
                                <span class="badge bg-success">กำลังแสดงผล</span>
                            @endif
                        </td>

                        {{-- ✅ ปุ่มจัดการ --}}
                        <td style="width: 8%;">
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <a href="{{ route('admin.banners.edit', $banner->id) }}" 
                                   class="btn btn-warning btn-sm text-dark fw-bold px-2 py-1"
                                   style="font-size: 0.8rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.banners.destroy', $banner->id) }}" 
                                      method="POST" onsubmit="return confirm('ต้องการลบแบนเนอร์นี้หรือไม่?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold px-2 py-1"
                                            style="font-size: 0.8rem;">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">ยังไม่มีแบนเนอร์</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
