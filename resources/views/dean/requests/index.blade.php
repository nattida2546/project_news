@extends('layouts.dean')

@section('content')
<div class="container-fluid">

    <!-- หัวข้อ -->
    <div class="text-center mb-4">
        <h3 class="fw-bold">
            <i class="fas fa-file-alt text-danger"></i> คำร้องที่ผู้ใช้ส่งมา
        </h3>
    </div>

    <!-- ฟอร์มค้นหา -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dean.requests.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">วัน</label>
                        <input type="number" name="day" class="form-control"
                               value="{{ $selectedDay }}" min="1" max="31">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">เดือน</label>
                        <input type="number" name="month" class="form-control"
                               value="{{ $selectedMonth }}" min="1" max="12">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ปี</label>
                        <input type="number" name="year" class="form-control"
                               value="{{ $selectedYear }}" min="2000" max="2100">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col text-center">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-search"></i> ค้นหา
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ตารางคำร้อง -->
    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">
            รายการคำร้อง
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th>ลำดับ</th>
                            <th>หัวข้อคำร้อง</th>
                            <th>อีเมลผู้ส่ง</th>
                            <th>วันที่ส่ง</th>
                            <th>รายละเอียด</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                        <tr>
                            <td>{{ $loop->iteration + ($requests->currentPage()-1)*$requests->perPage() }}</td>
                            <td class="text-start">{{ $req->title }}</td>
                            <td>{{ $req->email }}</td>
                            <td>{{ $req->request_date->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('dean.requests.show',$req->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> อ่าน
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">ไม่พบข้อมูลคำร้อง</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
