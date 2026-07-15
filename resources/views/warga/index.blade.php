
@extends('sidewarga')

@section('title', 'Dashboard Warga')
@section('header', 'Dashboard Warga')

@section('konten')

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- Alpine.js (hapus jika sudah di-load pada layout sidewarga) --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<div
    x-data="{ loaded:false }"
    x-init="setTimeout(() => loaded = true, 150)"
    class="space-y-6"
>

    {{-- Header --}}
    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Dashboard Warga
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitoring Pengurus, Petugas, Hibah dan Kegiatan
                E-Trash Pokmas Griya Asieg.
            </p>

        </div>

        <div class="flex items-center gap-3">

            <div
                class="rounded-xl border border-green-200 bg-green-50 px-4 py-2">

                <div class="text-xs text-green-600">
                    Status Sistem
                </div>

                <div class="font-semibold text-green-700">
                    Online
                </div>

            </div>

            <div
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 shadow-sm">

                <div class="text-xs text-slate-500">
                    Hari Ini
                </div>

                <div class="font-semibold text-slate-700">
                    {{ now()->translatedFormat('d F Y') }}
                </div>

            </div>

        </div>

    </div>

    {{-- GRID DASHBOARD --}}
    <div class="grid grid-cols-12 gap-6">


    {{-- ========================================================= --}}
    {{-- HERO DASHBOARD --}}
    {{-- ========================================================= --}}
    <div
        x-show="loaded"
        x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="col-span-12 lg:col-span-8"
    >

        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 p-8 text-white shadow-xl">

            {{-- Background Decoration --}}
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-20 left-1/2 h-72 w-72 rounded-full bg-white/5"></div>

            <div class="relative z-10">

                <div class="flex flex-col justify-between gap-8 lg:flex-row lg:items-center">

                    {{-- Welcome --}}
                    <div class="max-w-2xl">

                        <span class="inline-flex rounded-full bg-white/20 px-4 py-1 text-sm backdrop-blur">
                            👋 Selamat Datang
                        </span>

                        <h2 class="mt-4 text-4xl font-bold leading-tight">
                            Halo,
                            <span class="text-yellow-300">
                                {{ Auth::user()->nama }}
                            </span>
                        </h2>

                        <p class="mt-4 max-w-xl text-green-50 leading-7">
                            Selamat datang di Dashboard
                            <strong>E-Trash Pokmas Griya Asieg</strong>.
                            Pantau data pengurus, petugas,
                            kegiatan, serta hibah dalam satu
                            dashboard yang sederhana dan mudah dipahami.
                        </p>

                    </div>

                    {{-- Status --}}
                    <div class="rounded-2xl bg-white/15 p-6 backdrop-blur-md">

                        <div class="text-sm text-green-100">
                            Status Sistem
                        </div>

                        <div class="mt-2 flex items-center gap-2">

                            <span class="h-3 w-3 rounded-full bg-lime-300 animate-pulse"></span>

                            <span class="text-lg font-semibold">
                                Online
                            </span>

                        </div>

                        <div class="mt-6 border-t border-white/20 pt-4">

                            <div class="text-sm text-green-100">
                                Hari Ini
                            </div>

                            <div class="mt-1 font-semibold">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Statistik --}}
                <div class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-4">

                    <div class="rounded-2xl bg-white/15 p-5 backdrop-blur hover:bg-white/20 transition">

                        <div class="text-3xl font-bold">
                            {{ $pengurus->count() }}
                        </div>

                        <div class="mt-2 text-sm text-green-100">
                            Pengurus
                        </div>

                    </div>

                    <div class="rounded-2xl bg-white/15 p-5 backdrop-blur hover:bg-white/20 transition">

                        <div class="text-3xl font-bold">
                            {{ $petugas->count() }}
                        </div>

                        <div class="mt-2 text-sm text-green-100">
                            Petugas
                        </div>

                    </div>

                    <div class="rounded-2xl bg-white/15 p-5 backdrop-blur hover:bg-white/20 transition">

                        <div class="text-3xl font-bold">
                            {{ $kegiatan->count() }}
                        </div>

                        <div class="mt-2 text-sm text-green-100">
                            Kegiatan
                        </div>

                    </div>

                    <div class="rounded-2xl bg-white/15 p-5 backdrop-blur hover:bg-white/20 transition">

                        <div class="text-3xl font-bold">
                            {{ $hibah->count() }}
                        </div>

                        <div class="mt-2 text-sm text-green-100">
                            Hibah
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- DONUT CHART --}}
    {{-- ========================================================= --}}
    <div
        x-show="loaded"
        x-transition
        class="col-span-12 lg:col-span-4"
    >

        <div class="rounded-3xl bg-white shadow-lg h-full p-6">

            <div class="flex items-center justify-between">

                <h3 class="text-lg font-bold text-slate-800">
                    ❤️ Grafik Hibah
                </h3>

                <span class="text-xs text-slate-400">
                    Donut Chart
                </span>

            </div>

            <div class="mt-6 h-72">

                <canvas id="hibahChart"></canvas>

            </div>

        </div>

    </div>

