<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | E-Trash Pokmas Griya Asieg</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AOS Animation -->
    <link rel="stylesheet"
          href="https://unpkg.com/aos@2.3.4/dist/aos.css">

</head>

<body class="bg-gradient-to-br from-green-50 via-white to-green-100">

    <div class="min-h-screen flex items-center justify-center px-6 py-10">

        <div class="max-w-6xl w-full">

            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <!-- Kiri -->
                <div class="hidden lg:block"
                     data-aos="fade-right"
                     data-aos-duration="1200">

                    <!-- Badge -->
                    <span
                        class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 rounded-full font-medium"
                        data-aos="fade-right"
                        data-aos-delay="100">

                        ♻️ E-Trash Pokmas Griya Asieg

                    </span>

                    <!-- Judul -->
                    <h1
                        class="mt-6 text-6xl font-extrabold text-gray-900 leading-tight"
                        data-aos="fade-right"
                        data-aos-delay="250">

                        Kelola Sampah Menjadi

                        <span class="text-green-700">

                            Lebih Bernilai

                        </span>

                    </h1>

                    <!-- Deskripsi -->
                    <p class="mt-6 text-lg text-gray-500 max-w-xl"
                       data-aos="fade-right"
                       data-aos-delay="400">

                        Sistem digital pengelolaan sampah yang membantu warga
                        menabung dari sampah dan menciptakan lingkungan yang
                        lebih bersih, sehat, dan bernilai ekonomis.

                    </p>

                    <!-- Gambar Dashboard -->
                    <div class="mt-10"
                         data-aos="fade-right"
                         data-aos-delay="550">

                        <img
                            src="{{ asset('storage/dashboard/dashboard.png') }}"
                            alt="Dashboard E-Trash"
                            class="w-full rounded-3xl shadow-2xl">

                    </div>

                </div>

                <!-- Form Login -->
                <div
                    data-aos="fade-left"
                    data-aos-duration="1200">
                    <div class="bg-white p-8 rounded-3xl shadow-2xl border border-green-100">

    <!-- Header -->
    <div class="text-center">

        <img
            src="{{ asset('storage/logo.png') }}"
            alt="Logo"
            class="w-24 h-24 mx-auto object-contain"
            data-aos="fade-up"
            data-aos-delay="100">

        <h2
            class="mt-4 text-3xl font-bold text-gray-900"
            data-aos="fade-up"
            data-aos-delay="200">

            Selamat Datang

        </h2>

        <p
            class="mt-2 text-gray-500"
            data-aos="fade-up"
            data-aos-delay="300">

            Masuk ke akun E-Trash Anda

        </p>

    </div>

    @if (session('status'))
        <div class="mt-6 p-4 bg-green-100 text-green-700 rounded-xl">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('login') }}"
          class="mt-8">

        @csrf

        <!-- Email -->
        <div
            data-aos="fade-up"
            data-aos-delay="400">

            <label for="email">Username</label>

<input
    type="text"
    id="email"
    name="email"
    value="{{ old('email') }}"
    placeholder="Masukkan Username"
                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">

            @error('email')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Password -->
        <div
            class="mt-5"
            data-aos="fade-up"
            data-aos-delay="500">

            <label
                for="password"
                class="block text-sm font-semibold text-gray-700">

                Password

            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
                class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">

            @error('password')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Remember -->
        <div
            class="mt-5 flex justify-between items-center"
            data-aos="fade-up"
            data-aos-delay="600">

            <label class="flex items-center">

                <input
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-green-600">

                <span class="ml-2 text-sm text-gray-600">

                    Ingat Saya

                </span>

            </label>

            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="text-sm text-green-700 hover:text-green-800">

                    Lupa Password?

                </a>

            @endif

        </div>

        <!-- Tombol Login -->
        <button
            type="submit"
            data-aos="fade-up"
            data-aos-delay="700"
            class="w-full mt-8 bg-green-700 hover:bg-green-800 text-white py-4 rounded-xl font-semibold transition shadow-lg">

            Masuk ke Dashboard

        </button>

        <!-- Separator -->
        <div
            class="mt-8 flex items-center"
            data-aos="fade-up"
            data-aos-delay="800">

            <div class="flex-1 border-t border-gray-200"></div>

            <span class="px-4 text-sm text-gray-400">

                ATAU

            </span>

            <div class="flex-1 border-t border-gray-200"></div>

        </div>
                <!-- Tombol Register -->
        @if (Route::has('register'))

            <a
                href="{{ route('register') }}"
                data-aos="fade-up"
                data-aos-delay="900"
                class="mt-6 block text-center border border-green-700 text-green-700 hover:bg-green-700 hover:text-white py-3 rounded-xl font-semibold transition">

                Buat Akun Baru

            </a>

        @endif

    </form>

    <!-- Footer -->
    <div
        class="mt-8 text-center text-sm text-gray-500"
        data-aos="fade-up"
        data-aos-delay="1000">

        © {{ date('Y') }} E-Trash | Pokmas Griya Asieg

    </div>

</div>

</div>

</div>

</div>

</div>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-out-cubic'
    });
</script>

<!-- Floating Animation Dashboard -->
<style>

@keyframes floating {
    0%{
        transform: translateY(0px);
    }

    50%{
        transform: translateY(-10px);
    }

    100%{
        transform: translateY(0px);
    }
}

.floating-dashboard{
    animation: floating 4s ease-in-out infinite;
}

</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('error_email'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Username Tidak Di Temukan',
    text: '{{ session('error_email') }}',
    confirmButtonColor: '#15803d'
});
</script>
@endif

@if(session('error_password'))
<script>
Swal.fire({
    icon: 'warning',
    title: 'Login Gagal',
    text: '{{ session('error_password') }}',
    confirmButtonColor: '#15803d'
});
</script>
@endif

@if(session('error_status'))
<script>
Swal.fire({
    icon: 'info',
    title: 'Akun Tidak Aktif',
    text: '{{ session('error_status') }}',
    confirmButtonColor: '#15803d'
});
</script>
@endif

@if(session('error_role'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Role Tidak Dikenali',
    text: '{{ session('error_role') }}',
    confirmButtonColor: '#15803d'
});
</script>
@endif
</body>

</html>