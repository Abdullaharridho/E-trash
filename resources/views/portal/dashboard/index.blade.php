@extends('navbar')

@section('konten')

<style>
    /* Fade Up */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-up {
        animation: fadeUp 1s ease forwards;
    }


    /* Floating gambar */
    @keyframes floating {
        0% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-15px);
        }

        100% {
            transform: translateY(0);
        }
    }

    .floating {
        animation: floating 4s ease-in-out infinite;
    }


    /* Hover Card */
    .card-hover {
        transition: all .4s ease;
    }

    .card-hover:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, .15);
    }


    /* Tombol Glow */
    .btn-glow {
        transition: .3s;
    }

    .btn-glow:hover {
        box-shadow:
            0 0 20px #16a34a,
            0 0 40px #22c55e;
    }


    /* Icon berputar */
    .icon-spin {
        transition: .7s;
    }

    .icon-spin:hover {
        transform: rotate(360deg);
    }
</style>


<!-- Hero -->
<section class="bg-gradient-to-b from-green-50 to-white">

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">

        <div class="grid lg:grid-cols-2 gap-12 items-center">


            <!-- Konten -->
            <div class="fade-up">

                <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-5 py-2 rounded-full font-medium">
                    ♻️ Sistem Bank Sampah Digital
                </span>


                <h1 class="mt-6 text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">

                    Kelola Sampah Lebih
                    <span class="text-green-700">
                        Mudah,
                    </span>

                    Lebih Bernilai

                </h1>


                <p class="mt-6 text-lg text-gray-600 leading-relaxed">

                    E-Trash hadir untuk membantu warga mencatat tabungan sampah,
                    memantau jadwal pengambilan, dan melihat hasil penjualan
                    sampah secara transparan dalam satu platform digital.

                </p>


                <p class="mt-4 text-lg text-gray-600 leading-relaxed">

                    Bersama Pokmas Griya Asieg, setiap sampah yang dikelola dengan
                    baik dapat memberikan manfaat ekonomi sekaligus menjaga
                    kebersihan lingkungan sekitar.

                </p>


                <div class="mt-10 flex flex-wrap gap-4">


                    <a href="/login"
                        class="btn-glow bg-green-700 hover:bg-green-800 text-white px-8 py-4 rounded-xl font-semibold shadow-lg transition">

                        Mulai Menabung

                    </a>


                    <a href="/portal_kegiatan"
                        class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 px-8 py-4 rounded-xl font-semibold shadow transition">

                        Lihat Kegiatan

                    </a>


                </div>


                <!-- Statistik -->
                <div class="mt-12 flex flex-wrap gap-8">


                    <div>
                        <h3 class="text-3xl font-bold text-green-700">
                            100+
                        </h3>

                        <p class="text-gray-600">
                            Nasabah Aktif
                        </p>
                    </div>


                    <div>
                        <h3 class="text-3xl font-bold text-green-700">
                            1 Ton+
                        </h3>

                        <p class="text-gray-600">
                            Sampah Terkelola
                        </p>
                    </div>


                    <div>
                        <h3 class="text-3xl font-bold text-green-700">
                            24/7
                        </h3>

                        <p class="text-gray-600">
                            Akses Informasi
                        </p>
                    </div>


                </div>

            </div>


            <!-- Gambar -->
            <div class="relative">

                <div class="absolute -inset-4 bg-green-200 rounded-3xl blur-3xl opacity-30">
                </div>


                <img
                    src="{{ asset('storage/dashboard/dashboard.png') }}"
                    alt="Dashboard E-Trash"
                    class="relative w-full rounded-3xl shadow-2xl floating">


            </div>


        </div>

    </div>

</section>
<!-- Jenis Sampah -->

