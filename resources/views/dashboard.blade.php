@extends('layouts.app')

@section('styles')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.dashboard-card{
    border:none;
    border-radius:15px;
    transition:0.3s;
}
.dashboard-card:hover{
    transform:translateY(-5px);
}
.dashboard-icon{
    font-size:28px;
    margin-bottom:10px;
}
.dashboard-number{
    font-size:28px;
    font-weight:bold;
}

canvas {
    max-height: 300px;
}

h1 {
    color: black !important;
}

</style>

@endsection


@section('content')

<div class="mb-4">
        <h1><strong>Dashboard</strong></h1>

<div class="row justify-content-center g-4">

<!-- Total Tentor -->
<div class="col-lg-3 col-md-6">
<div class="card dashboard-card shadow-sm">
<div class="card-body text-center">
<div class="dashboard-icon text-primary">
<i class="fa-solid fa-chalkboard-user"></i>
</div>
<h6 class="text-muted">Total Tentor Aktif</h6>
<div class="dashboard-number text-primary">
{{ $totalTentor }}
</div>
</div>
</div>
</div>

<!-- Absensi -->
<div class="col-lg-3 col-md-6">
<div class="card dashboard-card shadow-sm">
<div class="card-body text-center">
<div class="dashboard-icon text-success">
<i class="fa-solid fa-user-check"></i>
</div>
<h6 class="text-muted">Absensi Hari Ini</h6>
<div class="dashboard-number text-success">
{{ $absensiHariIni }}
</div>
</div>
</div>
</div>

<!-- Cuti -->
<div class="col-lg-3 col-md-6">
<div class="card dashboard-card shadow-sm">
<div class="card-body text-center">
<div class="dashboard-icon text-warning">
<i class="fa-solid fa-calendar-xmark"></i>
</div>
<h6 class="text-muted">Cuti Menunggu</h6>
<div class="dashboard-number text-warning">
{{ $cutiMenunggu }}
</div>
</div>
</div>
</div>

<!-- Gaji -->
<div class="col-lg-3 col-md-6">
<div class="card dashboard-card shadow-sm">
<div class="card-body text-center">
<div class="dashboard-icon text-danger">
<i class="fa-solid fa-money-bill-wave"></i>
</div>
<h6 class="text-muted">Total Gaji Bulan Ini</h6>
<div class="dashboard-number text-danger">
Rp {{ number_format($totalGajiBulanIni,0,',','.') }}
</div>
</div>
</div>
</div>

</div>


<!-- CHART ATAS -->
<div class="row mt-5">

<div class="col-md-6">
<div class="card shadow-sm border-0 p-4">
<h5>Absensi Hari Ini</h5>
<canvas id="pieChart"></canvas>
</div>
</div>

<div class="col-md-6">
<div class="card shadow-sm border-0 p-4">
<h5>Cuti per Bulan</h5>
<canvas id="cutiChart"></canvas>
</div>
</div>

</div>


<!-- CHART BAWAH -->
<div class="row mt-4">

<div class="col-md-6">
<div class="card shadow-sm border-0 p-4">
<h5>Absensi per Tentor</h5>
<canvas id="absensiTentorChart"></canvas>
</div>
</div>

<div class="col-md-6">
<div class="card shadow-sm border-0 p-4">
<h5>Gaji per Tentor</h5>
<canvas id="gajiChart"></canvas>
</div>
</div>

</div>

</div>


<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// COMMON STYLE
const commonOptions = {
    responsive: true,
    plugins: {
        legend: {
            labels: {
                font: {
                    size: 12
                }
            }
        }
    }
};


// PIE CHART
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Valid','Menunggu','Ditolak'],
        datasets: [{
            data: [{{ $hadir }}, {{ $menunggu }}, {{ $ditolak }}],
            backgroundColor: ['#22c55e','#facc15','#ef4444'],
            borderWidth: 0
        }]
    },
    options: {
        ...commonOptions,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});


// CUTI PER BULAN
new Chart(document.getElementById('cutiChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($labelBulan) !!},
        datasets: [{
            label: 'Cuti',
            data: {!! json_encode($cutiPerBulan) !!},
            backgroundColor: '#6366f1',
            borderRadius: 8,
            barThickness: 20
        }]
    },
    options: {
        ...commonOptions,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    precision: 0
                },
                grid: {
                    color: '#eee'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});


// ABSENSI PER TENTOR
new Chart(document.getElementById('absensiTentorChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($absensiPerTentor->pluck('nama')) !!},
        datasets: [{
            label: 'Hadir',
            data: {!! json_encode($absensiPerTentor->pluck('total')) !!},
            backgroundColor: '#3b82f6',
            borderRadius: 8,
            barThickness: 25
        }]
    },
    options: {
        ...commonOptions,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    precision: 0
                },
                grid: {
                    color: '#eee'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});


// GAJI PER TENTOR
new Chart(document.getElementById('gajiChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($gajiPerTentor->pluck('nama')) !!},
        datasets: [{
            label: 'Gaji',
            data: {!! json_encode($gajiPerTentor->pluck('total')) !!},
            backgroundColor: '#10b981',
            borderRadius: 8,
            barThickness: 25
        }]
    },
    options: {
        ...commonOptions,
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#eee'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

</script>

@endsection