@extends('navbar')

@section('konten')

<!-- Hero -->
<section class="bg-gradient-to-b from-green-50 to-white">

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <!-- Konten -->
            <div>

                <span 
                    class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-5 py-2 rounded-full font-medium">

                    ♻️ Layanan Bank Sampah Digital

                </span>

                <h1 class="mt-6 text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">

                    Ubah Sampah Menjadi
                    <span class="text-green-700">
                        Tabungan Bernilai
                    </span>

                </h1>

                <p class="mt-6 text-lg text-gray-600 leading-relaxed">

                    E-Trash Pokmas Griya Asieg membantu masyarakat mengelola sampah dengan cara yang lebih mudah, modern, dan transparan. 
                    Sampah yang memiliki nilai ekonomi dapat disetorkan dan dikonversi menjadi saldo tabungan digital.

                </p>

                <p class="mt-4 text-lg text-gray-600 leading-relaxed">

                    Saldo tabungan dapat dipantau melalui sistem dan digunakan untuk pencairan dana sesuai dengan ketentuan yang berlaku.

                </p>

                <div class="mt-10 flex flex-wrap gap-4">

                    <a href="/login"
                        class="bg-green-700 hover:bg-green-800 text-white px-8 py-4 rounded-xl font-semibold shadow-lg transition">

                        Mulai Menabung

                    </a>


                    <a href="/portal_kegiatan"
                        class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 px-8 py-4 rounded-xl font-semibold transition">

                        Lihat Kegiatan

                    </a>

                </div>


                <!-- Statistik -->
                <div class="mt-12 flex flex-wrap gap-8">

                    <div>

                        <h3 class="text-3xl font-bold text-green-700">
                            Digital
                        </h3>

                        <p class="text-gray-600">
                            Sistem Transparan
                        </p>

                    </div>


                    <div>

                        <h3 class="text-3xl font-bold text-green-700">
                            Mudah
                        </h3>

                        <p class="text-gray-600">
                            Proses Penyetoran
                        </p>

                    </div>


                    <div>

                        <h3 class="text-3xl font-bold text-green-700">
                            Aman
                        </h3>

                        <p class="text-gray-600">
                            Saldo Tersimpan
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
                    alt="E-Trash Dashboard"
                    class="relative w-full rounded-3xl shadow-2xl">

            </div>


        </div>

    </div>

</section>
<!-- Jenis Sampah -->
<section class="py-20 bg-green-50">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Judul -->
        <div class="text-center mb-12">

            <h2 class="text-4xl font-bold text-green-800">
                ♻️ Jenis Sampah Yang Diterima
            </h2>

            <p class="text-gray-500 mt-3">
                Setiap sampah yang disetorkan akan ditimbang dan dikonversi menjadi saldo tabungan berdasarkan harga per kilogram.
            </p>

        </div>


        <!-- Card Sampah -->
        <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-6">

            @forelse($sampah as $item)

                <div class="bg-white border rounded-3xl overflow-hidden shadow-sm hover:shadow-lg transition duration-300">

                    <!-- Gambar Sampah -->
                    <div class="h-52 bg-gray-100">

                        <img 
                            src="{{ asset('storage/sampah/' . $item->gambar) }}"
                            alt="{{ $item->nama_sampah }}"
                            class="w-full h-full object-cover">

                    </div>


                    <!-- Isi Card -->
                    <div class="p-5 text-center">

                        <h3 class="font-bold text-xl text-gray-800">
                            {{ $item->nama_sampah }}
                        </h3>

                        <p class="text-green-700 font-semibold mt-3">
                            Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                            / Kg
                        </p>

                        <div class="mt-4">

                            <span class="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                                Diterima
                            </span>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center text-gray-500">

                    Data jenis sampah belum tersedia.

                </div>

            @endforelse

        </div>

    </div>

