@extends('sidepetugas')

@section('title', 'Dashboard Petugas')
@section('header', 'Dashboard Petugas')

@section('konten')

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<style>

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.fade-up{
    animation:fadeUp .7s ease forwards;
}

.delay-1{
    animation-delay:.2s;
    opacity:0;
}

.delay-2{
    animation-delay:.4s;
    opacity:0;
}

.dashboard-card{
    transition:.35s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}

.circle-progress{
    position:relative;
    width:120px;
    height:120px;
    margin:auto;
}

.circle-progress svg{
    width:120px;
    height:120px;
    transform:rotate(-90deg);
}

.circle-progress circle{
    fill:none;
    stroke-width:10;
}

.circle-bg{
    stroke:#e5e7eb;
}

.circle-fill{
    stroke-linecap:round;
    stroke-dasharray:377;
    stroke-dashoffset:377;
    transition:1.5s ease;
}

.circle-text{
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
}

.circle-text h2{
    font-size:26px;
    font-weight:bold;
    color:#0f172a;
}

.circle-text span{
    color:#64748b;
    font-size:13px;
}

</style>

<div class="space-y-6">

    {{-- Header --}}
    <div class="fade-up">

        <div class="bg-gradient-to-r from-green-700 via-green-600 to-emerald-500 rounded-3xl shadow-xl px-8 py-8">

            <div class="flex justify-between items-center">

                <div>

                    <h1 class="text-3xl font-bold text-white">

                        Selamat Datang,
                        {{ Auth::user()->nama }}

                    </h1>

                    <p class="text-green-100 mt-2">

                        Dashboard Monitoring
                        <strong>E-Trash Pokmas Griya Asri</strong>

                    </p>

                </div>

                <div class="hidden lg:block">

                    <i class="fas fa-recycle text-white/30 text-8xl"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Grafik + Ringkasan --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 fade-up delay-1">

        {{-- Grafik Penjualan --}}
        <div class="xl:col-span-2">

            <div class="dashboard-card bg-white rounded-3xl shadow-lg p-6 h-[420px]">

                <div class="flex justify-between items-center mb-5">

                    <div>

                        <h2 class="text-xl font-bold text-slate-800">

                            Grafik Penjualan Tahun {{ date('Y') }}

                        </h2>

                        <p class="text-slate-500 text-sm mt-1">

                            Total transaksi penjualan sampah setiap bulan.

                        </p>

                    </div>

                    <span class="bg-green-100 text-green-700 px-3 py-2 rounded-xl text-sm">

                        <i class="fas fa-chart-line mr-2"></i>
                        Live

                    </span>

                </div>

                <canvas id="grafikPenjualan"></canvas>

            </div>

        </div>

        {{-- Card statistik akan dimulai pada bagian 2 --}}
        <div class="space-y-4">
                        {{-- Total Warga --}}
            <div class="dashboard-card bg-white rounded-3xl shadow-lg p-5">

                <div class="flex items-center gap-5">

                    <div class="circle-progress">

                        <svg>

                            <circle
                                class="circle-bg"
                                cx="60"
                                cy="60"
                                r="60">
                            </circle>

                            <circle
                                id="circleWarga"
                                class="circle-fill"
                                cx="60"
                                cy="60"
                                r="60"
                                stroke="#16a34a">
                            </circle>

                        </svg>

                        <div class="circle-text">

                            <h2>{{ $totalWarga }}</h2>

                            <span>Warga</span>

                        </div>

                    </div>

                    <div>

                        <i class="fas fa-users text-3xl text-green-600 mb-2"></i>

                        <h3 class="font-bold text-slate-800">

                            Total Warga

                        </h3>

                        <p class="text-sm text-slate-500">

                            Seluruh warga terdaftar.

                        </p>

                    </div>

                </div>

            </div>

            {{-- Jenis Sampah --}}
            <div class="dashboard-card bg-white rounded-3xl shadow-lg p-5">

                <div class="flex items-center gap-5">

                    <div class="circle-progress">

                        <svg>

                            <circle
                                class="circle-bg"
                                cx="60"
                                cy="60"
                                r="60">
                            </circle>

                            <circle
                                id="circleSampah"
                                class="circle-fill"
                                cx="60"
                                cy="60"
                                r="60"
                                stroke="#f59e0b">
                            </circle>

                        </svg>

                        <div class="circle-text">

                            <h2>{{ $totalSampah }}</h2>

                            <span>Jenis</span>

                        </div>

                    </div>

                    <div>

                        <i class="fas fa-trash text-3xl text-yellow-500 mb-2"></i>

                        <h3 class="font-bold text-slate-800">

                            Jenis Sampah

                        </h3>

                        <p class="text-sm text-slate-500">

                            Jenis sampah yang dapat dijual.

                        </p>

                    </div>

                </div>

            </div>
                        {{-- Total Transaksi --}}
            <div class="dashboard-card bg-white rounded-3xl shadow-lg p-5">

                <div class="flex items-center gap-5">

                    <div class="circle-progress">

                        <svg>

                            <circle
                                class="circle-bg"
                                cx="60"
                                cy="60"
                                r="60">
                            </circle>

                            <circle
                                id="circlePenjualan"
                                class="circle-fill"
                                cx="60"
                                cy="60"
                                r="60"
                                stroke="#2563eb">
                            </circle>

                        </svg>

                        <div class="circle-text">

                            <h2>{{ $totalPenjualan }}</h2>

                            <span>Transaksi</span>

                        </div>

                    </div>

                    <div>

                        <i class="fas fa-receipt text-3xl text-blue-600 mb-2"></i>

                        <h3 class="font-bold text-slate-800">

                            Total Transaksi

                        </h3>

                        <p class="text-sm text-slate-500">

                            Penjualan sampah yang telah dilakukan.

                        </p>

                    </div>

                </div>

            </div>

            {{-- Total Berat --}}
            <div class="dashboard-card bg-white rounded-3xl shadow-lg p-5">

                <div class="flex items-center gap-5">

                    <div class="circle-progress">

                        <svg>

                            <circle
                                class="circle-bg"
                                cx="60"
                                cy="60"
                                r="60">
                            </circle>

                            <circle
                                id="circleBerat"
                                class="circle-fill"
                                cx="60"
                                cy="60"
                                r="60"
                                stroke="#dc2626">
                            </circle>

                        </svg>

                        <div class="circle-text">

                            <h2>{{ number_format($totalBerat,0) }}</h2>

                            <span>Kg</span>

                        </div>

                    </div>

                    <div>

                        <i class="fas fa-weight-scale text-3xl text-red-500 mb-2"></i>

                        <h3 class="font-bold text-slate-800">

                            Total Sampah

                        </h3>

                        <p class="text-sm text-slate-500">

                            Total berat sampah yang telah dikelola.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>
    <script>

