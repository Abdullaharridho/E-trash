<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Trash | Pokmas Griya Asieg</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="flex items-center justify-between py-4">

                <!-- Logo dan Nama -->
                <div class="flex items-center gap-4">

                    <!-- Logo -->
                    <img src="{{ asset('storage/logo.png') }}"
                         alt="Logo Pokmas"
                         class="w-14 h-14 object-contain">

                    <!-- Nama -->
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 uppercase leading-tight">
                            E-TRASH MANAGEMENT
                        </h1>

                        <p class="text-sm text-gray-600">
                            Peduli Lingkungan, Berbagi Untuk Sesama
                        </p>
                    </div>

                </div>

                <!-- Menu Desktop -->
                <nav class="hidden md:flex items-center gap-10">

                    <a href="/"
                       class="font-semibold text-gray-700 hover:text-green-700 transition duration-200">
                        Beranda
                    </a>

                    <a href="/portal_kegiatan"
                       class="font-semibold text-gray-700 hover:text-green-700 transition duration-200">
                        Kegiatan
                    </a>

                    <a href="/layanan"
                       class="font-semibold text-gray-700 hover:text-green-700 transition duration-200">
                        Layanan
                    </a>

                    <a href="/tentang"
                       class="font-semibold text-gray-700 hover:text-green-700 transition duration-200">
                        Tentang
                    </a>

                    <a href="/login"
                       class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-xl font-semibold transition duration-200">
                        Login / Daftar
                    </a>

                </nav>

                <!-- Tombol Mobile -->
                <div x-data="{ open: false }" class="md:hidden">

                    <button
                        @click="open = !open"
                        class="text-gray-700">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-8 w-8"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path x-show="!open"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>

                            <path x-show="open"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>

                    </button>

                    <!-- Menu Mobile -->
                    <div x-show="open"
                         x-transition
                         class="absolute top-20 right-6 bg-white shadow-lg rounded-xl w-56 p-4">

                        <div class="flex flex-col gap-4">

                            <a href="/" class="font-medium text-gray-700">
                                Beranda
                            </a>

                            <a href="/kegiatan" class="font-medium text-gray-700">
                                Kegiatan
                            </a>

                            <a href="/layanan" class="font-medium text-gray-700">
                                Layanan
                            </a>

                            <a href="/tentang" class="font-medium text-gray-700">
                                Tentang
                            </a>

                            <a href="/login"
                               class="bg-green-700 text-center text-white py-2 rounded-lg">
                                Login / Daftar
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </header>

    <!-- Konten Halaman -->
    <main>
        @yield('konten')
    </main>

    <!-- Footer -->
    <footer class="bg-green-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4">

                <!-- Informasi Website -->
                <div>
                    <h3 class="text-lg font-bold">
                        E-Trash | Pokmas Griya Asieg
                    </h3>
                    <p class="text-sm text-green-100">
                        Peduli Lingkungan, Berbagi Untuk Sesama
                    </p>
                </div>

                <!-- Copyright -->
                <div class="text-center md:text-right">
                    <p class="text-sm text-green-100">
                        © {{ date('Y') }} Pokmas Griya Asieg. All Rights Reserved.
                    </p>
                    <p class="text-sm mt-1">
                        Developed by
                        <span class="font-semibold text-white">
                            Dian Wahdini
                        </span>
                    </p>
                </div>

            </div>

        </div>
    </footer>

</body>
</html>