<section class="py-20 bg-green-50">

    <div class="max-w-7xl mx-auto px-6">


        <!-- Judul -->
        <div class="text-center mb-12 fade-up">

            <h2 class="text-4xl font-bold text-green-800 inline-flex items-center gap-3">

                <i class="fas fa-leaf text-green-600 icon-spin"></i>

                Jenis Sampah Yang Diterima

                <i class="fas fa-leaf text-green-600 icon-spin"></i>

            </h2>

        </div>


        <!-- Card -->
        <div class="grid lg:grid-cols-5 md:grid-cols-2 gap-6">


            <!-- Plastik -->
            <div class="card-hover bg-white border rounded-3xl p-6 text-center shadow-sm">

                <div class="w-24 h-24 mx-auto mb-4 flex items-center justify-center bg-green-100 rounded-full">

                    <i class="fas fa-bottle-water text-5xl text-green-700 icon-spin"></i>

                </div>

                <h3 class="font-bold text-lg text-gray-800">

                    Botol Plastik

                </h3>

                <p class="text-gray-500 text-sm mt-2">

                    Botol minuman, galon bekas, dan kemasan plastik lainnya.

                </p>

                <div class="mt-4">

                    <i class="fas fa-recycle text-3xl text-green-600 icon-spin"></i>

                </div>

            </div>



            <!-- Barang Bekas -->
            <div class="card-hover bg-white border rounded-3xl p-6 text-center shadow-sm">

                <div class="w-24 h-24 mx-auto mb-4 flex items-center justify-center bg-green-100 rounded-full">

                    <i class="fas fa-box-open text-5xl text-green-700 icon-spin"></i>

                </div>

                <h3 class="font-bold text-lg text-gray-800">

                    Barang Bekas

                </h3>

                <p class="text-gray-500 text-sm mt-2">

                    Mainan, peralatan rumah tangga, dan barang layak daur ulang.

                </p>

                <div class="mt-4">

                    <i class="fas fa-recycle text-3xl text-green-600 icon-spin"></i>

                </div>

            </div>



            <!-- Kertas -->
            <div class="card-hover bg-white border rounded-3xl p-6 text-center shadow-sm">

                <div class="w-24 h-24 mx-auto mb-4 flex items-center justify-center bg-green-100 rounded-full">

                    <i class="fas fa-book text-5xl text-green-700 icon-spin"></i>

                </div>

                <h3 class="font-bold text-lg text-gray-800">

                    Kertas / Buku

                </h3>

                <p class="text-gray-500 text-sm mt-2">

                    Buku bekas, koran, majalah, dan berbagai jenis kertas.

                </p>

                <div class="mt-4">

                    <i class="fas fa-recycle text-3xl text-green-600 icon-spin"></i>

                </div>

            </div>



            <!-- Besi -->
            <div class="card-hover bg-white border rounded-3xl p-6 text-center shadow-sm">

                <div class="w-24 h-24 mx-auto mb-4 flex items-center justify-center bg-green-100 rounded-full">

                    <i class="fas fa-screwdriver-wrench text-5xl text-green-700 icon-spin"></i>

                </div>

                <h3 class="font-bold text-lg text-gray-800">

                    Besi Bekas

                </h3>

                <p class="text-gray-500 text-sm mt-2">

                    Besi tua, alumunium, logam dan material sejenis.

                </p>

                <div class="mt-4">

                    <i class="fas fa-recycle text-3xl text-green-600 icon-spin"></i>

                </div>

            </div>



            <!-- Info -->
            <div class="card-hover bg-gradient-to-br from-green-700 to-green-900 rounded-3xl p-8 text-white relative overflow-hidden">

                <div class="relative z-10">

                    <h3 class="text-xl font-bold leading-relaxed">

                        Sampah yang Anda setorkan akan

                        <span class="text-yellow-300">
                            ditimbang
                        </span>

                        dan dikonversi menjadi

                        <span class="text-yellow-300">
                            saldo tabungan
                        </span>

                        berdasarkan harga per kilogram.

                    </h3>

                    <a href="/login"
                        class="inline-block mt-6 bg-white text-green-800 px-5 py-3 rounded-xl font-semibold hover:bg-green-100 transition">

                        Mulai Menabung

                    </a>

                </div>

                <div class="absolute -bottom-6 -right-6 text-green-400 opacity-20">

                    <i class="fas fa-leaf text-[120px]"></i>

                </div>

            </div>


        </div>


        <!-- Teks dipindah ke bawah -->
        <div class="mt-10 text-center fade-up">

            <p class="text-gray-500">

                Sampah yang Anda setorkan akan ditimbang dan dikonversi
                menjadi saldo tabungan berdasarkan harga per kilogram.

            </p>

        </div>


    </div>

