@extends('layouts.employee')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded bg-primary text-white">
    <h4 class="mb-0">ข่าวหมวดหมู่: {{ $category }}</h4>
    <a href="{{ route('employee.news.create', ['category' => $category]) }}" class="btn btn-light text-dark fw-bold">
        + เพิ่มข่าว
    </a>
</div>

<div class="mb-3">
    <a href="{{ url()->previous() }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> ย้อนกลับ
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <i class="fas fa-search"></i> ค้นหาข่าว
    </div>
    <div class="card-body">
        <form action="{{ route('employee.news.category', $category) }}" method="GET">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="ค้นหาจากหัวข้อข่าว..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">ค้นหา</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ลำดับ</th>
                    <th>รูปภาพ</th>
                    <th style="width: 35%;">หัวข้อข่าว</th> {{-- ✅ กำหนดความกว้าง --}}
                    <th>หมวดหมู่ย่อย</th>
                    <th>วันที่สร้าง</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}"
                                     alt="news image"
                                     class="rounded"
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <img src="https://placehold.co/60x60/EFEFEF/AAAAAA?text=No+Img"
                                     alt="no image" class="rounded">
                            @endif
                        </td>
                        {{-- ✅ จำกัดความกว้าง + บังคับตัดบรรทัด --}}
                        <td class="text-start" style="max-width: 300px; white-space: normal; word-break: break-word;">
                            {{ $item->title }}
                        </td>
                        <td>{{ $item->subcategory ?? '-' }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('employee.news.edit', $item->id) }}" class="btn btn-sm btn-warning">แก้ไข</a>
                            <form action="{{ route('employee.news.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('ลบข่าวนี้หรือไม่?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">ลบ</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">ไม่มีข่าวในหมวดนี้</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
