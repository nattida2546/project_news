@extends('layouts.employee')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded bg-success">
    <h4 class="text-white mb-0">
        <i class="fas fa-newspaper me-2"></i> ข่าวทั้งหมด
    </h4>
    <a href="{{ route('employee.news.create') }}"  class="btn btn-light text-success fw-bold btn-sm px-3 py-1">
        + เพิ่มข่าวใหม่
    </a>
</div>

{{-- 🔍 กล่องค้นหา --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <i class="fas fa-search"></i> ค้นหาข่าว
    </div>
    <div class="card-body">
        <form action="{{ route('employee.news.index', $category) }}" method="GET">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="ค้นหาจากหัวข้อข่าว..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> ค้นหา
                    </button>
                    <a href="{{ route('employee.news.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-undo"></i> ล้าง
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ✅ แจ้งเตือนสำเร็จ --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<hr class="my-4">

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ลำดับ</th>
                        <th>รูปภาพ</th>
                        <th style="width:30%;">หัวข้อข่าว</th>
                        <th>หมวดย่อย</th>
                        <th>หมวดหลัก</th>
                        <th>ส่งถึงสาขา</th>
                        <th>วันที่สร้าง</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($news as $item)
                        @php
                            // ✅ แปลง JSON สาขาออกมาเป็น Array
                            $majors = !empty($item->target_major) ? json_decode($item->target_major, true) : [];
                        @endphp

                        <tr>
                            {{-- 🔢 ลำดับ --}}
                            <td>{{ $loop->iteration + ($news->currentPage() - 1) * $news->perPage() }}</td>

                            {{-- 🖼️ รูปภาพ --}}
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" 
                                         alt="news"
                                         style="width:60px;height:60px;object-fit:cover;"
                                         class="rounded shadow-sm border">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted fw-semibold"
                                         style="width:60px;height:60px;font-size:0.75rem;">
                                         {{ $item->subcategory ?? Str::limit($item->title, 10) }}
                                    </div>
                                @endif
                            </td>

                            {{-- 📰 หัวข้อข่าว --}}
                            <td class="text-start small text-wrap" style="max-width:250px;">
                                {{ Str::limit($item->title, 80) }}
                            </td>

                            {{-- 🏷️ หมวดย่อย --}}
                            <td>{{ $item->subcategory ?? '-' }}</td>

                            {{-- 📁 หมวดหลัก --}}
                            <td><span class="badge bg-info text-dark">{{ $item->category }}</span></td>

                            {{-- 🎓 สาขาที่ส่งถึง --}}
                            <td>
                                @if(!empty($majors))
                                    @foreach($majors as $major)
                                        <span class="badge bg-secondary mb-1">{{ $major }}</span><br>
                                    @endforeach
                                @else
                                    <span class="text-muted">ทุกสาขา</span>
                                @endif
                            </td>

                            {{-- 📅 วันที่สร้าง --}}
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>

                            {{-- ⚙️ ปุ่มจัดการ --}}
                            <td>
                                <a href="{{ route('employee.news.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm mb-1">
                                   <i class="fas fa-edit"></i> แก้ไข
                                </a>

                                <form action="{{ route('employee.news.destroy', $item->id) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('คุณต้องการลบข่าวนี้ใช่ไหม?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> ลบ
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-info-circle me-1"></i> ยังไม่มีข่าวในหมวดของคุณ
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ✅ Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $news->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>
</div>
@endsection
