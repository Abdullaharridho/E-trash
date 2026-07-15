<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title','E-Trash Admin')
    </title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine -->
    <script defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




</head>


<body class="
bg-gradient-to-br
from-slate-100
via-slate-50
to-green-50">
    <div

        x-data="{

sidebarOpen:false,

logoutModal:false,

profileOpen:false

}"

        class="flex h-screen overflow-hidden">


        <!-- MODAL LOGOUT -->
        <div
            x-show="logoutModal"
            x-transition.opacity
            style="display:none"
            class="
fixed inset-0
z-[9999]

bg-black/70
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
max-w-md

rounded-3xl

bg-white

overflow-hidden">

                <div class="
bg-red-700

p-6

text-center

text-white">

                    <div class="
w-20
h-20

mx-auto

rounded-full

bg-white/20

flex
items-center
justify-center">

                        <i class="
fas
fa-right-from-bracket
text-4xl">
                        </i>

                    </div>

                    <h2 class="
text-2xl
font-bold
mt-4">

                        Konfirmasi Logout

                    </h2>

                </div>

                <div class="p-6">

                    <p class="
text-slate-600
text-center">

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
py-3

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

py-3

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

bg-black/50

z-40

md:hidden">

        </div>




        <!-- SIDEBAR -->

        <aside

            :class="
sidebarOpen
? 'translate-x-0'
: '-translate-x-full'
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

transition-transform
duration-300

md:translate-x-0

shadow-2xl

flex
flex-col">




            <!-- LOGO -->

            <div class="
h-24

px-6

flex
items-center

border-b
border-white/10">

                <div class="
w-14
h-14

rounded-2xl

bg-green-700

flex
items-center
justify-center">

                    <img

                        src="{{ asset('storage/logo.png') }}"

                        class="
w-10
h-10">

                </div>

                <div class="ml-4">

                    <h1 class="
font-bold
text-xl">

                        E-Trash

                    </h1>

                    <p class="
text-green-300
text-sm">

                        Smart Waste Management

                    </p>

                </div>

            </div>
            <!-- ==========================
MENU
=========================== -->

            <nav
                class="
flex-1

overflow-y-auto

px-3
py-5

space-y-2">




                <!-- DASHBOARD -->

                <a

                    href="{{ route('admin.index') }}"

                    class="
flex
items-center

px-4
py-3

rounded-2xl

transition

{{
request()->routeIs('admin.index')

?

'bg-green-700 shadow'

:

'hover:bg-white/10'

}}

">

                    <i class="
fas
fa-gauge-high

w-6
mr-3">
                    </i>

                    Dashboard

                </a>





                <!-- KEPENGURUSAN -->

                @if(
    auth()->user()->jabatan &&
    in_array(auth()->user()->jabatan->nama_jabatan, ['Ketua', 'Super Admin'])
)

<div
    x-data="{
        open:
        localStorage.getItem('menu_kepengurusan') === 'true'
        ||
        {{ request()->routeIs(
            'petugas.*',
            'pengurus.*',
            'pengangkatan.*',
            'jabatan.*'
        ) ? 'true' : 'false' }},

        toggle(){
            this.open = !this.open
            localStorage.setItem('menu_kepengurusan', this.open)
        }
    }">

    <button
        @click="toggle()"
        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl hover:bg-white/10 transition">

        <div>
            <i class="fas fa-users w-6 mr-3"></i>
            Kepengurusan
        </div>

        <i
            class="fas fa-chevron-down transition"
            :class="open ? 'rotate-180' : ''">
        </i>

    </button>

    <div
        x-show="open"
        x-transition
        class="ml-7 mt-2 space-y-1 pl-4 border-l border-green-400">

        <a
            href="{{ route('pengangkatan.index') }}"
            class="block py-2 px-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('pengangkatan.*')
                ? 'bg-green-700 border-l-4 border-white text-white font-semibold'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-house-user mr-2"></i>
            Detail Warga

        </a>

        <a
            href="{{ route('jabatan.index') }}"
            class="block py-2 px-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('jabatan.*')
                ? 'bg-green-700 border-l-4 border-white text-white font-semibold'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-id-badge mr-2"></i>
            Jabatan

        </a>

    </div>

</div>

@endif




                <!-- PENGELOLAAN SAMPAH -->

                @if(auth()->user()->jabatan &&
    in_array(auth()->user()->jabatan->nama_jabatan, [
        'Super Admin',
        'Sekretaris',
        'Bendahara'
    ]))

