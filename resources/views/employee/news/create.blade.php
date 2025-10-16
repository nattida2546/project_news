@extends('layouts.employee')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h2 class="mb-0">เพิ่มข่าวใหม่</h2>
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

            <form action="{{ route('employee.news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- หัวข้อข่าว --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">หัวข้อข่าว</label>
                    <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
                </div>

                {{-- หมวดหมู่หลัก --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">หมวดหมู่</label>
                    <input type="text" class="form-control" value="{{ $category }}" disabled>
                    <input type="hidden" name="category" value="{{ $category }}">
                </div>

                {{-- หมวดหมู่ย่อย --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">หมวดหมู่ย่อย</label>
                    <select class="form-select" name="subcategory">
                        <option value="">-- เลือกหมวดหมู่ย่อย --</option>
                        @foreach ($subcategories as $sub)
                            <option value="{{ $sub }}" {{ old('subcategory') == $sub ? 'selected' : '' }}>
                                {{ $sub }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- เนื้อหา --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">เนื้อหา</label>
                    <textarea class="form-control" name="content" rows="6" required>{{ old('content') }}</textarea>
                </div>

                {{-- เอกสารแนบ --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">เอกสารแนบ</label>
                    <input type="file" class="form-control" name="document_file"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.png">
                </div>

                {{-- รูปภาพหลัก --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">รูปภาพหลัก</label>
                    <input type="file" class="form-control" name="image" id="mainImageInput" accept="image/*">
                    <div class="mt-2">
                        <img id="mainImagePreview" src="#" style="display:none; max-height:200px;" class="rounded shadow-sm">
                    </div>
                </div>

                {{-- ภาพกิจกรรม --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">ภาพกิจกรรม</label>
                    <div id="activityImagesContainer" class="d-flex flex-wrap gap-2 mb-2"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="addActivityImageBtn">
                        <i class="fas fa-plus"></i> เพิ่มรูปภาพกิจกรรม
                    </button>
                </div>

                {{-- ปุ่ม --}}
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> บันทึก
                    </button>
                    <a href="{{ route('employee.news.index') }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // ✅ Preview รูปหลัก
    const mainInput = document.getElementById("mainImageInput");
    const mainPreview = document.getElementById("mainImagePreview");
    mainInput.addEventListener("change", function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                mainPreview.src = e.target.result;
                mainPreview.style.display = "block";
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // ✅ เพิ่มรูปกิจกรรม
    const container = document.getElementById("activityImagesContainer");
    const addBtn = document.getElementById("addActivityImageBtn");

    addBtn.addEventListener("click", function() {
        const input = document.createElement("input");
        input.type = "file";
        input.name = "activity_images[]";
        input.accept = "image/*";
        input.classList.add("d-none");

        input.addEventListener("change", function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const imgWrapper = document.createElement("div");
                    imgWrapper.classList.add("position-relative");
                    imgWrapper.style.width = "120px";
                    imgWrapper.style.height = "120px";

                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.className = "img-thumbnail";
                    img.style.width = "100%";
                    img.style.height = "100%";
                    img.style.objectFit = "cover";

                    imgWrapper.appendChild(img);
                    container.appendChild(imgWrapper);
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        this.insertAdjacentElement("afterend", input);
        input.click();
    });
});
</script>
@endpush