<div
    x-show="loaded"
    x-transition
    class="col-span-12 lg:col-span-4"
>
    <div class="h-full rounded-3xl bg-white shadow-lg p-6 flex flex-col">

        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-slate-800">
                🧭 Struktur Organisasi
            </h3>

            <span class="text-xs text-slate-400">
                {{ $pengurus->count() }} Orang
            </span>
        </div>

        <div class="flex-1 space-y-3 overflow-y-auto">

            @foreach($pengurus as $p)

                <div class="flex items-center justify-between rounded-xl border border-slate-100 p-3 hover:bg-green-50 transition">

                    <div>

                        <div class="font-semibold text-slate-700">
                            {{ $p->nama }}
                        </div>

                        <div class="text-xs text-slate-400">
                            {{ $p->jabatan->nama_jabatan ?? '-' }}
                        </div>

                    </div>

                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Aktif
                    </span>

                </div>

            @endforeach

        </div>

    </div>
</div>

<div
    x-show="loaded"
    x-transition
    class="col-span-12 lg:col-span-4"
>

    <div class="h-full rounded-3xl bg-white shadow-lg p-6 flex flex-col">

        <div class="flex items-center justify-between mb-5">

            <h3 class="text-lg font-bold text-slate-800">
                👷 Petugas
            </h3>

            <span class="text-xs text-slate-400">
                {{ $petugas->count() }} Orang
            </span>

        </div>

        <div class="flex-1 space-y-3 overflow-y-auto">

            @foreach($petugas as $t)

                <div class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 hover:bg-blue-50 transition">

                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold">

                        {{ strtoupper(substr($t->nama,0,1)) }}

                    </div>

                    <div>

                        <div class="font-semibold text-slate-700">
                            {{ $t->nama }}
                        </div>

                        <div class="text-xs text-slate-400">
                            Petugas E-Trash
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

<div
    x-show="loaded"
    x-transition
    class="col-span-12 lg:col-span-4"
>

    <div class="h-full rounded-3xl bg-white shadow-lg p-6 flex flex-col">

        <div class="flex items-center justify-between mb-5">

            <h3 class="text-lg font-bold text-slate-800">
                👥 Total Warga
            </h3>

            <span class="text-xs text-slate-400">
                {{ $totalWarga }} Orang
            </span>

        </div>

        <div class="flex-1 flex items-center justify-center">

            <div class="text-center">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-indigo-100 text-4xl">

                    👥

                </div>

                <div class="mt-5 text-5xl font-bold text-indigo-600">

                    {{ $totalWarga }}

                </div>

                <div class="mt-2 text-sm text-slate-500">

                    Warga Terdaftar

                </div>

            </div>

        </div>

    </div>

