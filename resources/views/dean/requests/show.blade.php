@extends('layouts.dean')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm" style="max-width: 800px; margin:auto;">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📖 รายละเอียดคำร้อง</h4>
            <small class="fw-bold">
                วันที่ร้องขอ: {{ $requestForm->request_date->format('d/m/Y') }}
            </small>
        </div>
        <div class="card-body">
            <h5 class="fw-bold text-primary mb-3">{{ $requestForm->title }}</h5>
            <p class="text-muted" style="line-height: 1.6;">
                {{ $requestForm->description ?? '-' }}
            </p>
            <hr>
            <p><strong>ผู้ส่งคำร้อง:</strong> {{ $requestForm->email }}</p>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('dean.requests.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> ย้อนกลับ
            </a>
        </div>
    </div>
</div>
@endsection
