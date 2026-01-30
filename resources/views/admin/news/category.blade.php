@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background-color:#ff69b4;">
        <h4 class="text-white mb-0">ข่าวสาร : {{ $category }}</h4>
        <div>
            <a href="{{ route('admin.news.create', ['category' => $category]) }}"  class="btn btn-light text-success fw-bold btn-sm px-3 py-1">
                + เพิ่มข่าว
            </a>
        </div>
    </div>

    {{-- <div class="mb-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> ย้อนกลับ
        </a>
    </div> --}}

    {{-- 🔍 กล่องค้นหา --}}
    <div class="card mb-4">
        <div class="card-header bg-light"><i class="fas fa-search"></i> ค้นหาข่าว</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.news.category', $category) }}">
                <div class="input-group">
                    <input type="text" class="form-control" name="search"
                           value="{{ request('search') }}" placeholder="ค้นหาจากหัวข้อข่าว...">
                    <button class="btn btn-primary">ค้นหา</button>
                </div>
            </form>
        </div>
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
                            <th>ลำดับ</th>
                            <th>รูป</th>
                            <th style="width:25%;">หัวข้อข่าว</th>
                            <th>หมวดย่อย</th>

                            @if(in_array($category, ['กิจกรรม', 'ทุนวิจัย']))
                                <th>ส่งถึงสาขา</th>
                            @endif

                            <th>ผู้สร้าง</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($news as $item)
                            @php
                               
                                $majors = !empty($item->target_major) ? json_decode($item->target_major, true) : [];
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + ($news->currentPage() - 1) * $news->perPage() }}</td>

                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}" 
                                             style="width:60px;height:60px;object-fit:cover;" 
                                             class="rounded shadow-sm">
                                    @else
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

                                @if(in_array($category, ['กิจกรรม', 'ทุนวิจัย']))
                                    <td>
                                        @if(!empty($majors))
                                            @foreach($majors as $major)
                                                <span class="badge bg-secondary mb-1">{{ $major }}</span><br>
                                            @endforeach
                                        @else
                                            <span class="text-muted">ทุกสาขา </span>
                                        @endif
                                    </td>
                                @endif

                                <td>{{ $item->employee->firstname ?? 'N/A' }}</td>

                                <td>
                                    <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> แก้ไข
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item->id) }}" 
                                          method="POST" 
                                          class="d-inline" 
                                          onsubmit="return confirm('ยืนยันการลบข่าวนี้หรือไม่?');">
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
                                <td colspan="{{ in_array($category, ['กิจกรรม','ทุนการศึกษา']) ? 7 : 6 }}"
                                    class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle me-1"></i> ไม่พบข่าวในหมวดนี้
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $news->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
