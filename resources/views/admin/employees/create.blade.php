@extends('layouts.admin')

@section('content')

<section class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="text-white mb-0" style="background-color:#ff69b4;">
                <h3 class="card-title">กรอกข้อมูลพนักงานใหม่</h3>
            </div>
            <form action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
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

                    <div class="row">
                        <div class="col-md-6">
                            <label>ชื่อจริง</label>
                            <input type="text" name="firstname" class="form-control @error('firstname') is-invalid @enderror" value="{{ old('firstname') }}">
                            @error('firstname') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label>นามสกุล</label>
                            <input type="text" name="lastname" class="form-control @error('lastname') is-invalid @enderror" value="{{ old('lastname') }}">
                            @error('lastname') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>อีเมล (สำหรับเข้าระบบ)</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-3">
                        <label>สิทธิ์การใช้งาน (Role)</label>
                        <select name="role" class="form-control @error('role') is-invalid @enderror">
                            <option value="employee" {{ old('role')=='employee' ? 'selected' : '' }}>พนักงาน</option>
                            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                            <option value="dean" {{ old('role')=='dean' ? 'selected' : '' }}>คณบดี</option>
                        </select>
                        @error('role') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>รหัสผ่าน</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label>ยืนยันรหัสผ่าน</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-3"> 
                        <label>แผนก / ตำแหน่ง</label>
                        <select name="department" class="form-select @error('department') is-invalid @enderror">
                            <option value="">-- เลือกแผนก / ตำแหน่ง --</option>
                            <option value="ประชาสัมพันธ์" {{ old('department') == 'ประชาสัมพันธ์' ? 'selected' : '' }}>ประชาสัมพันธ์</option>
                            <option value="งานวิจัย" {{ old('department') == 'งานวิจัย' ? 'selected' : '' }}>งานวิจัย</option>
                            <option value="บริการวิชาการ" {{ old('department') == 'บริการวิชาการ' ? 'selected' : '' }}>บริการวิชาการ</option>
                            <option value="นวัตกรรม" {{ old('department') == 'นวัตกรรม' ? 'selected' : '' }}>นวัตกรรม</option>
                            <option value="กิจกรรม" {{ old('department') == 'กิจกรรม' ? 'selected' : '' }}>กิจกรรม</option>
                        </select>
                        @error('department') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label>รูปโปรไฟล์</label>
                        <input type="file" name="profile_image" id="profile_image" class="form-control @error('profile_image') is-invalid @enderror" accept="image/*">
                        @error('profile_image') <span class="text-danger">{{ $message }}</span> @enderror
                        <div class="mt-2">
                            <img id="image_preview" 
                                 src="{{ old('profile_image') ? asset('storage/' . old('profile_image')) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                                 class="img-thumbnail" 
                                 style="max-height:150px;">
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-danger">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('profile_image').addEventListener('change', function(e){
    const file = e.target.files[0];
    const preview = document.getElementById('image_preview');
    if(file){
        const reader = new FileReader();
        reader.onload = function(event){
            preview.src = event.target.result;
        };
        reader.readAsDataURL(file);
    } else {
        // ถ้าไม่ได้เลือกไฟล์ ให้กลับไปเป็นไอคอนคน
        preview.src = 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
    }
});
</script>
@endpush
