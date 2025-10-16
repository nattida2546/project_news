@extends('layouts.public')

@section('content')
<div class="container my-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">📚 คลังข่าวทั้งหมด</h2>
        <p class="text-muted">ค้นหาข่าวย้อนหลังตามวันที่ เดือน ปี หรือหมวดหมู่</p>
    </div>

    {{-- 🔍 ฟอร์มค้นหา --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('public.archive') }}">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label fw-bold">วัน</label>
                        <input type="number" name="day" class="form-control"
                               value="{{ $selectedDay }}" min="1" max="31">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">เดือน</label>
                        <input type="number" name="month" class="form-control"
                               value="{{ $selectedMonth }}" min="1" max="12">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">ปี</label>
                        <input type="number" name="year" class="form-control"
                               value="{{ $selectedYear }}" min="2000" max="{{ date('Y') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">หมวดหมู่</label>
                        <select name="category" class="form-select">
                            <option value="">ทั้งหมด</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $selectedCategory == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">ชื่อข่าว</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="ค้นหาชื่อข่าว..." value="{{ $search }}">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 📰 ตารางข่าว --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">ลำดับ</th>
                            <th style="width: 150px;">รูปภาพ</th>
                            <th>หัวข้อข่าว</th>
                            <th>หมวดหมู่</th>
                            <th>วันที่เผยแพร่</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $index => $item)
                            <tr>
                                <td>{{ $news->firstItem() + $index }}</td>

                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}"
                                             alt="{{ $item->title }}"
                                             class="rounded"
                                             style="width: 100px; height: 70px; object-fit: cover;">
                                    @else
                                        <span class="badge bg-secondary">{{ $item->category }}</span>
                                    @endif
                                </td>

                                <td class="text-start" style="white-space: normal;">
                                    {{ Str::limit($item->title, 80) }}
                                </td>

                                <td>{{ $item->category ?? '-' }}</td>

                                <td>
                                    {{ $item->created_at->timezone('Asia/Bangkok')->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('public.news.show', $item->id) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> อ่านเพิ่มเติม
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-newspaper fa-2x mb-2 d-block"></i>
                                    ไม่พบข่าวที่ค้นหา
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $news->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