</section>
<!-- Cara Menabung -->
<section class="py-20 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Judul -->
        <div class="text-center mb-12">

            <h2 class="text-4xl font-bold text-green-800 inline-flex items-center gap-3">

                <i class="fas fa-leaf text-green-600"></i>

                Cara Menabung & Mencairkan Dana

                <i class="fas fa-leaf text-green-600"></i>

            </h2>

            <p class="text-gray-500 mt-3">

                Proses sederhana untuk mengubah sampah menjadi tabungan yang bermanfaat.

            </p>

        </div>


        <div class="grid lg:grid-cols-5 gap-6">


            <!-- Langkah 1 -->
            <div class="bg-white rounded-3xl shadow-sm border p-6 text-center">

                <div class="w-12 h-12 bg-green-700 text-white rounded-full 
                            flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    1

                </div>

                <i class="fas fa-trash-can text-6xl text-green-600 mb-4"></i>

                <h3 class="font-bold text-lg mb-2">

                    Setor Sampah

                </h3>

                <p class="text-gray-600 text-sm">

                    Setorkan sampah yang sudah dipilah sesuai kategori yang diterima.

                </p>

            </div>


            <!-- Langkah 2 -->
            <div class="bg-white rounded-3xl shadow-sm border p-6 text-center">

                <div class="w-12 h-12 bg-green-700 text-white rounded-full 
                            flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    2

                </div>

                <i class="fas fa-scale-balanced text-6xl text-green-600 mb-4"></i>

                <h3 class="font-bold text-lg mb-2">

                    Ditimbang

                </h3>

                <p class="text-gray-600 text-sm">

                    Sampah ditimbang dan dikonversi menjadi nilai rupiah berdasarkan beratnya.

                </p>

            </div>


            <!-- Langkah 3 -->
            <div class="bg-white rounded-3xl shadow-sm border p-6 text-center">

                <div class="w-12 h-12 bg-green-700 text-white rounded-full 
                            flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    3

                </div>

                <i class="fas fa-wallet text-6xl text-green-600 mb-4"></i>

                <h3 class="font-bold text-lg mb-2">

                    Saldo Bertambah

                </h3>

                <p class="text-gray-600 text-sm">

                    Hasil penjualan sampah akan masuk ke saldo tabungan digital Anda.

                </p>

            </div>


            <!-- Langkah 4 -->
            <div class="bg-white rounded-3xl shadow-sm border p-6 text-center">

                <div class="w-12 h-12 bg-green-700 text-white rounded-full 
                            flex items-center justify-center font-bold text-xl mx-auto mb-4">

                    4

                </div>

                <i class="fas fa-money-bill-wave text-6xl text-green-600 mb-4"></i>

                <h3 class="font-bold text-lg mb-2">

                    Pencairan Dana

                </h3>

                <p class="text-gray-600 text-sm">

                    Saldo dapat dicairkan sesuai jadwal dan ketentuan Pokmas Griya Asieg.

                </p>

            </div>


            <!-- Informasi -->
            <div class="bg-white rounded-3xl border shadow-sm overflow-hidden">

                <div class="bg-green-800 text-white px-6 py-4">

                    <h3 class="font-bold text-xl">

                        Jadwal Pencairan

                    </h3>

                </div>


                <div class="p-6">

                    <div class="space-y-4">

                        <div class="flex items-center gap-3">

                            <i class="fas fa-calendar text-red-500 text-xl"></i>

                            <span class="font-semibold">
                                Awal Bulan
                            </span>

                        </div>


                        <div class="flex items-center gap-3">

                            <i class="fas fa-mosque text-green-700 text-xl"></i>

                            <span class="font-semibold">
                                Bulan Ramadhan
                            </span>

                        </div>

                    </div>


                    <hr class="my-5">


                    <p class="font-semibold mb-3">
                        Pilihan pencairan:
                    </p>


                    <ul class="space-y-2 text-gray-700">

                        <li>
                            ✔️ Mengambil seluruh saldo tabungan.
                        </li>

                        <li>
                            ✔️ Mengambil sebagian saldo dan menyumbangkan sisanya untuk kegiatan sosial.
                        </li>

                    </ul>


                </div>

            </div>


        </div>

    </div>

</section>
<!-- Keuntungan Menabung Sampah -->
<section class="py-16 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="bg-gradient-to-r from-green-50 to-amber-50 border border-green-100 rounded-3xl overflow-hidden shadow-sm">

            <div class="grid lg:grid-cols-3 gap-8 items-center p-8">

                <!-- Kiri -->
                <div>

                    <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold mb-4">

                        Keuntungan Menabung Sampah

                    </span>


                    <h2 class="text-4xl font-extrabold leading-tight">

                        Saldo Tabungan Anda
                        <span class="text-green-700">

                            Bisa Dicairkan

                        </span>

                        <br>

                        Atau Ditukar Menjadi
                        <span class="text-amber-500">

                            Kebutuhan Pokok

                        </span>

                    </h2>


                    <p class="text-gray-500 mt-4">

                        Saldo hasil tabungan sampah dapat digunakan untuk pencairan uang tunai 
                        ataupun ditukarkan menjadi kebutuhan sehari-hari seperti sembako sesuai 
                        kebijakan dan ketersediaan program Pokmas Griya Asieg.

                    </p>


                    <a href="/login"
                       class="inline-flex items-center gap-2 mt-6 bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-xl font-semibold transition">

                        <i class="fas fa-arrow-right"></i>

                        Mulai Menabung

                    </a>

                </div>



                <!-- Tengah -->
                <div>

                    <div class="grid grid-cols-3 gap-4">


                        <div class="bg-white rounded-2xl p-5 shadow-sm text-center">

                            <i class="fas fa-bowl-rice text-5xl text-amber-500"></i>

                            <p class="mt-3 font-semibold">

                                Beras

                            </p>

                        </div>



                        <div class="bg-white rounded-2xl p-5 shadow-sm text-center">

                            <i class="fas fa-bottle-droplet text-5xl text-yellow-500"></i>

                            <p class="mt-3 font-semibold">

                                Minyak

                            </p>

                        </div>



                        <div class="bg-white rounded-2xl p-5 shadow-sm text-center">

                            <i class="fas fa-cube text-5xl text-orange-500"></i>

                            <p class="mt-3 font-semibold">

                                Gula

                            </p>

                        </div>


                    </div>

                </div>



                <!-- Kanan -->
                <div>


                    <div class="bg-white rounded-2xl p-6 shadow-sm">


                        <h3 class="text-xl font-bold text-green-800 mb-5">

                            Keunggulan Program

                        </h3>


                        <div class="space-y-4">


                            <div class="flex items-center gap-3">

                                <i class="fas fa-circle-check text-green-600 text-xl"></i>

                                <span>
                                    Saldo tersimpan secara digital dan aman.
                                </span>

                            </div>


                            <div class="flex items-center gap-3">

                                <i class="fas fa-circle-check text-green-600 text-xl"></i>

                                <span>
                                    Proses penyetoran mudah dan transparan.
                                </span>

                            </div>


                            <div class="flex items-center gap-3">

                                <i class="fas fa-circle-check text-green-600 text-xl"></i>

                                <span>
                                    Membantu menjaga kebersihan lingkungan.
                                </span>

                            </div>


                            <div class="flex items-center gap-3">

                                <i class="fas fa-circle-check text-green-600 text-xl"></i>

                                <span>
                                    Dapat membantu kebutuhan keluarga melalui tabungan sampah.
                                </span>

                            </div>


                        </div>


                    </div>


                </div>


            </div>

        </div>

    </div>

