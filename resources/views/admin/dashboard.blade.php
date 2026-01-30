@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">รายงานภาพรวม</h3>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-md-3">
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

        {{-- เจ้าหน้าที่ --}}
        <div class="col-md-3">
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

        <div class="col-md-3">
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
        <div class="col-md-3">
            <div class="card text-white bg-info shadow-sm h-100">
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

    {{-- ✅ กราฟสองชุด --}}
    <div class="row mt-5">
        {{-- กราฟจำนวนข่าวรายเดือน --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    จำนวนข่าวรายเดือน (ปี {{ date('Y') }})
                </div>
                <div class="card-body">
                    <canvas id="newsChart"></canvas>
                </div>
            </div>
        </div>

        {{-- กราฟยอดเข้าชมรายเดือน --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    ยอดเข้าชมรายเดือน (ปี {{ date('Y') }})
                </div>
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

    // ✅ กราฟยอดเข้าชมรายเดือน
    const ctxViews = document.getElementById('viewsChart').getContext('2d');
    new Chart(ctxViews, {
        type: 'line',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'ยอดเข้าชม (ครั้ง)',
                data: {!! $chartDataViews !!},
                backgroundColor: 'rgba(75, 192, 192, 0.3)',
                borderColor: 'rgba(75, 192, 192, 1)',
                fill: true,
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>
@endpush
