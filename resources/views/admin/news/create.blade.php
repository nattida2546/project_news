@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        
        <div class="card-header" style="background-color: #ff69b4;">
            <h2 class="mb-0 text-white">เพิ่มข่าวใหม่</h2>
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

            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">หัวข้อข่าว</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label fw-bold">ประเภทหลัก</label>
                    <select class="form-select" id="category" name="category" required>
                        <option value="">-- กรุณาเลือกประเภทหลัก --</option>
                        @foreach ($categories as $mainCategory => $subcategories)
                            <option value="{{ $mainCategory }}" data-subcategories="{{ json_encode($subcategories) }}" {{ old('category', $selectedCategory) == $mainCategory ? 'selected' : '' }}>
                                {{ $mainCategory }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="subcategory" class="form-label fw-bold">หมวดหมู่ย่อย</label>
                    <select class="form-select" id="subcategory" name="subcategory">
                        <option value="">-- เลือกหมวดหมู่ย่อย --</option>
                    </select>
                </div>

                {{-- เพิ่ม: ช่องสำหรับวันที่จัดกิจกรรม --}}
                <div id="event_dates_container" class="row mb-3" style="display: none;">
                    <div class="col-md-6">
                        <label for="event_start_date" class="form-label fw-bold">วันเริ่มกิจกรรม</label>
                        <input type="date" class="form-control" id="event_start_date" name="event_start_date">
                    </div>
                    <div class="col-md-6">
                        <label for="event_end_date" class="form-label fw-bold">วันสิ้นสุดกิจกรรม</label>
                        <input type="date" class="form-control" id="event_end_date" name="event_end_date">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-bold">เนื้อหา</label>
                    <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="document_file" class="form-label fw-bold">เอกสารแนบ (ถ้ามี)</label>
                    <input class="form-control" type="file" id="document_file" name="document_file">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">รูปภาพหลัก (ถ้ามี)</label>
                    <div>
                        <input type="file" name="image" id="image_input" class="d-none">
                        <button type="button" id="select_main_image_btn" class="btn btn-outline-secondary">
                            <i class="fas fa-upload"></i> เลือกรูปภาพหลัก...
                        </button>
                    </div>
                    <div id="main_image_preview_container" class="mt-2"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">ภาพกิจกรรม</label>
                    <div id="activity_images_preview_container" class="d-flex flex-wrap gap-2 mb-2">
                        {{-- Previews will be added here by JavaScript --}}
                    </div>
                    <div id="activity_images_input_container" class="d-none">
                        {{-- Hidden inputs will be added here --}}
                    </div>
                    <button type="button" id="add_activity_image_btn" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus"></i> เพิ่มรูปภาพกิจกรรม
                    </button>
                </div>

                <button type="submit" class="btn btn-success">บันทึก</button>
                <a href="javascript:history.back()" class="btn btn-danger">ยกเลิก</a>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- โค้ดสำหรับหมวดหมู่ย่อย ---
    const categorySelect = document.getElementById('category');
    const subcategorySelect = document.getElementById('subcategory');
    const oldSubcategory = "{{ old('subcategory') }}"; 

    function updateSubcategories() {
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const subcategories = selectedOption.dataset.subcategories ? JSON.parse(selectedOption.dataset.subcategories) : [];

        subcategorySelect.innerHTML = '<option value="">-- เลือกหมวดหมู่ย่อย (ถ้ามี) --</option>';

        subcategories.forEach(function(subcategory) {
            const option = document.createElement('option');
            option.value = subcategory;
            option.textContent = subcategory;
            
            if (subcategory === oldSubcategory) {
                option.selected = true;
            }
            subcategorySelect.appendChild(option);
        });
    }
    categorySelect.addEventListener('change', updateSubcategories);
    updateSubcategories();

    // --- เพิ่ม: โค้ดสำหรับแสดง/ซ่อนช่องวันที่จัดกิจกรรม ---
    const eventDatesContainer = document.getElementById('event_dates_container');

    function toggleEventDates() {
        if (categorySelect.value === 'กิจกรรม') {
            eventDatesContainer.style.display = 'flex';
        } else {
            eventDatesContainer.style.display = 'none';
        }
    }
    categorySelect.addEventListener('change', toggleEventDates);
    toggleEventDates(); // Check on page load

    // --- โค้ดสำหรับแสดง Preview รูปภาพหลัก ---
    const mainImageInput = document.getElementById('image_input');
    const selectMainImageBtn = document.getElementById('select_main_image_btn');
    const mainImagePreviewContainer = document.getElementById('main_image_preview_container');

    selectMainImageBtn.addEventListener('click', () => mainImageInput.click());

    mainImageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        mainImagePreviewContainer.innerHTML = ''; 

        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = document.createElement('img');
                img.src = event.target.result;
                img.className = 'img-thumbnail';
                img.style.height = '120px';
                mainImagePreviewContainer.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });

    // --- โค้ดสำหรับจัดการการเพิ่ม-ลบ และแสดงตัวอย่างรูปภาพกิจกรรม ---
    const activityImagesInputContainer = document.getElementById('activity_images_input_container');
    const activityImagesPreviewContainer = document.getElementById('activity_images_preview_container');
    const addImageBtn = document.getElementById('add_activity_image_btn');
    let imageCounter = 0;

    addImageBtn.addEventListener('click', function() {
        imageCounter++;
        const inputId = 'activity_image_' + imageCounter;

        const newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.name = 'activity_images[]';
        newInput.id = inputId;
        newInput.accept = 'image/*';
        activityImagesInputContainer.appendChild(newInput);

        newInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const reader = new FileReader();

                reader.onload = function(event) {
                    const previewId = 'preview_' + inputId;
                    
                    const previewWrapper = document.createElement('div');
                    previewWrapper.id = previewId;
                    previewWrapper.className = 'position-relative d-inline-block';

                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'img-thumbnail';
                    img.style.height = '80px';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle';
                    removeBtn.style.transform = 'translate(50%, -50%)';
                    removeBtn.innerHTML = '<i class="fas fa-times fa-xs"></i>';
                    
                    removeBtn.addEventListener('click', function() {
                        document.getElementById(inputId).remove();
                        document.getElementById(previewId).remove();
                    });

                    previewWrapper.appendChild(img);
                    previewWrapper.appendChild(removeBtn);
                    activityImagesPreviewContainer.appendChild(previewWrapper);
                }
                reader.readAsDataURL(file);
            }
        });

        newInput.click();
    });
});
</script>
@endpush
