<!DOCTYPE html>
<html lang="id">

<head>

    <link rel="icon" type="image/png"
        href="{{ asset('storage/logo.png') }}">

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title','Petugas E-Trash')
    </title>


    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>





    <!-- Alpine -->
    <script defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>


    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    </script>


    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


</head>



<body class="
bg-gradient-to-br
from-green-50
via-green-100
to-green-200

transition-all
duration-300">


    <div

        x-data="{

sidebarOpen:false,

logoutModal:false,

profileOpen:false

}"

        class="
flex
h-screen
overflow-hidden">



        <!-- =========================
MODAL LOGOUT
========================= -->

        <div

            x-show="logoutModal"

            x-transition.opacity

            style="display:none"

            class="
fixed
inset-0

z-[9999]

bg-black/60

backdrop-blur-sm

flex
items-center
justify-center

px-4">



            <div

                x-show="logoutModal"

                x-transition.scale

                @click.away="
logoutModal=false
"

                class="
w-full

max-w-sm

overflow-hidden

rounded-3xl

bg-white

shadow-2xl">



                <!-- HEADER -->

                <div class="
bg-red-600

text-white

text-center

p-5">


                    <div class="
w-16
h-16

mx-auto

rounded-full

bg-white/20

flex
items-center
justify-center">

                        <i class="
fas
fa-right-from-bracket

text-3xl">
                        </i>

                    </div>



                    <h2 class="
mt-3

text-xl

font-bold">

                        Konfirmasi Logout

                    </h2>


                    <p class="
text-red-100

text-sm

mt-1">

                        Anda akan keluar dari panel petugas

                    </p>

                </div>



                <!-- BODY -->

                <div class="p-6">

                    <p class="
text-center

text-slate-600

text-sm">

                        Apakah Anda yakin ingin logout?

                    </p>



                    <div class="
grid
grid-cols-2

gap-3

mt-6">


                        <button

                            @click="
logoutModal=false
"

                            class="
py-2

rounded-xl

border

hover:bg-slate-100

transition">

                            Batal

                        </button>



                        <form
                            action="{{ route('logout') }}"
                            method="POST">

                            @csrf


                            <button

                                class="
w-full

py-2

rounded-xl

bg-red-600

text-white

hover:bg-red-700

transition">

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>



        <!-- =========================
OVERLAY MOBILE
========================= -->

        <div

            x-show="sidebarOpen"

            x-transition.opacity

            @click="
sidebarOpen=false
"

            class="
fixed
inset-0

z-40

bg-black/50

md:hidden">

        </div>



        <!-- SIDEBAR -->



        <!-- =========================
SIDEBAR
========================= -->

        <aside

            :class="
sidebarOpen

?

'translate-x-0'

:

'-translate-x-full'
"

            class="
fixed
md:relative

inset-y-0
left-0

z-50

w-72

bg-green-900

text-white

shadow-2xl

transition-transform
duration-300

md:translate-x-0

flex
flex-col">





            <!-- =========================
LOGO
========================= -->

            <div class="
h-20

flex
items-center

px-5

border-b

border-white/10">



                <div class="
w-12
h-12

rounded-xl

bg-green-700

flex
items-center
justify-center">

                    <img

                        src="{{ asset('storage/logo.png') }}"

                        class="
w-9
h-9
object-contain">

                </div>





                <div class="ml-3">

                    <h1 class="
text-lg
font-bold">

                        E-Trash

                    </h1>

                    <p class="
text-xs

text-green-300">

                        Panel Petugas

                    </p>

                </div>

            </div>



            <!-- =========================
            MENU
========================= -->


            <nav class="
flex-1

px-3
py-5

space-y-2

overflow-y-auto">


                <!-- Dashboard -->


                <a

                    href="{{ route('petugas.dashboard') }}"


                    class="
flex

items-center

px-4
py-3

rounded-2xl

transition-all
duration-300