<div
    x-data="{
        open:
        localStorage.getItem('menu_sampah')==='true'
        ||
        {{
            request()->routeIs(
                'sampah.*',
                'pencairan.*'
            )
            ? 'true'
            : 'false'
        }},
        toggle(){
            this.open=!this.open
            localStorage.setItem('menu_sampah',this.open)
        }
    }">

    <button
        @click="toggle()"
        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl hover:bg-white/10">

        <div>
            <i class="fas fa-recycle w-6 mr-3"></i>
            Pengelolaan Sampah
        </div>

        <i
            class="fas fa-chevron-down transition"
            :class="open ? 'rotate-180' : ''">
        </i>

    </button>

    <div
        x-show="open"
        x-transition
        class="ml-7 mt-2 space-y-1 pl-4 border-l border-green-400">

        {{-- Detail Sampah --}}
        @if(in_array(auth()->user()->jabatan->nama_jabatan, ['Super Admin', 'Sekretaris']))

        <a
            href="{{ route('sampah.index') }}"
            class="block py-2 px-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('sampah.*')
                ? 'bg-green-700 border-l-4 border-white text-white font-semibold'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-trash-arrow-up mr-2"></i>
            Detail Sampah

        </a>

        @endif

        {{-- Transaksi --}}
        @if(in_array(auth()->user()->jabatan->nama_jabatan, ['Super Admin', 'Bendahara']))

        <a
            href="{{ route('pencairan.index') }}"
            class="block py-2 px-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('pencairan.*')
                ? 'bg-green-700 border-l-4 border-white text-white font-semibold'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-money-bill-transfer mr-2"></i>
            Transaksi

        </a>

        @endif

    </div>

</div>

@endif

@php
    $jabatan = auth()->user()->jabatan->nama_jabatan;
@endphp

<div
    x-data="{
        open:
        localStorage.getItem('menu_keuangan')==='true'
        ||
        {{
            request()->routeIs(
                'verifpencairan.*',
                'transaksi-perum.*',
                'pemasukan.*',
                'totalsaldowarga.*',
                'kas.*',
                'penggajian.*',
                'hibah.*',
                'iuran.*'
            )
            ? 'true'
            : 'false'
        }},
        toggle(){
            this.open=!this.open
            localStorage.setItem('menu_keuangan',this.open)
        }
    }">

    <button
        @click="toggle()"
        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl hover:bg-white/10">

        <div>
            <i class="fas fa-wallet w-6 mr-3"></i>
            Keuangan
        </div>

        <i
            class="fas fa-chevron-down transition"
            :class="open ? 'rotate-180' : ''">
        </i>

    </button>

    <div
        x-show="open"
        x-transition
        class="ml-5 mt-1 space-y-0.5 pl-3 border-l border-green-400/60">

        {{-- Verifikasi Pencairan --}}
        @if(in_array($jabatan, ['Super Admin', 'Bendahara']))
        <a href="{{ route('verifpencairan.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('verifpencairan.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-circle-check w-4 mr-1.5"></i>
            Verifikasi Pencairan

        </a>
        @endif

        {{-- Pengeluaran --}}
        @if(in_array($jabatan, ['Super Admin', 'Sekretaris']))
        <a href="{{ route('transaksi-perum.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('transaksi-perum.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-arrow-trend-down w-4 mr-1.5"></i>
            Pengeluaran

        </a>
        @endif

        {{-- Pemasukan --}}
        @if(in_array($jabatan, ['Super Admin', 'Sekretaris']))
        <a href="{{ route('pemasukan.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('pemasukan.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-arrow-trend-up w-4 mr-1.5"></i>
            Pemasukan

        </a>
        @endif

        {{-- Saldo Warga (Semua Admin) --}}
        <a href="{{ route('totalsaldowarga.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('totalsaldowarga.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-wallet w-4 mr-1.5"></i>
            Saldo Warga

        </a>

        {{-- Kas --}}
        @if(in_array($jabatan, ['Super Admin', 'Bendahara', 'Ketua']))
        <a href="{{ route('kas.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('kas.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-vault w-4 mr-1.5"></i>
            Kas

        </a>
        @endif

        {{-- Penggajian --}}
        @if(in_array($jabatan, ['Super Admin', 'Bendahara']))
        <a href="{{ route('penggajian.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('penggajian.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-money-check-dollar w-4 mr-1.5"></i>
            Penggajian

        </a>
        @endif

        {{-- Hibah --}}
        @if(in_array($jabatan, ['Super Admin', 'Bendahara', 'Ketua']))
        <a href="{{ route('hibah.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('hibah.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-hand-holding-heart w-4 mr-1.5"></i>
            Hibah

        </a>
        @endif

        {{-- Iuran --}}
        @if(in_array($jabatan, ['Super Admin', 'Sekretaris']))
        <a href="{{ route('iuran.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('iuran.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-coins w-4 mr-1.5"></i>
            Iuran

        </a>
        @endif

    </div>

