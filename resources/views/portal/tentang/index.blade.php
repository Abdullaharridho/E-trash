@extends('navbar')

@section('konten')

<!-- HERO -->
<section class="bg-gradient-to-r from-green-700 to-green-900 text-white">

    <div class="max-w-7xl mx-auto px-6 py-20">

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <div>

                <span class="inline-flex items-center gap-2 
                             bg-green-500 px-5 py-2 rounded-full font-semibold">

                    🌿 Tentang Pokmas Griya Asieg

                </span>


                <h1 class="mt-6 text-5xl lg:text-6xl font-extrabold leading-tight">

                    Peduli Lingkungan,
                    <br>
                    Berbagi Untuk Sesama

                </h1>


                <p class="mt-6 text-lg text-green-100 leading-relaxed">

                    Pokmas Griya Asieg merupakan kelompok masyarakat yang bergerak
                    dalam bidang pengelolaan lingkungan melalui program bank sampah,
                    kegiatan sosial, serta pemberdayaan masyarakat.

                </p>


                <p class="mt-4 text-lg text-green-100 leading-relaxed">

                    Dengan hadirnya sistem E-Trash, kami berupaya menghadirkan
                    pengelolaan sampah berbasis digital agar proses pencatatan,
                    tabungan, dan kegiatan lingkungan menjadi lebih mudah,
                    transparan, dan bermanfaat.

                </p>

            </div>


            <!-- Logo -->
            <div class="relative">

                <div class="absolute -inset-5 
                            bg-green-300 rounded-full 
                            blur-3xl opacity-30">
                </div>


                <img
                    src="{{ asset('storage/logo.png') }}"
                    alt="Logo Pokmas"
                    class="relative w-80 mx-auto 
                           hover:scale-110 
                           transition duration-500">

            </div>


        </div>

    </div>

</section>
<!-- VISI & MISI -->

<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Judul -->
        <div class="text-center mb-12">

            <span
                class="
                bg-green-100
                text-green-700
                px-5
                py-2
                rounded-full
                font-semibold">

                🎯 Arah Perjuangan Kami

            </span>

            <h2
                class="
                mt-5
                text-4xl
                font-extrabold
                text-green-800">

                Visi & Misi Pokmas Griya Asieg

            </h2>

            <p class="mt-3 text-gray-500">

                Komitmen kami dalam membangun lingkungan
                yang bersih, sehat, dan memiliki nilai ekonomi.

            </p>

        </div>


        <!-- CARD -->
        <div class="grid lg:grid-cols-2 gap-8">

            <!-- VISI -->
            <div
                class="
                bg-gradient-to-br
                from-green-600
                to-green-800
                text-white
                rounded-3xl
                p-8
                shadow-lg
                hover:-translate-y-3
                hover:shadow-2xl
                transition
                duration-500">

                <div
                    class="
                    w-20
                    h-20
                    rounded-full
                    bg-white/20
                    flex
                    items-center
                    justify-center
                    mb-6">

                    <i class="fas fa-eye text-4xl"></i>

                </div>


                <h3 class="text-3xl font-bold mb-4">

                    Visi

                </h3>


                <p
                    class="
                    text-lg
                    leading-relaxed
                    text-green-100">

                    Menjadi komunitas pengelola lingkungan
                    yang mandiri, inovatif, dan berkelanjutan
                    dalam menciptakan lingkungan bersih
                    serta meningkatkan kesejahteraan masyarakat
                    melalui pengelolaan sampah yang bernilai ekonomi.

                </p>

            </div>



            <!-- MISI -->
            <div
                class="
                bg-white
                border-2
                border-green-200
                rounded-3xl
                p-8
                shadow-sm
                hover:-translate-y-3
                hover:shadow-2xl
                transition
                duration-500">

                <div
                    class="
                    w-20
                    h-20
                    rounded-full
                    bg-green-100
                    flex
                    items-center
                    justify-center
                    mb-6">

                    <i
                        class="
                        fas
                        fa-bullseye
                        text-4xl
                        text-green-700">
                    </i>

                </div>


                <h3
                    class="
                    text-3xl
                    font-bold
                    text-green-800
                    mb-5">

                    Misi

                </h3>


                <div
                    class="
                    space-y-5
                    text-gray-700">

                    <div class="flex gap-3">

                        <i class="fas fa-check-circle text-green-600 mt-1"></i>

                        <p>
                            Meningkatkan kesadaran masyarakat terhadap pentingnya pengelolaan sampah.
                        </p>

                    </div>


                    <div class="flex gap-3">

                        <i class="fas fa-check-circle text-green-600 mt-1"></i>

                        <p>
                            Mengembangkan sistem pengelolaan sampah yang efektif dan berkelanjutan.
                        </p>

                    </div>


                    <div class="flex gap-3">

                        <i class="fas fa-check-circle text-green-600 mt-1"></i>

                        <p>
                            Mendorong kegiatan daur ulang yang memberikan manfaat ekonomi bagi warga.
                        </p>

                    </div>


                    <div class="flex gap-3">

                        <i class="fas fa-check-circle text-green-600 mt-1"></i>

                        <p>
                            Menjalin kolaborasi dengan masyarakat dan berbagai pihak untuk menjaga lingkungan.
                        </p>

                    </div>


                    <div class="flex gap-3">

                        <i class="fas fa-check-circle text-green-600 mt-1"></i>

                        <p>
                            Mewujudkan lingkungan yang bersih, sehat, dan nyaman untuk generasi mendatang.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- PROGRAM POKMAS -->
