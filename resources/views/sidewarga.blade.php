<!DOCTYPE html>
<html lang="id">

<head>

    <link rel="icon"
        type="image/png"
        href="{{ asset('storage/logo.png') }}">


    <meta charset="UTF-8">


    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">


    <title>
        @yield('title','E-Trash Warga')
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
    <link
        rel="stylesheet"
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

profileOpen:false,

logoutModal:false

}"

        class="
flex
h-screen
overflow-hidden">



        <!-- =====================
MODAL LOGOUT
====================== -->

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

rounded-3xl

bg-white

overflow-hidden

shadow-2xl">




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
mt-1

text-red-100

text-sm">

                        Anda akan keluar dari portal warga

                    </p>

                </div>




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

border">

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

text-white">

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>





        <!-- OVERLAY -->

        <div

            x-show="sidebarOpen"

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




            <!-- LOGO -->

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

                        Portal Warga

                    </p>

                </div>

            </div>




            <!-- MENU
(Bagian 2)
-->




            <!-- =====================
            MENU
====================== -->

            <nav class="
flex-1

px-3
py-5

space-y-2

overflow-y-auto">


                <!-- Dashboard -->

                <a

                    href="{{ route('warga.dashboard') }}"

                    class="
flex
items-center

px-4
py-3

rounded-2xl

transition-all
duration-300

{{ request()->routeIs('warga.dashboard')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-house
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Dashboard

                    </span>


                </a>



                <!-- Penjualan Sampah -->


                <a

                    href="{{ route('penjualan.index') }}"

                    class="
flex items-center

px-4
py-3

rounded-2xl

transition-all duration-300

{{ request()->routeIs('penjualan.*')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-recycle
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Penjualan Sampah

                    </span>


                </a>



                <!-- Saldo -->


                <a

                    href="{{ route('warga.saldo') }}"

                    class="
flex items-center

px-4
py-3

rounded-2xl

transition-all duration-300

{{ request()->routeIs('warga.saldo')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-wallet
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Saldo Saya

                    </span>


                </a>
                <a

                    href="{{ route('pencairan-sembako.index') }}"

                    class="
flex items-center

px-4
py-3

rounded-2xl

transition-all duration-300

{{ request()->routeIs('pencairan-sembako.index')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-wallet
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Pencairan Sembako

                    </span>


                </a>



                <!-- Iuran -->


                <a

                    href="{{ route('warga.iuran') }}"

                    class="
flex items-center

px-4
py-3

rounded-2xl

transition-all duration-300

{{ request()->routeIs('warga.iuran')
? 'bg-gradient-to-r from-green-500 to-emerald-600 shadow-lg text-white'
: 'text-slate-200 hover:bg-white/10 hover:translate-x-2'
}}">


                    <i class="
fas fa-money-bill-wave
w-6
mr-3">
                    </i>


                    <span class="font-medium">

                        Iuran

                    </span>


                </a>


            </nav>



            <!-- =====================
        FOOTER SIDEBAR
====================== -->




        </aside>
        <!-- =====================
        CONTENT WRAPPER
====================== -->

        <div class="flex-1 flex flex-col overflow-hidden">


            <header

                class="
sticky
top-0

z-30

backdrop-blur-xl

bg-white/80

border-b

border-green-200

shadow-sm">


                <div

                    class="
h-16

px-6

flex

items-center

justify-between">


                    <!-- =====================
        BAGIAN KIRI
====================== -->

                    <div class="flex items-center">


                        <!-- Tombol Sidebar Mobile -->

                        <button

                            @click="sidebarOpen = !sidebarOpen"

                            class="
md:hidden

w-10
h-10

mr-4

rounded-xl

bg-slate-100
dark:bg-slate-800

text-slate-700
dark:text-white

hover:scale-110

transition">


                            <i class="fas fa-bars"></i>


                        </button>



                        <!-- Judul Halaman -->


                        <div>


                            <h2

                                class="
text-xl

font-bold

text-slate-800
text-black">


                                @yield('header', 'Dashboard')


                            </h2>


                            <p

                                class="
text-xs

text-slate-500
dark:text-slate-400">


                                E-Trash Warga Management


                            </p>


                        </div>


                    </div>



                    <!-- RIGHT AREA -->
                    <div class="flex items-center gap-4 relative">

                        <!-- DATA USER -->
                        <div class="text-right hidden sm:block">
                            <p class="font-semibold text-sm text-slate-800">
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
                                class="
flex
items-center
gap-3

px-4
py-3

text-slate-700

hover:bg-green-50">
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



            <!-- =====================
        MAIN CONTENT
====================== -->


            <main

                class="
flex-1

overflow-y-auto

p-6

bg-gradient-to-br

from-green-50
via-green-100
to-green-200">

                <!-- Konten halaman -->

                @yield('konten')


            </main>


        </div>


    </div>

    <!-- End Container -->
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