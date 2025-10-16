@extends('layouts.employee')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background-color:#182ba7;">
    <h4 class="text-white mb-0">จัดการแบนเนอร์ของคุณ</h4>
    <a href="{{ route('employee.banners.create') }}" class="btn btn-light text-success fw-bold">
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
                        <th>รูปภาพ</th>
                        <th>ข้อความกำกับ</th>
                        <th>ลิงก์</th>
                        <th>ระยะเวลาแสดงผล</th>
                        <th>สถานะ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $banner->image_path) }}" 
                                 alt="{{ $banner->alt_text }}" 
                                 class="img-thumbnail" 
                                 style="height: 60px; width: auto; object-fit: cover;">
                        </td>
                        <td>{{ $banner->alt_text ?? '-' }}</td>
                        <td>{{ $banner->link_url ?? '-' }}</td>
                        <td>
                            @if($banner->start_date)
                                {{ \Carbon\Carbon::parse($banner->start_date)->format('d/m/Y') }}
                                -
                                {{ $banner->end_date ? \Carbon\Carbon::parse($banner->end_date)->format('d/m/Y') : 'ไม่มีกำหนด' }}
                            @else
                                ไม่มีกำหนด
                            @endif
                        </td>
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
                        <td>
                            <a href="{{ route('employee.banners.edit', $banner->id) }}" 
                               class="btn btn-warning btn-sm text-dark">แก้ไข</a>

                            <form action="{{ route('employee.banners.destroy', $banner->id) }}" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('ต้องการลบแบนเนอร์นี้หรือไม่?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">ยังไม่มีแบนเนอร์ของคุณ</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
