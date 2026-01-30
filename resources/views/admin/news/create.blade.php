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

                {{-- 📰 หัวข้อข่าว --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">หัวข้อข่าว</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>

                {{-- 📁 หมวดหมู่หลัก --}}
                <div class="mb-3">
                    <label for="category" class="form-label fw-bold">หมวดหมู่หลัก</label>
                    <select class="form-select" id="category" name="category" required>
                        <option value="">-- กรุณาเลือกหมวดหมู่หลัก --</option>
                        @foreach ($categories as $mainCategory => $subcategories)
                            <option value="{{ $mainCategory }}"
                                data-subcategories="{{ json_encode($subcategories) }}"
                                {{ old('category', $selectedCategory) == $mainCategory ? 'selected' : '' }}>
                                {{ $mainCategory }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 🏷️ หมวดหมู่ย่อย --}}
                <div class="mb-3">
                    <label for="subcategory" class="form-label fw-bold">หมวดหมู่ย่อย</label>
                    <select class="form-select" id="subcategory" name="subcategory">
                        <option value="">-- เลือกหมวดหมู่ย่อย --</option>
                    </select>
                </div>

                {{-- 🎯 เลือกสาขาที่ต้องการส่งข่าวถึง --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">เลือกสาขาที่ต้องการส่งข่าวถึง (ถ้ามี)</label>
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="target_major[]" 
                               value="วิศวกรรมคอมพิวเตอร์"
                               id="major_com"
                               {{ in_array('วิศวกรรมคอมพิวเตอร์', old('target_major', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="major_com">วิศวกรรมคอมพิวเตอร์</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="target_major[]" 
                               value="วิศวกรรมไฟฟ้า"
                               id="major_elec"
                               {{ in_array('วิศวกรรมไฟฟ้า', old('target_major', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="major_elec">วิศวกรรมไฟฟ้า</label>
                    </div>

                    <small class="text-muted d-block mt-2">
                        * ถ้าไม่เลือก ระบบจะส่งถึงทุกสาขาโดยอัตโนมัติ
                    </small>
                </div>
                {{-- 🗓️ วันที่จัดกิจกรรม / ทุน --}}
                <div id="event_dates_container" class="row mb-3" style="display: none;">
                    <div class="col-md-6">
                        <label for="event_start_date" class="form-label fw-bold">วันเริ่มกิจกรรม</label>
                        <input type="date" class="form-control" id="event_start_date" name="event_start_date"
                               value="{{ old('event_start_date') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="event_end_date" class="form-label fw-bold">วันสิ้นสุดกิจกรรม</label>
                        <input type="date" class="form-control" id="event_end_date" name="event_end_date"
                               value="{{ old('event_end_date') }}">
                    </div>
                </div>

                {{-- ✍️ เนื้อหา --}}
                <div class="mb-3">
                    <label for="content" class="form-label fw-bold">เนื้อหา</label>
                    <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
                </div>

                {{-- 📄 เอกสารแนบ --}}
                <div class="mb-3">
                    <label for="document_file" class="form-label fw-bold">เอกสารแนบ (ถ้ามี)</label>
                    <input class="form-control" type="file" id="document_file" name="document_file">
                </div>

                {{-- 🖼️ รูปภาพหลัก --}}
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

                {{-- 🖼️ ภาพกิจกรรมเพิ่มเติม --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">ภาพกิจกรรมเพิ่มเติม</label>
                    <div id="activity_images_preview_container" class="d-flex flex-wrap gap-2 mb-2"></div>
                    <div id="activity_images_input_container" class="d-none"></div>
                    <button type="button" id="add_activity_image_btn" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus"></i> เพิ่มรูปภาพกิจกรรม
                    </button>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-1"></i> บันทึก
                    </button>
                    <a href="javascript:history.back()" class="btn btn-danger px-4">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById('category');
    const subcategorySelect = document.getElementById('subcategory');
    const eventDatesContainer = document.getElementById('event_dates_container');
    const oldSubcategory = "{{ old('subcategory') }}"; 

    // ✅ อัปเดตหมวดย่อย
    function updateSubcategories() {
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const subcategories = selectedOption.dataset.subcategories ? JSON.parse(selectedOption.dataset.subcategories) : [];
        subcategorySelect.innerHTML = '<option value="">-- เลือกหมวดหมู่ย่อย (ถ้ามี) --</option>';

        subcategories.forEach(sub => {
            const option = document.createElement('option');
            option.value = sub;
            option.textContent = sub;
            if (sub === oldSubcategory) option.selected = true;
            subcategorySelect.appendChild(option);
        });
    }
    updateSubcategories();
    categorySelect.addEventListener('change', updateSubcategories);

    // ✅ แสดงช่องวันที่เฉพาะ "กิจกรรม" หรือ "ทุนการศึกษา"
    function toggleEventDates() {
        const value = categorySelect.value;
        eventDatesContainer.style.display = (value === 'กิจกรรม' || value === 'ทุนการศึกษา') ? 'flex' : 'none';
    }
    toggleEventDates();
    categorySelect.addEventListener('change', toggleEventDates);

    // ✅ แสดง Preview รูปหลัก
    const mainImageInput = document.getElementById('image_input');
    const selectMainImageBtn = document.getElementById('select_main_image_btn');
    const mainImagePreviewContainer = document.getElementById('main_image_preview_container');

    selectMainImageBtn.addEventListener('click', () => mainImageInput.click());
    mainImageInput.addEventListener('change', e => {
        const file = e.target.files[0];
        mainImagePreviewContainer.innerHTML = '';
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => {
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.className = 'img-thumbnail';
                img.style.height = '120px';
                mainImagePreviewContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });

    // ✅ จัดการรูปภาพกิจกรรมเพิ่มเติม
    const addImageBtn = document.getElementById('add_activity_image_btn');
    const previewContainer = document.getElementById('activity_images_preview_container');
    const inputContainer = document.getElementById('activity_images_input_container');
    let counter = 0;

    addImageBtn.addEventListener('click', function() {
        // 🧹 ล้าง input เดิมก่อนเพิ่มใหม่ (กันแนบซ้ำ)
        document.querySelectorAll('#activity_images_input_container input').forEach(i => i.remove());

        counter++;
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'activity_images[]';
        input.id = 'activity_image_' + counter;
        input.accept = 'image/*';
        input.classList.add('d-none');
        inputContainer.appendChild(input);
        input.click();

        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'position-relative d-inline-block';
                    const img = document.createElement('img');
                    img.src = ev.target.result;
                    img.className = 'img-thumbnail';
                    img.style.height = '80px';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle';
                    removeBtn.innerHTML = '<i class="fas fa-times fa-xs"></i>';
                    removeBtn.addEventListener('click', () => {
                        input.remove();
                        wrapper.remove();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // ✅ ป้องกันกดปุ่มบันทึกซ้ำ
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังบันทึก...';
    });
});
</script>
@endpush
