@extends('layouts.employee')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">รายงานภาพรวม</h3>

    <div class="row g-4">
        {{-- จำนวนข่าว --}}
        <div class="col-md-3">
            <a href="{{ route('employee.news.index') }}" class="text-decoration-none">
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
        {{-- ยอดเข้าชมวันนี้ --}}
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">ยอดเข้าชม (วันนี้)</h5>
                        <p class="card-text fs-1 fw-bold">{{ number_format($todayViews) }}</p>
                    </div>
                    <i class="fas fa-eye fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        {{-- ยอดเข้าชมทั้งหมด --}}
        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">ยอดเข้าชมทั้งหมด</h5>
                        <p class="card-text fs-1 fw-bold">{{ number_format($totalViews) }}</p>
                    </div>
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 กราฟสองชุด --}}
    <div class="row mt-5">
        {{-- กราฟจำนวนข่าวรายเดือน --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">จำนวนข่าวรายเดือน (ปี {{ date('Y') }})</div>
                <div class="card-body">
                    <canvas id="newsChart"></canvas>
                </div>
            </div>
        </div>

        {{-- กราฟยอดเข้าชมรายเดือน --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">ยอดเข้าชมรายเดือน (ปี {{ date('Y') }})</div>
                <div class="card-body">
                    <canvas id="viewsChart"></canvas>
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
    // ✅ กราฟจำนวนข่าว
    const ctxNews = document.getElementById('newsChart').getContext('2d');
    new Chart(ctxNews, {
        type: 'bar',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'จำนวนข่าว',
                data: {!! $chartDataNews !!},
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // ✅ กราฟยอดเข้าชมรายเดือน
    const ctxViews = document.getElementById('viewsChart').getContext('2d');
    new Chart(ctxViews, {
        type: 'line',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'ยอดเข้าชม (ครั้ง)',
                data: {!! $chartDataViews !!},
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.3)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
@endpush
