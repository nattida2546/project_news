@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background-color:#ff69b4;">
    <h4 class="text-white mb-0">ข่าวทั้งหมดล่าสุด</h4>
    <a href="{{ route('admin.news.create') }}" class="btn btn-light text-dark fw-bold">+ เพิ่มข่าวสาร</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<hr class="my-5">

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ลำดับ</th>
                        <th>รูป</th>
                        <th style="width:35%;">หัวข้อข่าว</th>
                        <th>หมวดหมู่</th>
                        <th>ผู้สร้าง</th>
                        <th>วันที่สร้าง</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allNews as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($allNews->currentPage()-1)*$allNews->perPage() }}</td>
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" 
                                         style="width:60px;height:60px;object-fit:cover;" 
                                         class="rounded">
                                @else
                                    <img src="https://placehold.co/60x60/EFEFEF/AAAAAA?text=No+Img" class="rounded">
                                @endif
                            </td>
                            <td class="text-start">{{ $item->title }}</td>
                            <td><span class="badge bg-info text-dark">{{ $item->category }}</span></td>
                            <td>{{ $item->employee->firstname ?? 'N/A' }}</td>
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.news.edit',$item->id) }}" class="btn btn-warning btn-sm">แก้ไข</a>
                                <form action="{{ route('admin.news.destroy',$item->id) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('ยืนยันการลบ?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">ยังไม่มีข่าว</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ✅ ใช้ pagination แบบ custom --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $allNews->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>
</div>
@endsection