</div>          
       {{-- MENU SEMBAKO --}}
@if(auth()->user()->jabatan && in_array(auth()->user()->jabatan->nama_jabatan, ['Super Admin','Sekretaris','Bendahara']))

<div
    x-data="{
        open:
            {{ request()->routeIs('sembako.*')
            || request()->routeIs('stok.*')
            || request()->routeIs('verif-sembako.*')
                ? 'true'
                : 'false' }}
    }">

    {{-- MENU UTAMA --}}
    <button
        @click="open = !open"
        class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all duration-300
        {{
            request()->routeIs('sembako.*')
            || request()->routeIs('stok.*')
            || request()->routeIs('verif-sembako.*')
            ? 'bg-green-700 border-l-4 border-white text-white font-semibold'
            : 'text-green-100 hover:bg-white/10 hover:translate-x-1'
        }}">

        <div class="flex items-center">

            <i class="fas fa-basket-shopping w-5 mr-3"></i>

            <span>Sembako</span>

        </div>

        <i class="fas fa-chevron-down transition-transform duration-300"
           :class="{ 'rotate-180': open }"></i>

    </button>

    {{-- DROPDOWN --}}
    <div
        x-show="open"
        x-transition
        class="ml-5 mt-1 space-y-0.5 pl-3 border-l border-green-400/60">

        {{-- Data Sembako --}}
        @if(in_array(auth()->user()->jabatan->nama_jabatan,['Super Admin','Sekretaris']))
        <a href="{{ route('sembako.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('sembako.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-box-open w-4 mr-2"></i>
            Data Sembako

        </a>
        @endif

        {{-- Stok --}}
        @if(in_array(auth()->user()->jabatan->nama_jabatan,['Super Admin','Sekretaris']))
        <a href="{{ route('stok.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('stok.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-boxes-stacked w-4 mr-2"></i>
            Stok Sembako

        </a>
        @endif

        {{-- Verifikasi --}}
        @if(in_array(auth()->user()->jabatan->nama_jabatan,['Super Admin','Bendahara']))
        <a href="{{ route('verif-sembako.index') }}"
            class="block py-1.5 px-2 rounded-lg text-sm transition-all duration-300
            {{ request()->routeIs('verif-sembako.*')
                ? 'bg-green-700 border-l-2 border-white text-white font-medium'
                : 'text-green-100 hover:bg-white/10 hover:text-white' }}">

            <i class="fas fa-circle-check w-4 mr-2"></i>
            Verifikasi Penukaran

        </a>
        @endif

    </div>

</div>

@endif


                <a
                    href="{{ route('saldo_pengurus.index') }}"

                    class="
flex items-center

px-3 py-2

rounded-xl

text-sm

transition-all duration-300

{{
request()->routeIs('saldo_pengurus.*')

?

'bg-green-700 border-l-4 border-white text-white font-semibold'

:

'text-green-100 hover:bg-white/10 hover:translate-x-1'

}}
">

                    <i class="fa-solid fa-wallet w-5 mr-3"></i>

                    <span>
                        Saldo
                    </span>

                </a>




                <a
                    href="{{ route('penjualan_pengurus.index') }}"

                    class="
flex items-center

px-3 py-2

rounded-xl

text-sm

transition-all duration-300

{{
request()->routeIs('penjualan_pengurus.*')

?

'bg-green-700 border-l-4 border-white text-white font-semibold'

:

'text-green-100 hover:bg-white/10 hover:translate-x-1'

}}
">

                    <i class="fa-solid fa-cart-arrow-down w-5 mr-3"></i>

                    <span>
                        Penjualan
                    </span>

                </a>
@if(auth()->user()->jabatan && in_array(auth()->user()->jabatan->nama_jabatan, ['Super Admin', 'Sekretaris', 'Ketua']))

