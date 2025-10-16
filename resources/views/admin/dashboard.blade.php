@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">รายงานภาพรวม</h3>

    {{-- ✅ แสดงข้อความแจ้งเตือนผลลัพธ์ --}}
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        {{-- จำนวนข่าว --}}
        <div class="col-md-4">
            <a href="{{ route('admin.news.index') }}" class="text-decoration-none">
                <div class="card text-white bg-primary shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">ข่าวทั้งหมด</h5>
                            <p class="card-text fs-1 fw-bold">{{ $newsCount }}</p>
                        </div>
                        <i class="fas fa-newspaper fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        {{-- จำนวนพนักงาน --}}
        <div class="col-md-4">
            <a href="{{ route('admin.employees.index') }}" class="text-decoration-none">
                <div class="card text-white bg-success shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">เจ้าหน้าที่</h5>
                            <p class="card-text fs-1 fw-bold">{{ $employeeCount }}</p>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        {{-- ยอดเข้าชมวันนี้ --}}
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">ยอดเข้าชม (วันนี้)</h5>
                        <p class="card-text fs-1 fw-bold">{{ $todayViews }}</p>
                    </div>
                    <i class="fas fa-eye fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- กราฟ --}}
    <div class="row mt-5 justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">สรุปจำนวนข่าวรายเดือน (ปี {{ date('Y') }})</div>
                <div class="card-body">
                    <canvas id="newsChart"></canvas>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('newsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'จำนวนข่าว',
                data: {!! $chartData !!},
                backgroundColor: 'rgba(255, 105, 180, 0.5)',
                borderColor: 'rgba(255, 105, 180, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
});
</script>
@endpush
