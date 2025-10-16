@extends('layouts.employee')

@section('content')
<div class="container-fluid">

    {{-- 🔷 ส่วนหัว --}}
    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded  text-white" style="background-color:#182ba7;">
        <h4 class="mb-0">📂 คลังข้อมูลเอกสาร</h4>
    </div>

    {{-- 🔍 ฟอร์มค้นหา --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light fw-semibold"><i class="fas fa-search"></i> ค้นหา</div>
        <div class="card-body">
            <form method="GET" action="{{ route('employee.documents.index') }}">
                <div class="row g-3 align-items-end">
                    {{-- 🔎 ช่องค้นหาชื่อข่าว --}}
                    <div class="col-md-4">
                        <label class="form-label">ชื่อข่าว</label>
                        <input type="text" name="search" class="form-control"
                               value="{{ request('search') }}"
                               placeholder="พิมพ์คำค้นหา...">
                    </div>

                    {{-- 📅 ฟิลเตอร์วัน --}}
                    <div class="col-md-2">
                        <label class="form-label">วัน</label>
                        <input type="number" name="day" class="form-control"
                               value="{{ $selectedDay }}" min="1" max="31">
                    </div>

                    {{-- 📅 ฟิลเตอร์เดือน --}}
                    <div class="col-md-2">
                        <label class="form-label">เดือน</label>
                        <input type="number" name="month" class="form-control"
                               value="{{ $selectedMonth }}" min="1" max="12">
                    </div>

                    {{-- 📅 ฟิลเตอร์ปี --}}
                    <div class="col-md-2">
                        <label class="form-label">ปี</label>
                        <input type="number" name="year" class="form-control"
                               value="{{ $selectedYear }}" min="2000" max="2100">
                    </div>

                    {{-- 🔘 ปุ่มค้นหา / ล้าง --}}
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> ค้นหา
                        </button>
                        <a href="{{ route('employee.documents.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-undo"></i> ล้าง
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 📑 ตารางเอกสาร --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ลำดับ</th>
                        <th>ชื่อข่าว</th>
                        <th>วันที่แนบ</th>
                        <th>ดาวน์โหลด</th>
                        <th>ดูข่าวต้นฉบับ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td>{{ $loop->iteration + ($documents->currentPage() - 1) * $documents->perPage() }}</td>
                            <td class="text-start">{{ $doc->title }}</td>
                            <td>{{ $doc->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('employee.documents.download', $doc->id) }}"
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-download"></i> ดาวน์โหลด
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('public.news.show', $doc->id) }}"
                                   class="btn btn-outline-info btn-sm" target="_blank">
                                    <i class="fas fa-eye"></i> ดูข่าว
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-info-circle me-2"></i> ไม่มีเอกสารแนบจากข่าวของคุณ
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ✅ Pagination --}}
        <div class="card-footer d-flex justify-content-end">
            {{ $documents->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>
</div>
@endsection