<a href="{{ route('kegiatan.index') }}" class="flex items-center px-3 py-2 rounded-xl text-sm transition-all duration-300 {{ request()->routeIs('kegiatan.*') ? 'bg-green-700 border-l-4 border-white text-white font-semibold' : 'text-green-100 hover:bg-white/10 hover:translate-x-1' }}">
    <i class="fas fa-calendar-days w-5 mr-3"></i>
    <span>Kegiatan</span>
</a>

@endif

            </nav>



        </aside>
        <!-- ==========================
        CONTENT WRAPPER
=========================== -->

        <div class="flex-1 flex flex-col overflow-hidden">


            <!-- ==========================
            TOPBAR
    =========================== -->

            <header class="
sticky top-0
z-30

backdrop-blur-xl

bg-white/80

border-b
border-slate-200

shadow-sm">
                <div class="
            h-16
            px-6

            flex
            items-center
            justify-between">


                    <!-- Left -->
                    <div class="flex items-center">


                        <!-- Button Mobile -->
                        <button
                            @click="sidebarOpen=!sidebarOpen"

                            class="
                    md:hidden

                    mr-4

                    w-10 h-10

                    rounded-xl

                    bg-slate-100
                    

                    text-slate-700
                    

                    hover:scale-110

                    transition">

                            <i class="fas fa-bars"></i>

                        </button>


                        <!-- Page Title -->

                        <div>

                            <h2 class="
                        text-xl
                        font-bold

                        text-slate-800
                        ">

                                @yield('header', 'Dashboard')

                            </h2>


                            <p class="
                        text-xs
                        text-slate-500
                        text-slate-500">

                                E-Trash Management System

                            </p>

                        </div>


                    </div>

                    <div
                        class="flex items-center gap-4 relative">

                        <!-- User Info -->
                        <div class="text-right hidden sm:block">

                            <p class="font-semibold text-sm text-slate-800">
                                {{ Auth::user()->nama }}
                            </p>

                            <small class="text-slate-500">
                                {{ Auth::user()->jabatan?->nama_jabatan ?? 'Belum ada jabatan' }}
                            </small>

                        </div>


                        <!-- Avatar Button -->
                        <button

                            @click="profileOpen = !profileOpen"

                            class="
        w-12 h-12
        rounded-2xl
        bg-gradient-to-br
        from-green-400
        to-green-600
        shadow-lg

        flex
        items-center
        justify-center

        text-white

        hover:scale-105

        transition">

                            <i class="fas fa-user text-lg"></i>

                        </button>


                        <!-- Dropdown Profile -->
                        <div

                            x-show="profileOpen"

                            @click.away="profileOpen = false"

                            x-transition:enter="
        transition ease-out duration-200"

                            x-transition:enter-start="
        opacity-0 scale-90 translate-y-2"

                            x-transition:enter-end="
        opacity-100 scale-100 translate-y-0"

                            x-transition:leave="
        transition ease-in duration-150"

                            x-transition:leave-start="
        opacity-100 scale-100"

                            x-transition:leave-end="
        opacity-0 scale-90"


                            style="display:none"

                            class="
        absolute
        right-0
        top-16

        w-56

        bg-white
        

        rounded-2xl

        shadow-2xl

        border
        border-slate-200
        

        overflow-hidden

        z-50">


                            <!-- Header -->
                            <div class="
        p-4
        border-b
        border-slate-200
        ">

                                <p class="
            font-semibold
            text-slate-800
            ">

                                    {{ Auth::user()->nama }}

                                </p>


                                <small class="
            text-slate-500">

                                    {{ Auth::user()->email }}

                                </small>

                            </div>


                            <!-- Edit Profile -->
                            <a

                                href="{{ route('profilenew.index') }}"

                                class="
            flex items-center gap-3

            px-4 py-3

            text-slate-700
            

            hover:bg-green-50
            

            transition">

                                <i class="fas fa-user-pen"></i>

                                Edit Profile

                            </a>


                            <!-- Logout -->
                            <button

                                @click="
            profileOpen=false;
            logoutModal=true;
            "

                                class="
            w-full

            flex items-center gap-3

            px-4 py-3

            text-red-600

            hover:bg-red-50

            transition">

                                <i class="fas fa-right-from-bracket"></i>

                                Logout

                            </button>


                        </div>

                    </div>

                </div>


            </header>



            <!-- ==========================
            MAIN CONTENT
    =========================== -->

            <main class="
flex-1
overflow-y-auto
p-6

bg-gradient-to-br
from-slate-100
via-slate-50
to-green-50">


                <!-- Content dari halaman -->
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





</body>

</html>