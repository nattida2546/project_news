@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background-color:#ff69b4;">
    <h4 class="text-white mb-0">จัดการข้อมูลพนักงาน</h4>
    <a href="{{ route('admin.employees.create') }}"  class="btn btn-light text-success fw-bold btn-sm px-3 py-1">+ เพิ่มพนักงาน</a>
</div>

<!-- 🔎 ฟอร์มค้นหา -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <i class="fas fa-search"></i> ค้นหาพนักงาน
    </div>
    <div class="card-body">
        <form action="{{ route('admin.employees.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="name" class="form-control"
                        placeholder="ค้นหาจากชื่อ-นามสกุล..."
                        value="{{ request('name') }}">
                </div>
                <div class="col-md-5">
                    <input type="text" name="department" class="form-control"
                        placeholder="ค้นหาจากแผนก..."
                        value="{{ request('department') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">ค้นหา</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ✅ Flash message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- 📋 ตารางพนักงาน -->
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ลำดับ</th>
                        <th>โปรไฟล์</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>ข้อมูลติดต่อ</th>
                        <th>แผนก</th>
                        <th>สิทธิ์</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>{{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}</td>
                        <td>
                            @if($employee->profile_image)
                                <img src="{{ asset('storage/' . $employee->profile_image) }}"
                                     alt="Profile" width="50" class="rounded-circle"
                                     style="height: 50px; object-fit: cover;">
                            @else
                                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                     alt="Default Profile" width="50" class="rounded-circle"
                                     style="height: 50px; object-fit: cover;">
                            @endif
                        </td>
                        <td>{{ $employee->firstname }} {{ $employee->lastname }}</td>
                        <td class="text-center">
                            <div class="d-flex flex-column align-items-center">
                                <div>
                                    <i class="fas fa-envelope fa-fw me-2 text-muted"></i>{{ $employee->email }}
                                </div>
                                <div>
                                    <i class="fas fa-phone fa-fw me-2 text-muted"></i>{{ $employee->phone ?? '-' }}
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->department ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $employee->role === 'admin' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($employee->role) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">แก้ไข</a>
                            <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('ต้องการลบพนักงานนี้หรือไม่?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">ไม่มีข้อมูลพนักงาน</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $employees->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>
</div>
@endsection
