@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-3 rounded shadow-sm" style="background-color:#ff69b4;">
    <h4 class="text-white mb-2 mb-md-0">จัดการแบนเนอร์หน้าแรก</h4>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-success text-white fw-bold mt-2 mt-md-0">
        + เพิ่มแบนเนอร์ใหม่
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th style="min-width: 180px;">รูปภาพ</th>
                        <th style="min-width: 200px;">ข้อความกำกับ</th>
                        <th style="min-width: 250px;">ลิงก์</th>
                        <th style="min-width: 180px;">ระยะเวลาแสดงผล</th>
                        <th style="min-width: 150px;">สถานะ</th>
                        <th style="min-width: 220px;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                    <tr style="vertical-align: middle;">
                        <td>
                            <div class="ratio ratio-16x9 mx-auto" style="max-width: 220px;">
                                <img src="{{ asset('storage/' . $banner->image_path) }}" 
                                     alt="{{ $banner->alt_text }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="object-fit: cover;">
                            </div>
                        </td>

                        <td class="text-wrap">{{ $banner->alt_text ?? '-' }}</td>
                        <td class="text-wrap" style="word-break: break-all;">{{ $banner->link_url ?? '-' }}</td>
                        <td>
                            @if($banner->start_date)
                                {{ $banner->start_date->format('d/m/Y') }} - 
                                {{ $banner->end_date ? $banner->end_date->format('d/m/Y') : 'ไม่มีกำหนด' }}
                            @else
                                ไม่มีกำหนด
                            @endif
                        </td>

                        <td>
                            @if (!$banner->is_active)
                                <span class="badge bg-secondary">ปิดใช้งาน</span>
                            @elseif ($banner->start_date && $banner->start_date->isFuture())
                                <span class="badge bg-warning text-dark">รอแสดงผล</span>
                            @elseif ($banner->end_date && $banner->end_date->isPast())
                                <span class="badge bg-danger">หมดอายุ</span>
                            @else
                                <span class="badge bg-success">กำลังแสดงผล</span>
                            @endif
                        </td>

                        {{-- ✅ ปรับคอลัมน์จัดการให้ขยายอัตโนมัติและเรียงปุ่มพอดี --}}
                        <td class="text-center align-middle">
                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 w-100" style="min-height: 60px;">
                                <a href="{{ route('admin.banners.edit', $banner->id) }}" 
                                   class="btn btn-warning btn-sm text-dark px-3 py-2 flex-fill" 
                                   style="min-width: 80px;">
                                   แก้ไข
                                </a>
                                
                                <form action="{{ route('admin.banners.destroy', $banner->id) }}" 
                                      method="POST" 
                                      class="flex-fill"
                                      onsubmit="return confirm('ต้องการลบแบนเนอร์นี้หรือไม่?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm px-3 py-2 w-100">
                                        ลบ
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
