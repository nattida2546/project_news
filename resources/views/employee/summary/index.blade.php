@extends('layouts.employee')

@section('content')
<div class="container-fluid">

    {{-- ส่วนหัว --}}
    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded " style="background-color:#182ba7;">
        <h4 class="text-white mb-0">ข่าวทั้งหมด (หมวด: {{ $category }})</h4>
    </div>

    {{-- ฟอร์มค้นหา --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">ค้นหา</div>
        <div class="card-body">
            <form id="filterForm" action="{{ route('employee.summary.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">เดือน</label>
                        <select name="month" id="monthSelect" class="form-select">
                            @foreach($months as $m => $mName)
                                <option value="{{ $m }}" {{ $m == $selectedMonth ? 'selected' : '' }}>
                                    {{ $mName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">ปี</label>
                        <select name="year" id="yearSelect" class="form-select">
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
                               placeholder="กรอกชื่อข่าว..." value="{{ $search }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100" >ค้นหา</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ตารางแสดงข่าว --}}
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white" >
            รายงานข่าวหมวด “{{ $category }}” เดือน {{ $months[$selectedMonth] }} ปี {{ $selectedYear }}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>ลำดับ</th>
                            <th>วันที่</th>
                            <th class="text-start" style="width: 300px;">หัวข้อข่าว</th>
                            <th>หมวดย่อย</th>
                            <th>ผู้เผยแพร่</th>
                            <th>รูปภาพ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($news->currentPage()-1)*$news->perPage() }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                <td class="text-start" style="white-space: normal; word-break: break-word;">
                                    {{ $item->title }}
                                </td>
                                <td>{{ $item->subcategory ?? '-' }}</td>
                                <td>{{ $item->employee->firstname ?? 'N/A' }}</td>
                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}"
                                             style="width:50px;height:50px;object-fit:cover;" class="rounded">
                                    @else
                                        <span class="text-muted small">{{ $item->subcategory ?? $item->title }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    ไม่พบข่าวในหมวด “{{ $category }}” ที่ตรงกับเดือน/ปี ที่เลือก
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

{{-- ✅ เพิ่ม JavaScript เพื่อให้ auto reload --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');
    const form = document.getElementById('filterForm');

    // เมื่อเปลี่ยนเดือนหรือปี → submit อัตโนมัติ
    monthSelect.addEventListener('change', () => form.submit());
    yearSelect.addEventListener('change', () => form.submit());
});
</script>

@endsection
