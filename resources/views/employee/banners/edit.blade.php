@extends('layouts.employee')

@section('content')
<div class="card shadow-sm">
    <div class="card-header" style="background-color: #ffc107;">
        <h4 class="mb-0 text-dark">แก้ไขแบนเนอร์</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('employee.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- แสดงข้อความแจ้งข้อผิดพลาด --}}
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
                <div class="col-md-8">
                    {{-- ช่องสำหรับกำหนดวันที่ --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-bold">วันเริ่มแสดง</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', optional($banner->start_date)->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label fw-bold">วันสิ้นสุดการแสดง</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date', optional($banner->end_date)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alt_text" class="form-label fw-bold">ข้อความกำกับ (Alt Text)</label>
                        <input type="text" class="form-control" id="alt_text" name="alt_text" value="{{ old('alt_text', $banner->alt_text) }}">
                    </div>
                    <div class="mb-3">
                        <label for="link_url" class="form-label fw-bold">ลิงก์ (ถ้ามี)</label>
                        <input type="url" class="form-control" id="link_url" name="link_url" value="{{ old('link_url', $banner->link_url) }}" placeholder="https://example.com">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            เปิดใช้งาน (Active)
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    {{-- รูปภาพ --}}
                    <div class="mb-3">
                        <label for="image_path" class="form-label fw-bold">เปลี่ยนรูปภาพ (ถ้าต้องการ)</label>
                        <input type="file" class="form-control" id="image_path" name="image_path">
                        <div class="mt-2">
                            <small>รูปปัจจุบัน:</small><br>
                            <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->alt_text }}" class="img-thumbnail mt-1" style="max-height: 150px;">
                        </div>
                    </div>
                </div>
            </div>


            <button type="submit" class="btn btn-success">อัปเดตข้อมูล</button>
            <a href="{{ route('employee.banners.index') }}" class="btn btn-secondary">ยกเลิก</a>
        </form>
    </div>
</div>
@endsection