<section class="py-20 bg-gray-50">


    <div class="max-w-7xl mx-auto px-6">


        <!-- Judul -->
        <div class="text-center mb-14">


            <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full font-semibold">

                ♻️ Program Kami

            </span>


            <h2 class="mt-5 text-4xl font-bold text-green-800">

                Kegiatan Utama Pokmas Griya Asieg

            </h2>


            <p class="mt-3 text-gray-500">

                Berbagai kegiatan yang dilakukan untuk meningkatkan kepedulian masyarakat terhadap lingkungan.

            </p>


        </div>



        <!-- Card Program -->
        <div class="grid lg:grid-cols-3 gap-8">


            <!-- Bank Sampah -->
            <div class="bg-white rounded-3xl p-8 text-center shadow-sm
                        hover:shadow-2xl hover:-translate-y-3 
                        transition duration-500">


                <div class="w-24 h-24 mx-auto bg-green-100 
                            rounded-full flex items-center justify-center">

                    <i class="fas fa-recycle text-5xl text-green-700"></i>

                </div>


                <h3 class="mt-6 text-2xl font-bold text-gray-800">

                    Bank Sampah Digital

                </h3>


                <p class="mt-3 text-gray-500">

                    Mengelola sampah masyarakat dengan sistem digital melalui E-Trash sehingga proses pencatatan, penjualan, dan tabungan menjadi lebih mudah.

                </p>


            </div>



            <!-- Lingkungan -->
            <div class="bg-white rounded-3xl p-8 text-center shadow-sm
                        hover:shadow-2xl hover:-translate-y-3 
                        transition duration-500">


                <div class="w-24 h-24 mx-auto bg-blue-100 
                            rounded-full flex items-center justify-center">

                    <i class="fas fa-seedling text-5xl text-green-700"></i>

                </div>


                <h3 class="mt-6 text-2xl font-bold text-gray-800">

                    Pelestarian Lingkungan

                </h3>


                <p class="mt-3 text-gray-500">

                    Mengadakan kegiatan yang bertujuan menjaga kebersihan lingkungan serta membangun kebiasaan hidup yang lebih peduli terhadap alam.

                </p>


            </div>



            <!-- Sosial -->
            <div class="bg-white rounded-3xl p-8 text-center shadow-sm
                        hover:shadow-2xl hover:-translate-y-3 
                        transition duration-500">


                <div class="w-24 h-24 mx-auto bg-red-100 
                            rounded-full flex items-center justify-center">

                    <i class="fas fa-hand-holding-heart text-5xl text-red-500"></i>

                </div>


                <h3 class="mt-6 text-2xl font-bold text-gray-800">

                    Kegiatan Sosial

                </h3>


                <p class="mt-3 text-gray-500">

                    Sebagian manfaat dari pengelolaan sampah dapat dimanfaatkan untuk mendukung kegiatan sosial dan membantu masyarakat sekitar.

                </p>


            </div>


        </div>


    </div>