</section>



<!-- Metode Penyetoran & Barang Tidak Diterima -->
<section class="py-20 bg-gray-50">


    <div class="max-w-7xl mx-auto px-6">


        <div class="grid lg:grid-cols-2 gap-8">


            <!-- Cara Penyetoran -->
            <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">


                <div class="bg-green-700 text-white py-4 text-center">

                    <h2 class="text-2xl font-bold">

                        Pilih Cara Penyetoran

                    </h2>

                </div>


                <div class="p-8">


                    <div class="grid grid-cols-3 items-center gap-6">


                        <!-- Dijemput -->
                        <div class="text-center">


                            <div class="w-24 h-24 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">

                                <i class="fas fa-truck text-5xl text-green-700"></i>

                            </div>


                            <h3 class="font-bold text-lg mb-2">

                                Dijemput

                            </h3>


                            <p class="text-gray-600 text-sm">

                                Petugas akan datang ke rumah untuk mengambil sampah yang telah disiapkan.

                            </p>


                        </div>


                        <!-- Atau -->
                        <div class="flex justify-center">


                            <div class="w-20 h-20 bg-green-700 rounded-full flex items-center justify-center text-white font-bold text-xl">

                                ATAU

                            </div>


                        </div>


                        <!-- Antar -->
                        <div class="text-center">


                            <div class="w-24 h-24 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">

                                <i class="fas fa-building text-5xl text-green-700"></i>

                            </div>


                            <h3 class="font-bold text-lg mb-2">

                                Antar Langsung

                            </h3>


                            <p class="text-gray-600 text-sm">

                                Warga dapat membawa sampah langsung ke lokasi Pokmas Griya Asieg.

                            </p>


                        </div>


                    </div>


                </div>


            </div>
                        <!-- Barang Yang Tidak Diterima -->
            <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">


                <div class="bg-red-600 text-white py-4 text-center">

                    <h2 class="text-2xl font-bold">

                        Barang Yang Tidak Diterima

                    </h2>

                </div>


                <div class="p-8">


                    <p class="text-center text-gray-600 mb-8">

                        Demi menjaga kebersihan, keamanan, dan kesehatan bersama,
                        beberapa jenis sampah berikut tidak dapat diterima oleh
                        Pokmas Griya Asieg.

                    </p>


                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">


                        <!-- Sampah B3 -->
                        <div class="text-center">


                            <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-3">

                                <i class="fas fa-flask-vial text-4xl text-red-600"></i>

                            </div>


                            <h4 class="font-bold text-sm">

                                Sampah B3

                            </h4>


                            <p class="text-xs text-gray-500 mt-1">

                                Bahan berbahaya dan beracun.

                            </p>


                        </div>



                        <!-- Popok -->
                        <div class="text-center">


                            <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-3">

                                <i class="fas fa-baby text-4xl text-red-600"></i>

                            </div>


                            <h4 class="font-bold text-sm">

                                Popok Bayi

                            </h4>


                            <p class="text-xs text-gray-500 mt-1">

                                Tidak dapat didaur ulang dan berpotensi membawa bakteri.

                            </p>


                        </div>



                        <!-- Pembalut -->
                        <div class="text-center">


                            <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-3">

                                <i class="fas fa-ban text-4xl text-red-600"></i>

                            </div>


                            <h4 class="font-bold text-sm">

                                Pembalut Bekas

                            </h4>


                            <p class="text-xs text-gray-500 mt-1">

                                Termasuk limbah rumah tangga yang tidak diterima.

                            </p>


                        </div>



                        <!-- Kaca Pecah -->
                        <div class="text-center">


                            <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-3">

                                <i class="fas fa-triangle-exclamation text-4xl text-red-600"></i>

                            </div>


                            <h4 class="font-bold text-sm">

                                Kaca Pecah

                            </h4>


                            <p class="text-xs text-gray-500 mt-1">

                                Berisiko melukai petugas saat proses pengelolaan.

                            </p>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>


@endsection