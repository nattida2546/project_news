@extends('layouts.employee')

@section('content')
<div class="card shadow-sm">
    <div class="card-header" style="background-color: #182ba7;">
        <h4 class="mb-0 text-white">เพิ่มแบนเนอร์ใหม่</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('employee.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- ส่วนสำหรับแสดงข้อความแจ้งข้อผิดพลาด --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- แก้ไข: ส่วนสำหรับอัปโหลดรูปภาพและแสดงตัวอย่าง --}}
            <div class="mb-3">
                <label class="form-label fw-bold">ไฟล์รูปภาพ</label>
                {{-- Container for image previews --}}
                <div id="banner_images_preview_container" class="d-flex flex-wrap gap-2 mb-2">
                </div>
                {{-- Hidden container for the actual file inputs --}}
                <div id="banner_images_input_container" class="d-none">
                </div>
                <button type="button" id="add_banner_image_btn" class="btn btn-sm btn-outline-primary mt-2">
                    <i class="fas fa-plus"></i> เพิ่มรูปภาพ
                </button>
                 <small class="form-text text-muted d-block">แนะนำขนาด 1920x1080 pixels</small>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="start_date" class="form-label fw-bold">วันเริ่มแสดง</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}">
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label fw-bold">วันสิ้นสุดการแสดง</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="alt_text" class="form-label fw-bold">ข้อความกำกับ (Alt Text)</label>
                <input type="text" class="form-control" id="alt_text" name="alt_text" value="{{ old('alt_text') }}" placeholder="ข้อความนี้จะถูกใช้กับทุกรูปที่อัปโหลดพร้อมกัน">
            </div>
            <div class="mb-3">
                <label for="link_url" class="form-label fw-bold">ลิงก์ (ถ้ามี)</label>
                <input type="url" class="form-control" id="link_url" name="link_url" value="{{ old('link_url') }}" placeholder="https://example.com (ลิงก์นี้จะถูกใช้กับทุกรูป)">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                <label class="form-check-label" for="is_active">
                    เปิดใช้งาน (Active)
                </label>
            </div>
            <button type="submit" class="btn btn-success">บันทึก</button>
            <a href="{{ route('employee.banners.index') }}" class="btn btn-secondary">ยกเลิก</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const previewContainer = document.getElementById('banner_images_preview_container');
    const inputContainer = document.getElementById('banner_images_input_container');
    const addImageBtn = document.getElementById('add_banner_image_btn');
    let imageCounter = 0;

    function createPreview(file, inputElement) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const previewId = 'preview_' + inputElement.id;

            const previewWrapper = document.createElement('div');
            previewWrapper.id = previewId;
            previewWrapper.className = 'd-inline-block position-relative';

            const img = document.createElement('img');
            img.src = event.target.result;
            img.className = 'img-thumbnail';
            img.style.width = '120px';
            img.style.height = '120px';
            img.style.objectFit = 'cover';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle';
            removeBtn.style.transform = 'translate(50%, -50%)';
            removeBtn.innerHTML = '<i class="fas fa-times fa-xs"></i>';
            
            removeBtn.addEventListener('click', function() {
                previewWrapper.remove();
                inputElement.remove();
            });

            previewWrapper.appendChild(img);
            previewWrapper.appendChild(removeBtn);
            previewContainer.appendChild(previewWrapper);
        }
        reader.readAsDataURL(file);
    }

    addImageBtn.addEventListener('click', function() {
        imageCounter++;
        const inputId = 'banner_image_' + imageCounter;

        const newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.name = 'image_path[]';
        newInput.id = inputId;
        newInput.accept = 'image/*';
        newInput.className = 'd-none'; // Keep it hidden, it will be clicked programmatically
        newInput.required = true;

        newInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                createPreview(e.target.files[0], newInput);
            }
        });

        inputContainer.appendChild(newInput);
        newInput.click();
    });
});
</script>
@endpush