</section>
<!-- KEUNGGULAN -->
<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-6">


        <!-- Judul -->
        <div class="text-center mb-14">

            <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full font-semibold">
                ⭐ Keunggulan Kami
            </span>


            <h2 class="mt-5 text-4xl font-bold text-green-800">
                Mengapa Memilih Pokmas Griya Asieg?
            </h2>


            <p class="mt-3 text-gray-500">
                Komitmen kami dalam menghadirkan pengelolaan sampah yang modern,
                transparan, dan memberikan manfaat nyata untuk masyarakat.
            </p>

        </div>


        <!-- Card Keunggulan -->
        <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-6">


            <!-- Card 1 -->
            <div class="bg-green-50 rounded-3xl p-6 text-center 
                        hover:-translate-y-3 hover:shadow-xl 
                        transition duration-500">

                <i class="fas fa-mobile-screen text-5xl text-green-700"></i>

                <h3 class="mt-5 font-bold text-xl">
                    Sistem Digital
                </h3>

                <p class="mt-3 text-gray-600">
                    Pencatatan tabungan sampah dilakukan secara digital
                    menggunakan sistem E-Trash.
                </p>

            </div>


            <!-- Card 2 -->
            <div class="bg-green-50 rounded-3xl p-6 text-center 
                        hover:-translate-y-3 hover:shadow-xl 
                        transition duration-500">

                <i class="fas fa-scale-balanced text-5xl text-green-700"></i>

                <h3 class="mt-5 font-bold text-xl">
                    Transparan
                </h3>

                <p class="mt-3 text-gray-600">
                    Setiap transaksi penjualan sampah dan saldo dapat
                    dipantau dengan jelas oleh masyarakat.
                </p>

            </div>


            <!-- Card 3 -->
            <div class="bg-green-50 rounded-3xl p-6 text-center 
                        hover:-translate-y-3 hover:shadow-xl 
                        transition duration-500">

                <i class="fas fa-leaf text-5xl text-green-700"></i>

                <h3 class="mt-5 font-bold text-xl">
                    Peduli Lingkungan
                </h3>

                <p class="mt-3 text-gray-600">
                    Membantu mengurangi jumlah sampah dan menciptakan
                    lingkungan yang lebih bersih dan sehat.
                </p>

            </div>


            <!-- Card 4 -->
            <div class="bg-green-50 rounded-3xl p-6 text-center 
                        hover:-translate-y-3 hover:shadow-xl 
                        transition duration-500">

                <i class="fas fa-hand-holding-heart text-5xl text-red-500"></i>

                <h3 class="mt-5 font-bold text-xl">
                    Bernilai Sosial
                </h3>

                <p class="mt-3 text-gray-600">
                    Pengelolaan sampah tidak hanya memberikan nilai ekonomi,
                    tetapi juga mendukung kegiatan sosial masyarakat.
                </p>

            </div>


        </div>

    </div>

</section>



<!-- KONTAK & FORM PESAN -->
<section class="py-20 bg-gradient-to-r from-green-700 to-green-900 text-white">

    <div class="max-w-7xl mx-auto px-6">


        <div class="text-center mb-12">

            <span class="bg-white text-green-800 px-5 py-2 rounded-full font-semibold">
                📩 Hubungi Kami
            </span>


            <h2 class="mt-5 text-4xl font-bold">
                Sampaikan Pertanyaan atau Saran Anda
            </h2>


            <p class="mt-4 text-green-100">
                Kami terbuka terhadap kritik, saran, maupun pertanyaan
                untuk perkembangan Pokmas Griya Asieg yang lebih baik.
            </p>

        </div>


        <div class="grid lg:grid-cols-2 gap-10">


            <!-- Informasi Kontak -->
            <div class="bg-white/10 backdrop-blur-md 
                        rounded-3xl p-8 shadow-lg">


                <h3 class="text-3xl font-bold mb-6">
                    Informasi Kontak
                </h3>


                <div class="space-y-5">


                    <div class="flex items-center gap-4">

                        <i class="fas fa-envelope text-2xl"></i>

                        <div>

                            <p class="text-green-200 text-sm">
                                Email
                            </p>

                            <p class="font-semibold">
                                griyapokmas@gmail.com
                            </p>

                        </div>

                    </div>


                    <div class="flex items-center gap-4">

                        <i class="fas fa-leaf text-2xl"></i>

                        <div>

                            <p class="text-green-200 text-sm">
                                Program
                            </p>

                            <p class="font-semibold">
                                Bank Sampah Digital E-Trash
                            </p>

                        </div>

                    </div>


                    <div class="flex items-center gap-4">

                        <i class="fas fa-users text-2xl"></i>

                        <div>

                            <p class="text-green-200 text-sm">
                                Organisasi
                            </p>

                            <p class="font-semibold">
                                Pokmas Griya Asieg
                            </p>

                        </div>

                    </div>


                </div>


            </div>



            <!-- Form Pesan -->
            <div class="bg-white rounded-3xl p-8 shadow-xl">


                <h3 class="text-3xl font-bold text-green-800 mb-6">

                    Kirim Pesan

                </h3>


                


                    <div class="mb-5">

                        <label class="text-gray-700 font-semibold">
                            Nama
                        </label>

                        <input
                            type="text"
                            name="nama"
                            required
                            class="mt-2 w-full border rounded-xl p-3 
                                   focus:ring-2 focus:ring-green-500">

                    </div>



                    <div class="mb-5">

                        <label class="text-gray-700 font-semibold">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            required
                            class="mt-2 w-full border rounded-xl p-3 
                                   focus:ring-2 focus:ring-green-500">

                    </div>



                    <div class="mb-6">

                        <label class="text-gray-700 font-semibold">
                            Pesan
                        </label>

                        <textarea
                            name="pesan"
                            rows="5"
                            required
                            class="mt-2 w-full border rounded-xl p-3 
                                   focus:ring-2 focus:ring-green-500"></textarea>

                    </div>



                   <a 
    href="mailto:griyapokmas@gmail.com?subject=Pesan Dari Website E-Trash"
    class="w-full block text-center bg-green-700 text-white py-4 rounded-xl font-bold hover:bg-green-800 transition duration-300">

    <i class="fas fa-paper-plane mr-2"></i>
    Kirim Pesan

</a>


                


            </div>


        </div>


    </div>

</section>


@endsection