{{ request()->routeIs('petugas.dashboard')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-chart-pie
w-6
mr-3">
                    </i>


                    <span class="font-medium">
                        Dashboard
                    </span>


                </a>



                <!-- Transaksi Sampah -->


                <a

                    href="{{ route('transaksi.index') }}"


                    class="
flex items-center

px-4 py-3

rounded-2xl

transition-all
duration-300


{{ request()->routeIs('transaksi.*')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-recycle
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Transaksi Sampah

                    </span>


                </a>



                <!-- Transaksi Perum -->


                <a

                    href="{{ route('petugas-pengeluaran.index') }}"


                    class="
flex items-center

px-4 py-3

rounded-2xl

transition-all
duration-300


{{ request()->routeIs('petugas-pengeluaran.*')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-building-circle-check
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Transaksi Perum

                    </span>


                </a>



                <!-- Iuran -->


                <a

                    href="{{ route('petugas.iuran') }}"


                    class="
flex items-center

px-4 py-3

rounded-2xl

transition-all duration-300


{{ request()->routeIs('petugas.iuran')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-money-bill-wave
w-6 mr-3">
                    </i>


                    <span class="font-medium">

                        Iuran

                    </span>


                </a>



                <!-- Saldo -->


                <a

                    href="{{ route('petugas.saldo') }}"


                    class="
flex items-center

px-4 py-3

rounded-2xl

transition-all duration-300


{{ request()->routeIs('petugas.saldo')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-wallet
w-6 mr-3">
                    </i>


                    <span class="font-medium">

                        Saldo

                    </span>


                </a>


                <a

                    href="{{ route('petugassembako.index') }}"


                    class="
flex items-center

px-4 py-3

rounded-2xl

transition-all duration-300


{{ request()->routeIs('petugassembako.index')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-wallet
w-6 mr-3">
                    </i>


                    <span class="font-medium">

                        Pencairan Sembako

                    </span>


                </a>



                <!-- Penjualan Sampah -->


                <a

                    href="{{ route('petugas.penjualan.index') }}"


                    class="
flex items-center

px-4 py-3

rounded-2xl

transition-all duration-300


{{ request()->routeIs('petugas.penjualan.index')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-cart-shopping
w-6 mr-3">
                    </i>


                    <span class="font-medium">

                        Penjualan Sampah

                    </span>


                </a>


            </nav>



            <!-- =========================
        FOOTER SIDEBAR
========================= -->


            <div class="
p-4

border-t

border-white/10">



            </div>


        </aside>
        <!-- =========================
        CONTENT WRAPPER
========================= -->

        <div class="flex-1 flex flex-col overflow-hidden">


            <!-- =========================
            TOPBAR
========================= -->

            <header class=" sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-green-200 shadow-sm">


                <div

                    class="
h-16

px-6

flex

items-center

justify-between">


                    <!-- =========================
        LEFT AREA
========================= -->

                    <div class="flex items-center">


                        <!-- BUTTON MOBILE -->

                        <button

                            @click="sidebarOpen=!sidebarOpen"

                            class=" md:hidden w-10 h-10 mr-4 rounded-xl bg-green-100 text-green-900 hover:bg-green-200 transition">


                            <i class="fas fa-bars"></i>


                        </button>



                        <!-- JUDUL HALAMAN -->

                        <div>


                            <h2

                                class="
text-xl

font-bold

text-slate-800
">


                                @yield('header','Dashboard')


                            </h2>


                            <p

                                class="
text-xs

text-slate-500
dark:text-slate-400">


                                E-Trash Petugas Management


                            </p>


                        </div>


                    </div>


                    <!-- =========================
        RIGHT AREA
========================= -->


                    <!-- RIGHT AREA -->
                    <div class="flex items-center gap-4 relative">

                        <!-- DATA USER -->
                        <div class="text-right hidden sm:block">
                            <p class="font-semibold text-sm text-slate-800 ">
                                {{ Auth::user()->nama }}
                            </p>
                            <small class="text-slate-500">
                                {{ Auth::user()->jabatan?->nama_jabatan ?? 'Belum ada jabatan' }}
                            </small>
                        </div>

                        <!-- AVATAR BUTTON -->
                        <button
                            @click="profileOpen = !profileOpen"
                            class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-400 to-emerald-600 shadow-lg flex items-center justify-center">

                            <i class="fas fa-user text-white"></i>

                        </button>

                        <!-- DROPDOWN -->
                        <div
                            x-show="profileOpen"
                            x-transition
                            @click.away="profileOpen = false"
                            class="
absolute

right-0
top-14

w-52

bg-white

rounded-xl

shadow-xl

overflow-hidden

z-50">
                            <!-- Edit Profile -->
                            <a href="{{ route('profilenew.index') }}"
                                class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-green-50">

                                <i class="fas fa-user-pen"></i>
                                Edit Profile
                            </a>

                            <!-- Logout -->
                            <button
                                @click="profileOpen=false; logoutModal=true"
                                class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50">

                                <i class="fas fa-right-from-bracket"></i>
                                Logout
                            </button>

                        </div>

                    </div>

                </div>


            </header>


            <!-- =========================
        MAIN CONTENT
========================= -->


            <main class=" flex-1 overflow-y-auto p-6 bg-gradient-to-br from-green-50 via-green-100 to-green-200">
                <!-- Konten halaman -->

                @yield('konten')


            </main>


        </div>


    </div>

    </div>
    @if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}',
});
</script>
@endif

@if(session('warning'))
<script>
Swal.fire({
    icon: 'warning',
    title: 'Peringatan',
    text: '{{ session('warning') }}',
});
</script>
@endif

@if(session('info'))
<script>
Swal.fire({
    icon: 'info',
    title: 'Informasi',
    text: '{{ session('info') }}',
});
</script>
@endif
</body>

</html>