</section>

<!-- Cara Menabung -->
<section class="py-20 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">


        <!-- Judul -->
        <div class="text-center mb-12 fade-up">

            <h2 class="text-4xl font-bold text-green-800 inline-flex items-center gap-3">

                <i class="fas fa-leaf text-green-600 icon-spin"></i>

                Cara Menabung & Mencairkan Dana

                <i class="fas fa-leaf text-green-600 icon-spin"></i>

            </h2>


            <p class="text-gray-500 mt-3">

                Proses sederhana untuk mengubah sampah menjadi tabungan yang bermanfaat.

            </p>

        </div>


        <div class="grid lg:grid-cols-5 gap-6">


            <!-- Langkah 1 -->
            <div class="card-hover bg-white rounded-3xl shadow-sm border p-6 text-center">


                <div class="w-12 h-12 bg-green-700 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    1

                </div>


                <i class="fas fa-trash-can text-6xl text-green-600 icon-spin mb-4"></i>


                <h3 class="font-bold text-lg mb-2">

                    Setor Sampah

                </h3>


                <p class="text-gray-600 text-sm">

                    Setorkan sampah yang telah dipilah sesuai kategori yang diterima.

                </p>


            </div>



            <!-- Langkah 2 -->
            <div class="card-hover bg-white rounded-3xl shadow-sm border p-6 text-center">


                <div class="w-12 h-12 bg-green-700 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    2

                </div>


                <i class="fas fa-scale-balanced text-6xl text-green-600 icon-spin mb-4"></i>


                <h3 class="font-bold text-lg mb-2">

                    Ditimbang

                </h3>


                <p class="text-gray-600 text-sm">

                    Petugas akan melakukan penimbangan dan menghitung nilai sampah berdasarkan harga per kilogram.

                </p>


            </div>



            <!-- Langkah 3 -->
            <div class="card-hover bg-white rounded-3xl shadow-sm border p-6 text-center">


                <div class="w-12 h-12 bg-green-700 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    3

                </div>


                <i class="fas fa-wallet text-6xl text-green-600 icon-spin mb-4"></i>


                <h3 class="font-bold text-lg mb-2">

                    Saldo Bertambah

                </h3>


                <p class="text-gray-600 text-sm">

                    Hasil penjualan sampah akan masuk ke tabungan digital nasabah secara transparan.

                </p>


            </div>



            <!-- Langkah 4 -->
            <div class="card-hover bg-white rounded-3xl shadow-sm border p-6 text-center">


                <div class="w-12 h-12 bg-green-700 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    4

                </div>


                <i class="fas fa-money-bill-wave text-6xl text-green-600 icon-spin mb-4"></i>


                <h3 class="font-bold text-lg mb-2">

                    Pencairan Dana

                </h3>


                <p class="text-gray-600 text-sm">

                    Saldo dapat dicairkan sesuai jadwal yang telah ditentukan oleh Pokmas Griya Asieg.

                </p>


            </div>



            <!-- Informasi Pencairan -->
            <div class="card-hover bg-white rounded-3xl border shadow-sm overflow-hidden">


                <div class="bg-green-800 text-white px-6 py-4">

                    <h3 class="font-bold text-xl">

                        Jadwal Pencairan Dana

                    </h3>

                </div>


                <div class="p-6">


                    <div class="space-y-4">


                        <div class="flex items-center gap-3">

                            <i class="fas fa-calendar text-red-500 text-xl icon-spin"></i>

                            <span class="font-semibold">

                                Awal Bulan

                            </span>

                        </div>


                        <div class="flex items-center gap-3">

                            <i class="fas fa-mosque text-green-700 text-xl icon-spin"></i>

                            <span class="font-semibold">

                                Bulan Ramadhan

                            </span>

                        </div>


                    </div>


                    <hr class="my-5">


                    <p class="font-semibold mb-3">

                        Pilihan pencairan:

                    </p>


                    <ul class="space-y-3 text-gray-700">


                        <li class="flex items-start gap-2">

                            <i class="fas fa-check text-green-600 mt-1"></i>

                            <span>
                                Dana dicairkan seluruhnya dalam bentuk uang tunai.
                            </span>

                        </li>


                        <li class="flex items-start gap-2">

                            <i class="fas fa-check text-green-600 mt-1"></i>

                            <span>
                                Sebagian saldo dapat disumbangkan untuk mendukung kegiatan sosial Pokmas.
                            </span>

                        </li>


                    </ul>


                    <div class="text-center mt-6">

                        <i class="fas fa-hand-holding-heart text-red-500 text-5xl icon-spin"></i>

                    </div>


                </div>


            </div>


        </div>


    </div>

