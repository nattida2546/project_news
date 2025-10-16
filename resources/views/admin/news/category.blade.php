@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background-color:#ff69b4;">
        <h4 class="text-white mb-0">ข่าวสาร : {{ $category }}</h4>
        <div>
            <a href="{{ route('admin.news.create',['category'=>$category]) }}" class="btn btn-success fw-bold">+ เพิ่มข่าว</a>
        </div>
    </div>

    <div class="mb-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> ย้อนกลับ
        </a>
    </div>

    {{-- 🔍 กล่องค้นหา --}}
    <div class="card mb-4">
        <div class="card-header bg-light"><i class="fas fa-search"></i> ค้นหาข่าว</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.news.category',$category) }}">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="ค้นหาจากหัวข้อข่าว...">
                    <button class="btn btn-primary">ค้นหา</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ แสดงข้อความสำเร็จ --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 📰 ตารางข่าว --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>ลำดับ</th>
                            <th>รูป / หัวข้อแทนรูป</th>
                            <th style="width:30%;">หัวข้อข่าว</th>
                            <th>หมวดย่อย</th>
                            <th>ผู้สร้าง</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($news as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($news->currentPage()-1)*$news->perPage() }}</td>
                                <td>
                                    @if($item->image)
                                        {{-- ✅ แสดงรูปถ้ามี --}}
                                        <img src="{{ asset('storage/'.$item->image) }}" 
                                             style="width:60px;height:60px;object-fit:cover;" 
                                             class="rounded">
                                    @else
                                        {{-- 🔸 ถ้าไม่มีรูป ให้แสดงหัวข้อข่าวหรือหมวดย่อยแทน --}}
                                        <div class="d-flex align-items-center justify-content-center bg-light rounded border" 
                                             style="width:60px;height:60px;font-size:12px;overflow:hidden;padding:2px;">
                                            <span class="text-secondary text-wrap">
                                                {{ $item->subcategory ?? Str::limit($item->title, 15) }}
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td class="text-start">{{ $item->title }}</td>
                                <td>{{ $item->subcategory ?? '-' }}</td>
                                <td>{{ $item->employee->firstname ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('admin.news.edit',$item->id) }}" class="btn btn-warning btn-sm">แก้ไข</a>
                                    <form action="{{ route('admin.news.destroy',$item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('ยืนยันการลบ?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">ลบ</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4">ไม่พบข่าวในหมวดนี้</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ✅ pagination --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $news->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
