@extends('navbar')

@section('konten')

<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<!-- Hero -->
<section class="bg-gradient-to-r from-green-700 to-green-500 text-white">

    <div class="max-w-7xl mx-auto px-6 py-20 text-center">

        <h1
            data-aos="fade-up"
            class="text-5xl font-extrabold mb-4">

            Kegiatan Pokmas Griya Asieg

        </h1>

        <p
            data-aos="fade-up"
            data-aos-delay="150"
            class="text-lg text-green-100 max-w-3xl mx-auto">

            Dokumentasi kegiatan sosial, lingkungan, edukasi,
            dan berbagai aktivitas yang telah dilaksanakan
            oleh Pokmas Griya Asieg.

        </p>

    </div>

</section>

<!-- Statistik -->
<section class="max-w-7xl mx-auto px-6 -mt-10 relative z-10">

    <div class="bg-white rounded-3xl shadow-xl p-8">

        <div class="grid md:grid-cols-3 gap-6 text-center">

            <div>
                <h2 class="text-4xl font-bold text-green-700">
                    {{ $kegiatan->count() }}
                </h2>

                <p class="text-gray-600 mt-2">
                    Total Kegiatan
                </p>
            </div>

            <div>
                <h2 class="text-4xl font-bold text-blue-600">
                    {{ $kegiatan->where('platform','Instagram')->count() }}
                </h2>

                <p class="text-gray-600 mt-2">
                    Instagram
                </p>
            </div>

            <div>
                <h2 class="text-4xl font-bold text-red-600">
                    {{ $kegiatan->where('platform','YouTube')->count() }}
                </h2>

                <p class="text-gray-600 mt-2">
                    YouTube
                </p>
            </div>

        </div>

    </div>

</section>

<!-- Daftar Kegiatan -->
<section class="max-w-7xl mx-auto px-6 py-16">

    <div class="text-center mb-12">

        <h2
            data-aos="fade-up"
            class="text-4xl font-bold text-gray-800">

            Dokumentasi Kegiatan

        </h2>

        <p
            data-aos="fade-up"
            data-aos-delay="100"
            class="text-gray-500 mt-3">

            Aktivitas dan kontribusi nyata untuk lingkungan serta masyarakat.

        </p>

    </div>

    @if($kegiatan->count())

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach($kegiatan as $item)

        <div
            data-aos="zoom-in"
            data-aos-duration="800"
            class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-500 hover:-translate-y-2">

            <!-- Gambar -->
            <div class="overflow-hidden">

                <img
                    src="{{ asset('storage/'.$item->gambar) }}"
                    alt="{{ $item->nama_kegiatan }}"
                    class="w-full h-64 object-cover hover:scale-110 transition duration-700">

            </div>

            <!-- Konten -->
            <div class="p-6">

                <!-- Badge Platform -->
                @php

                $badge = match($item->platform){
                'Instagram' => 'bg-pink-100 text-pink-700',
                'TikTok' => 'bg-slate-100 text-slate-700',
                'YouTube' => 'bg-red-100 text-red-700',
                'Facebook' => 'bg-blue-100 text-blue-700',
                'Website' => 'bg-green-100 text-green-700',
                default => 'bg-gray-100 text-gray-700'
                };

                @endphp

                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $badge }}">

                    {{ $item->platform }}

                </span>

                <h3 class="text-xl font-bold text-gray-800 mt-4">

                    {{ $item->nama_kegiatan }}

                </h3>

                <div class="flex items-center gap-2 mt-4 text-sm text-gray-500">

                    <i class="fas fa-calendar-alt text-green-600"></i>

                    <span>
                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                    </span>

                </div>

                <a
                    href="{{ $item->link }}"
                    target="_blank"
                    class="mt-5 inline-flex items-center gap-2 bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl transition">

                    <i class="fas fa-arrow-up-right-from-square"></i>

                    Lihat Kegiatan

                </a>

            </div>

        </div>

        @endforeach

    </div>

    @else

    <div
        data-aos="fade-up"
        class="bg-white rounded-3xl shadow-lg p-16 text-center">

        <i class="fas fa-folder-open text-6xl text-gray-300 mb-5"></i>

        <h3 class="text-2xl font-bold text-gray-700">
            Belum Ada Kegiatan
        </h3>

        <p class="text-gray-500 mt-3">
            Data kegiatan akan muncul di halaman ini setelah ditambahkan oleh admin.
        </p>

    </div>

    @endif

</section>

<!-- CTA -->
<section class="bg-green-700 text-white">

    <div class="max-w-7xl mx-auto px-6 py-16 text-center">

        <h2 class="text-4xl font-bold mb-4">

            Mari Bersama Menjaga Lingkungan

        </h2>

        <p class="text-green-100 max-w-2xl mx-auto">

            Setiap kegiatan kecil yang dilakukan bersama akan memberikan dampak besar
            bagi lingkungan dan masyarakat sekitar.

        </p>

    </div>

</section>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    AOS.init({
        once: true,
        duration: 800
    });
</script>

@endsection