</section>
<!-- Keuntungan Menabung Sampah -->
<section class="py-20 bg-gradient-to-br from-white via-green-50 to-amber-50 overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->
        <div class="text-center mb-16 animate-fade-up">

            <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full font-semibold">
                ♻️ Manfaat Menjadi Nasabah
            </span>

            <h2 class="mt-5 text-4xl lg:text-5xl font-extrabold text-gray-800">
                Keuntungan Menabung
                <span class="text-green-700">
                    Sampah
                </span>
            </h2>

            <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                Tidak hanya menjaga lingkungan tetap bersih, sampah yang Anda kumpulkan 
                memiliki nilai ekonomi yang dapat ditabung dan dimanfaatkan untuk 
                kebutuhan sehari-hari.
            </p>

        </div>


        <div class="grid lg:grid-cols-3 gap-8 items-center">

            <!-- Kiri -->
            <div class="animate-slide-left">

                <div class="bg-white rounded-3xl p-8 shadow-lg border border-green-100">

                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-5 animate-bounce">

                        <i class="fas fa-wallet text-3xl text-green-700"></i>

                    </div>


                    <h3 class="text-3xl font-bold text-gray-800 leading-snug">

                        Saldo Sampah Bisa Menjadi
                        <span class="text-green-700">
                            Uang atau Sembako
                        </span>

                    </h3>


                    <p class="text-gray-600 mt-5 leading-relaxed">

                        Setiap hasil penjualan sampah akan masuk ke dalam saldo 
                        tabungan digital. Saldo tersebut dapat dicairkan dalam bentuk 
                        uang tunai ataupun ditukarkan menjadi kebutuhan pokok.

                    </p>


                    <button 
                        class="mt-7 bg-green-700 hover:bg-green-800 hover:scale-105 
                        transition duration-300 text-white px-7 py-3 rounded-xl font-semibold shadow">

                        Mulai Menabung

                    </button>

                </div>

            </div>


            <!-- Tengah - Sembako -->
            <div class="animate-fade-up">

                <div class="grid grid-cols-3 gap-5">


                    <!-- Beras -->
                    <div 
                        class="bg-white rounded-3xl p-5 shadow-lg text-center 
                        hover:-translate-y-3 hover:shadow-2xl 
                        transition duration-500 cursor-pointer">

                        <div class="animate-float">

                            <i class="fas fa-bowl-rice text-5xl text-yellow-600"></i>

                        </div>

                        <h4 class="mt-4 font-bold text-gray-700">
                            Beras
                        </h4>

                    </div>


                    <!-- Minyak -->
                    <div 
                        class="bg-white rounded-3xl p-5 shadow-lg text-center 
                        hover:-translate-y-3 hover:shadow-2xl 
                        transition duration-500 cursor-pointer">

                        <div class="animate-float delay-200">

                            <i class="fas fa-bottle-droplet text-5xl text-amber-500"></i>

                        </div>

                        <h4 class="mt-4 font-bold text-gray-700">
                            Minyak
                        </h4>

                    </div>


                    <!-- Gula -->
                    <div 
                        class="bg-white rounded-3xl p-5 shadow-lg text-center 
                        hover:-translate-y-3 hover:shadow-2xl 
                        transition duration-500 cursor-pointer">

                        <div class="animate-float delay-500">

                            <i class="fas fa-cube text-5xl text-orange-500"></i>

                        </div>

                        <h4 class="mt-4 font-bold text-gray-700">
                            Gula
                        </h4>

                    </div>


                </div>

            </div>


            <!-- Kanan -->
            <div class="animate-slide-right">


                <div class="bg-gradient-to-br from-green-700 to-green-900 
                            text-white rounded-3xl p-8 shadow-2xl">


                    <h3 class="text-2xl font-bold mb-6">

                        Keunggulan Program

                    </h3>


                    <div class="space-y-5">


                        <div class="flex items-start gap-4 hover:translate-x-2 transition">

                            <i class="fas fa-circle-check text-yellow-300 text-xl mt-1"></i>

                            <span>
                                Saldo dapat dicairkan sesuai jadwal yang berlaku.
                            </span>

                        </div>


                        <div class="flex items-start gap-4 hover:translate-x-2 transition">

                            <i class="fas fa-circle-check text-yellow-300 text-xl mt-1"></i>

                            <span>
                                Dapat ditukar menjadi kebutuhan pokok keluarga.
                            </span>

                        </div>


                        <div class="flex items-start gap-4 hover:translate-x-2 transition">

                            <i class="fas fa-circle-check text-yellow-300 text-xl mt-1"></i>

                            <span>
                                Membantu menjaga kebersihan lingkungan sekitar.
                            </span>

                        </div>


                        <div class="flex items-start gap-4 hover:translate-x-2 transition">

                            <i class="fas fa-circle-check text-yellow-300 text-xl mt-1"></i>

                            <span>
                                Sebagian saldo juga dapat disumbangkan untuk kegiatan sosial.
                            </span>

                        </div>


                    </div>


                    <div class="mt-8 text-center">

                        <i class="fas fa-hand-holding-heart 
                                  text-6xl text-red-300 animate-pulse">
                        </i>

                    </div>


                </div>


            </div>


        </div>


    </div>

