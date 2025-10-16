@extends('layouts.admin') 

@section('content')
<div class="container-fluid">

    {{-- 🔹 ส่วนหัว --}}
    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded"
         style="background-color:#37add8;">
        <h4 class="text-white mb-0">คลังข่าวทั้งหมด</h4>
    </div>

    {{-- 🔍 ฟอร์มค้นหา --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">ค้นหา</div>
        <div class="card-body">
            <form action="{{ route('admin.summary.index') }}" method="GET" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">เดือน</label>
                        <select name="month" class="form-select">
                            @foreach($months as $m => $mName)
                                <option value="{{ $m }}" {{ $m == $selectedMonth ? 'selected' : '' }}>
                                    {{ $mName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">ปี</label>
                        <select name="year" class="form-select">
                            @foreach($years as $y)
                                <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">ค้นหาชื่อข่าว</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="กรอกชื่อข่าว..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-info w-100">ค้นหา</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 🏷️ ปุ่มเลือกหมวดหมู่ --}}
    <div class="mb-4">
        <div class="btn-group" role="group">
            <a href="{{ route('admin.summary.index', array_merge(request()->query(), ['category'=>null])) }}"
               class="btn btn-outline-secondary {{ !$selectedCategory ? 'active' : '' }}">
                ทั้งหมด
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('admin.summary.index', array_merge(request()->query(), ['category'=>$cat])) }}"
                   class="btn btn-outline-secondary {{ $selectedCategory == $cat ? 'active' : '' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- 📊 ตารางแสดงข่าว --}}
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            รายงานสรุปข่าว เดือน {{ $months[$selectedMonth] }} ปี {{ $selectedYear }}
            @if($selectedCategory) — หมวดหมู่: {{ $selectedCategory }} @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>ลำดับ</th>
                            <th>วันที่</th>
                            <th class="text-start">หัวข้อข่าว</th>
                            <th>หมวดหมู่</th>
                            <th>ผู้สร้าง</th>
                            <th>รูป</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($news->currentPage()-1)*$news->perPage() }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                <td class="text-start small text-wrap" style="max-width: 250px; white-space: normal;">
                                    {{ $item->title }}
                                </td>
                                <td>{{ $item->category }}</td>
                                <td>{{ $item->employee->firstname ?? 'N/A' }}</td>
                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}"
                                             style="width:40px;height:40px;object-fit:cover;" class="rounded">
                                    @else - @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('ยืนยันการลบข่าวนี้?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">ไม่พบข่าวในเดือน/ปี/หมวดหมู่ที่เลือก</td>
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
</div>

{{-- ✅ สคริปต์อัตโนมัติเปลี่ยนเดือน/ปี --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const monthSelect = document.querySelector('select[name="month"]');
    const yearSelect = document.querySelector('select[name="year"]');
    const searchInput = document.querySelector('input[name="search"]');

    if (monthSelect) {
        monthSelect.addEventListener('change', () => {
            monthSelect.form.submit();
        });
    }

    if (yearSelect) {
        yearSelect.addEventListener('change', () => {
            yearSelect.form.submit();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    }
});
</script>
@endpush

@endsection
