@extends('layouts.admin')

@section('content')

<section class="content">
    <div class="container-fluid">
        <div class="card card-warning  " >
            <div class="card-header text-white mb-0" style="background-color:#ffc107;">
                <h3 class="card-title">แก้ไขข้อมูลพนักงาน</h3>
            </div>
            <form action="{{ route('admin.employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>ชื่อจริง</label>
                            <input type="text" name="firstname" class="form-control @error('firstname') is-invalid @enderror"
                                   value="{{ old('firstname', $employee->firstname) }}">
                            @error('firstname') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label>นามสกุล</label>
                            <input type="text" name="lastname" class="form-control @error('lastname') is-invalid @enderror"
                                   value="{{ old('lastname', $employee->lastname) }}">
                            @error('lastname') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>อีเมล (สำหรับเข้าระบบ)</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $employee->email) }}">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-3">
                        <label>สิทธิ์การใช้งาน (Role)</label>
                        <select name="role" class="form-control @error('role') is-invalid @enderror">
                            <option value="employee" {{ old('role', $employee->role)=='employee' ? 'selected' : '' }}>Employee</option>
                            <option value="admin" {{ old('role', $employee->role)=='admin' ? 'selected' : '' }}>Admin</option>
                            <option value="dean" {{ old('role', $employee->role)=='dean' ? 'selected' : '' }}>Dean</option>
                        </select>
                        @error('role') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>รหัสผ่านใหม่ (ถ้าเปลี่ยน)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label>ยืนยันรหัสผ่านใหม่</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $employee->phone) }}">
                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-3">
                        <label>แผนก / ตำแหน่ง</label>
                        <input type="text" name="department" class="form-control @error('department') is-invalid @enderror"
                               value="{{ old('department', $employee->department) }}">
                        @error('department') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-3">
                        <label>รูปโปรไฟล์ใหม่ (ถ้ามี)</label>
                        <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror">
                        @error('profile_image') <span class="text-danger">{{ $message }}</span> @enderror
                        @if($employee->profile_image)
                            <div class="mt-2">
                                <small>รูปปัจจุบัน:</small><br>
                                <img src="{{ asset('storage/' . $employee->profile_image) }}" class="img-thumbnail mt-1" style="height:80px; width:auto;">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">อัปเดตข้อมูล</button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-danger">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