</section>
<!-- Metode Penyetoran & Barang Tidak Diterima -->
<section class="py-24 bg-gradient-to-b from-gray-50 to-white">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Judul -->
        <div 
            class="text-center mb-16 opacity-0 translate-y-10 animate-[fadeUp_1s_forwards]">

            <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full font-semibold">
                ♻️ Informasi Penyetoran
            </span>

            <h2 class="text-4xl md:text-5xl font-black text-gray-800 mt-6">
                Cara Menyetorkan Sampah &
                <span class="text-red-600">
                    Barang Yang Tidak Diterima
                </span>
            </h2>

            <p class="text-gray-500 mt-4 max-w-3xl mx-auto">
                Pastikan sampah sudah dipilah dengan baik sebelum melakukan penyetoran 
                agar proses penimbangan berjalan lebih cepat dan aman.
            </p>

        </div>


        <div class="grid lg:grid-cols-2 gap-10">

            <!-- CARD PENYETORAN -->
            <div 
                class="bg-white rounded-3xl shadow-lg overflow-hidden border 
                       hover:shadow-green-200 hover:-translate-y-3 
                       transition duration-500 opacity-0 translate-y-10 
                       animate-[fadeUp_1s_0.2s_forwards]">

                <!-- Header -->
                <div class="bg-gradient-to-r from-green-700 to-green-500 p-5">

                    <h3 class="text-center text-white text-2xl font-bold">
                        🚛 Pilihan Cara Penyetoran
                    </h3>

                </div>


                <div class="p-8">

                    <div class="grid grid-cols-3 items-center gap-5">

                        <!-- Dijemput -->
                        <div class="text-center group">

                            <div 
                                class="w-24 h-24 mx-auto bg-green-100 rounded-full 
                                       flex items-center justify-center 
                                       group-hover:rotate-12 
                                       group-hover:scale-110 transition duration-500">

                                <i class="fas fa-truck text-5xl text-green-700"></i>

                            </div>


                            <h4 class="font-bold text-lg mt-4">
                                Dijemput
                            </h4>


                            <p class="text-gray-500 text-sm mt-2">
                                Petugas akan mengambil sampah langsung ke rumah Anda.
                            </p>

                        </div>


                        <!-- ATAU -->
                        <div class="flex justify-center">

                            <div 
                                class="w-20 h-20 rounded-full bg-green-700 text-white 
                                       flex items-center justify-center font-bold 
                                       shadow-lg animate-pulse">

                                ATAU

                            </div>

                        </div>


                        <!-- Antar -->
                        <div class="text-center group">

                            <div 
                                class="w-24 h-24 mx-auto bg-green-100 rounded-full 
                                       flex items-center justify-center 
                                       group-hover:rotate-12 
                                       group-hover:scale-110 transition duration-500">

                                <i class="fas fa-building text-5xl text-green-700"></i>

                            </div>


                            <h4 class="font-bold text-lg mt-4">
                                Antar Langsung
                            </h4>


                            <p class="text-gray-500 text-sm mt-2">
                                Datang langsung ke lokasi Pokmas Griya Asieg 
                                untuk melakukan penyetoran.
                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- CARD BARANG TIDAK DITERIMA -->
            <div 
                class="bg-white rounded-3xl shadow-lg overflow-hidden border 
                       hover:shadow-red-200 hover:-translate-y-3 
                       transition duration-500 opacity-0 translate-y-10 
                       animate-[fadeUp_1s_0.4s_forwards]">


                <!-- Header -->
                <div class="bg-gradient-to-r from-red-600 to-red-500 p-5">

                    <h3 class="text-center text-white text-2xl font-bold">
                        ⚠️ Barang Yang Tidak Diterima
                    </h3>

                </div>


                <div class="p-8">


                    <p class="text-center text-gray-500 mb-8">
                        Untuk menjaga keamanan dan kesehatan bersama, 
                        jenis sampah berikut tidak dapat diterima.
                    </p>


                    <div class="grid grid-cols-2 gap-6">


                        <!-- B3 -->
                        <div 
                            class="text-center group hover:scale-105 transition">

                            <div 
                                class="w-20 h-20 mx-auto bg-red-100 rounded-full 
                                       flex items-center justify-center
                                       group-hover:bg-red-200 transition">

                                <i 
                                  class="fas fa-flask-vial text-4xl text-red-600 
                                         group-hover:animate-bounce">
                                </i>

                            </div>


                            <h4 class="font-bold mt-3">
                                Sampah B3
                            </h4>

                            <p class="text-xs text-gray-500">
                                Bahan berbahaya dan beracun.
                            </p>

                        </div>


                        <!-- Popok -->
                        <div 
                            class="text-center group hover:scale-105 transition">

                            <div 
                                class="w-20 h-20 mx-auto bg-red-100 rounded-full 
                                       flex items-center justify-center">

                                <i 
                                  class="fas fa-baby text-4xl text-red-600 
                                         group-hover:animate-bounce">
                                </i>

                            </div>


                            <h4 class="font-bold mt-3">
                                Popok Bayi
                            </h4>

                        </div>



                        <!-- Pembalut -->
                        <div 
                            class="text-center group hover:scale-105 transition">

                            <div 
                                class="w-20 h-20 mx-auto bg-red-100 rounded-full 
                                       flex items-center justify-center">

                                <i 
                                  class="fas fa-ban text-4xl text-red-600 
                                         group-hover:animate-spin">
                                </i>

                            </div>


                            <h4 class="font-bold mt-3">
                                Pembalut
                            </h4>

                        </div>


                        <!-- Kaca -->
                        <div 
                            class="text-center group hover:scale-105 transition">

                            <div 
                                class="w-20 h-20 mx-auto bg-red-100 rounded-full 
                                       flex items-center justify-center">

                                <i 
                                  class="fas fa-triangle-exclamation 
                                         text-4xl text-red-600 
                                         group-hover:animate-pulse">
                                </i>

                            </div>


                            <h4 class="font-bold mt-3">
                                Kaca Pecah
                            </h4>


                            <p class="text-xs text-gray-500">
                                Dan barang pecah belah lainnya.
                            </p>

                        </div>


                    </div>


                </div>

            </div>


        </div>

    </div>

</section>


<!-- Custom Animation -->
<style>

@keyframes fadeUp {

    from {
        opacity: 0;
        transform: translateY(40px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}

</style>
@endsection