@extends('layouts.admin')

@section('content')
<div class="container-fluid my-5"> 
    <div class="card shadow-sm" style="max-width: 800px; margin:auto;">
        <div class="card-header glass-header text-dark py-3 text-center">
            <h3 class="mb-0">ข้อมูลส่วนตัว</h3>
        </div>

        <div class="card-body p-4"> 
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="text-center mb-4"> 
                <img src="{{ $employee->profile_image ? asset('storage/' . $employee->profile_image) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                     alt="Profile" class="img-thumbnail rounded-circle" 
                     width="150" height="150" style="object-fit: cover;">
                <h4 class="mt-2 mb-0">{{ $employee->firstname }} {{ $employee->lastname }}</h4>
            </div>

            <hr> 

            <div class="row justify-content-center">
                <div class="col-md-9">
                    <table class="table table-borderless fs-5">
                        <tr>
                            <td width="30%"><strong>อีเมล:</strong></td>
                            <td>{{ $employee->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>เบอร์โทรศัพท์:</strong></td>
                            <td>{{ $employee->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>แผนก:</strong></td>
                            <td>{{ $employee->department ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('profile.edit') }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> แก้ไขข้อมูล
            </a>
            <a href="{{ route('password.change') }}" class="btn btn-secondary">
                <i class="fas fa-key"></i> เปลี่ยนรหัสผ่าน
            </a>
        </div>
    </div>
</div>
@endsection