</div>



    {{-- ========================================================= --}}
    {{-- RINGKASAN HIBAH --}}
    {{-- ========================================================= --}}
    <div
        x-show="loaded"
        x-transition
        class="col-span-12"
    >

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="rounded-2xl bg-gradient-to-r from-green-500 to-green-600 p-6 text-white shadow-lg">

                <div class="text-sm text-green-100">

                    Total Hibah

                </div>

                <div class="mt-2 text-3xl font-bold">

                    {{ $hibah->count() }}

                </div>

            </div>

            <div class="rounded-2xl bg-gradient-to-r from-blue-500 to-sky-500 p-6 text-white shadow-lg">

                <div class="text-sm text-blue-100">

                    Nominal Tertinggi

                </div>

                <div class="mt-2 text-2xl font-bold">

                    Rp {{ number_format($hibah->max('nominal') ?? 0,0,',','.') }}

                </div>

            </div>

            <div class="rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 p-6 text-white shadow-lg">

                <div class="text-sm text-orange-100">

                    Rata-rata Hibah

                </div>

                <div class="mt-2 text-2xl font-bold">

                    Rp {{ number_format($hibah->avg('nominal') ?? 0,0,',','.') }}

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- GRAFIK TREN HIBAH --}}
    {{-- ========================================================= --}}
    <div
        x-show="loaded"
        x-transition
        class="col-span-12"
    >

        <div class="rounded-3xl bg-white shadow-lg p-6">

            <div class="flex items-center justify-between mb-6">

                <div>

                    <h3 class="text-lg font-bold text-slate-800">
                        📈 Tren Hibah Bulanan
                    </h3>

                    <p class="text-sm text-slate-500">
                        Statistik hibah selama tahun {{ date('Y') }}
                    </p>

                </div>

            </div>

            <div class="h-96">

                <canvas id="lineHibah"></canvas>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- KEGIATAN TERBARU --}}
    {{-- ========================================================= --}}
    <div
        x-show="loaded"
        x-transition
        class="col-span-12"
    >

        <div class="rounded-3xl bg-white shadow-lg p-6">

            <div class="flex items-center justify-between mb-6">

                <div>

                    <h3 class="text-lg font-bold text-slate-800">
                        📅 Kegiatan Terbaru
                    </h3>

                    <p class="text-sm text-slate-500">
                        Informasi kegiatan terbaru Pokmas Griya Asieg
                    </p>

                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

                @forelse($kegiatan->take(4) as $k)

                    <div
                        class="group rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:-translate-y-1 hover:border-green-300 hover:bg-white hover:shadow-lg">

                        <div
                            class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-xl">

                            📌

                        </div>

                        <h4 class="font-semibold text-slate-800 line-clamp-2">

                            {{ $k->nama_kegiatan }}

                        </h4>

                        <p class="mt-3 text-sm text-slate-500 line-clamp-3">

                            {{ \Illuminate\Support\Str::limit($k->link ?? '-', 120) }}

                        </p>

                        <div class="mt-5">

                            <span
                                class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">

                                Kegiatan

                            </span>

                        </div>

                    </div>

                @empty

                    <div class="col-span-4">

                        <div
                            class="rounded-2xl border border-dashed border-slate-300 py-14 text-center">

                            <div class="text-5xl">
                                📭
                            </div>

                            <div class="mt-4 font-semibold text-slate-600">

                                Belum ada kegiatan.

                            </div>

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | DONUT CHART
    |--------------------------------------------------------------------------
    */

    const donutCanvas = document.getElementById('hibahChart');

    if (donutCanvas) {

        new Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: @json($labelHibah),
                datasets: [{
                    data: @json($dataHibah),
                    backgroundColor: [
                        '#10B981',
                        '#22C55E',
                        '#4ADE80',
                        '#86EFAC',
                        '#BBF7D0',
                        '#34D399',
                        '#059669'
                    ],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {

                responsive: true,
                maintainAspectRatio: false,

                cutout: '70%',

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 18
                        }

                    }

                }

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | LINE CHART
    |--------------------------------------------------------------------------
    */

    const lineCanvas = document.getElementById('lineHibah');

    if (lineCanvas) {

        new Chart(lineCanvas, {

            type: 'line',

            data: {

                labels: @json($labelHibah),

                datasets: [{

                    label: 'Jumlah Hibah',

                    data: @json($dataHibah),

                    borderColor: '#16A34A',

                    backgroundColor: 'rgba(22,163,74,.12)',

                    fill: true,

                    tension: .35,

                    pointRadius: 4,

                    pointHoverRadius: 6,

                    pointBackgroundColor: '#16A34A',

                    borderWidth: 3

                }]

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

                        display: false

                    }

                },

                scales: {

                    x: {

                        grid: {

                            display: false

                        }

                    },

                    y: {

                        beginAtZero: true,

                        ticks: {

                            precision: 0

                        },

                        grid: {

                            color: '#E2E8F0'

                        }

                    }

                }

            }

        });

    }

});
</script>

@endsection
