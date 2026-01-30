@extends('layouts.admin')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg mx-auto" style="max-width: 900px;">
        <div class="card-header glass-header text-dark py-3 text-center">
            <h3 class="mb-0">แก้ไขข้อมูลส่วนตัว</h3>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-4 align-items-center">
                    {{-- คอลัมน์ซ้าย: รูปโปรไฟล์ --}}
                    <div class="col-12 col-lg-4 text-center">
                        <div class="mb-3">
                            <img src="{{ $employee->profile_image ? asset('storage/' . $employee->profile_image) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
                                 id="image_preview" alt="Profile"
                                 class="img-thumbnail rounded-circle d-block mx-auto"
                                 style="width:160px; height:160px; object-fit:cover;">
                        </div>

                        <div class="mb-3">
                            <label for="profile_image_input" class="form-label d-block">เปลี่ยนรูปโปรไฟล์</label>
                            <input type="file" name="profile_image" id="profile_image_input" class="form-control" accept="image/*">
                        </div>
                    </div>

                    {{-- คอลัมน์ขวา: ฟิลด์ข้อมูล --}}
                    <div class="col-12 col-lg-8">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstname" class="form-label">ชื่อจริง <span class="text-danger">*</span></label>
                                <input type="text" id="firstname" name="firstname" class="form-control"
                                       value="{{ old('firstname', $employee->firstname) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="lastname" class="form-label">นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" id="lastname" name="lastname" class="form-control"
                                       value="{{ old('lastname', $employee->lastname) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="{{ old('email', $employee->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">เบอร์โทรศัพท์</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                   value="{{ old('phone', $employee->phone) }}">
                        </div>

                        <div class="mb-3">
                            <label for="department" class="form-label">แผนก</label>
                            <input type="text" id="department" name="department" class="form-control"
                                   value="{{ old('department', $employee->department) }}">
                        </div>

                        <div class="text-end mt-4">
                            <a href="{{ route('profile.show') }}" class="btn btn-danger" style="background-color: #941f1f">ยกเลิก</a>
                            <button type="submit" class="btn" style="background-color:#0a8712; color:#fff; border:none;">
                                <i class="fas fa-save me-1"></i> บันทึกข้อมูล
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Script: preview รูป --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('profile_image_input');
    const preview = document.getElementById('image_preview');

    input?.addEventListener('change', function (evt) {
        const [file] = evt.target.files;
        if (file) {
            preview.src = URL.createObjectURL(file); // แสดง preview ชั่วคราว
        }
    });
});
</script>
@endpush
@endsection