const ctx = document
    .getElementById('grafikPenjualan')
    .getContext('2d');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: @json($labelBulan),

        datasets: [

            {

                label: 'Jumlah Penjualan',

                data: @json($dataGrafik),

                borderColor: '#16a34a',

                backgroundColor: 'rgba(22,163,74,.12)',

                borderWidth: 3,

                fill: true,

                tension: .35,

                pointRadius: 5,

                pointHoverRadius: 8,

                pointBackgroundColor: '#16a34a'

            }

        ]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        interaction: {

            mode: 'index',

            intersect: false

        },

        plugins: {

            legend: {

                display: true,

                labels: {

                    color: '#334155',

                    font: {

                        size: 13,

                        weight: 'bold'

                    }

                }

            },

            tooltip: {

                backgroundColor: '#15803d',

                titleColor: '#fff',

                bodyColor: '#fff',

                displayColors: false,

                padding: 12

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {

                    precision: 0,

                    color: '#64748b'

                },

                grid: {

                    color: '#e2e8f0'

                }

            },

            x: {

                ticks: {

                    color: '#64748b'

                },

                grid: {

                    display: false

                }

            }

        }

    }

});

</script>
<script>

const keliling = 377;

function animasiCircle(id, persen)
{
    const circle = document.getElementById(id);

    const offset = keliling - (keliling * persen / 100);

    circle.style.strokeDashoffset = offset;
}

// =======================
// Animasi Circular Progress
// =======================

animasiCircle(
    'circleWarga',
    Math.min(({{ $totalWarga }} / 100) * 100, 100)
);

animasiCircle(
    'circleSampah',
    Math.min(({{ $totalSampah }} / 50) * 100, 100)
);

animasiCircle(
    'circlePenjualan',
    Math.min(({{ $totalPenjualan }} / 500) * 100, 100)
);

animasiCircle(
    'circleBerat',
    Math.min(({{ $totalBerat }} / 1000) * 100, 100)
);

</script>
@endsection