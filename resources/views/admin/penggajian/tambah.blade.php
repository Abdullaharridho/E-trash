@extends('sideadmin')

@section('title', 'Tambah Penggajian')
@section('header', 'Tambah Penggajian')

@section('konten')

<div class="space-y-6">

    <!-- Informasi Kas -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-2xl p-6 text-white shadow">

        <h1 class="text-2xl font-bold">
            Penggajian Petugas
        </h1>

        <p class="mt-2 text-green-100">
            Pembayaran gaji petugas akan menggunakan dana kas yang tersedia.
        </p>

        <div class="mt-5 bg-white/20 rounded-xl p-4">

            <p class="text-sm">
                Saldo Kas Tersedia
            </p>

            <h2 class="text-3xl font-bold">
                Rp {{ number_format($saldoKas, 0, ',', '.') }}
            </h2>

        </div>

    </div>


    <!-- Form Penggajian -->
    <div class="bg-white rounded-2xl shadow p-6">


        <!-- Pesan sukses -->
        @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
        @endif


        <!-- Pesan error -->
        @if(session('error'))
        <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-700">
            {{ session('error') }}
        </div>
        @endif


        <!-- Error validasi -->
        @if($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-700">

            <ul class="list-disc pl-5">

                @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

                @endforeach

            </ul>

        </div>
        @endif


        <form action="{{ route('penggajian.simpan') }}" method="POST">

            @csrf


            <!-- Periode -->
            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Periode Penggajian
                </label>

                <input
                    type="date"
                    name="periode"
                    value="{{ date('Y-m-d') }}"
                    readonly
                    class="w-full md:w-1/3 border rounded-xl p-3 bg-gray-100">

            </div>


            <!-- Container Penggajian -->
            <div id="container-gaji">


                <!-- Baris Pertama -->
                <div class="grid md:grid-cols-2 gap-5 mb-4 item-gaji">


                    <!-- Petugas -->
                    <div>

                        <label class="block mb-2 font-medium">
                            Petugas
                        </label>


                        <select
                            name="petugas_id[]"
                            required
                            class="petugas-select w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                            onchange="updatePetugasOption()">

                            <option value="">
                                -- Pilih Petugas --
                            </option>

                        </select>

                    </div>


                    <!-- Nominal -->
                    <div>

                        <label class="block mb-2 font-medium">
                            Nominal Gaji
                        </label>


                        <input
                            type="number"
                            name="nominal[]"
                            min="1"
                            required
                            placeholder="Masukkan nominal gaji"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-500">

                    </div>


                </div>


            </div>


            <!-- Tombol Tambah -->
            <button
                type="button"
                onclick="tambahGaji()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl">

                <i class="fas fa-plus mr-2"></i>
                Tambah Petugas

            </button>


            <!-- Tombol Action -->
            <div class="mt-8 flex gap-3">


                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-save mr-2"></i>
                    Simpan Penggajian

                </button>


                <a href="{{ route('penggajian.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-xl">

                    Kembali

                </a>


            </div>


        </form>


    </div>


</div>


<!-- Data Petugas -->
<script>

    const daftarPetugas = [

        @foreach($petugas as $item)

        {
            id: "{{ $item->id }}",
            nama: "{{ $item->nama }}"
        },

        @endforeach

    ];


    /*
    |--------------------------------------------------
    | Update pilihan agar petugas tidak bisa dipilih
    | lebih dari satu kali
    |--------------------------------------------------
    */

    function updatePetugasOption()
    {

        let selects = document.querySelectorAll('.petugas-select');


        let terpilih = Array
            .from(selects)
            .map(select => select.value)
            .filter(value => value !== '');


        selects.forEach(select => {


            let current = select.value;


            select.innerHTML = `
                <option value="">
                    -- Pilih Petugas --
                </option>
            `;


            daftarPetugas.forEach(petugas => {


                if (
                    !terpilih.includes(petugas.id)
                    ||
                    petugas.id === current
                ) {


                    select.innerHTML += `
                        <option value="${petugas.id}">
                            ${petugas.nama}
                        </option>
                    `;


                }


            });


            select.value = current;


        });


    }


    /*
    |--------------------------------------------------
    | Tambah baris penggajian
    |--------------------------------------------------
    */

    function tambahGaji()
    {


        let container = document.getElementById('container-gaji');


        let html = `

        <div class="grid md:grid-cols-2 gap-5 mb-4 item-gaji">


            <div>

                <label class="block mb-2 font-medium">
                    Petugas
                </label>


                <select
                    name="petugas_id[]"
                    required
                    class="petugas-select w-full border rounded-xl p-3"
                    onchange="updatePetugasOption()">

                </select>


            </div>


            <div>


                <label class="block mb-2 font-medium">
                    Nominal Gaji
                </label>


                <div class="flex gap-2">


                    <input
                        type="number"
                        name="nominal[]"
                        min="1"
                        required
                        placeholder="Masukkan nominal gaji"
                        class="w-full border rounded-xl p-3">


                    <button
                        type="button"
                        onclick="hapusBaris(this)"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-xl">

                        <i class="fas fa-trash"></i>

                    </button>


                </div>


            </div>


        </div>

        `;


        container.insertAdjacentHTML(
            'beforeend',
            html
        );


        updatePetugasOption();


    }



    function hapusBaris(button)
    {


        button
            .closest('.item-gaji')
            .remove();


        updatePetugasOption();


    }



    document.addEventListener(
        'DOMContentLoaded',
        function() {


            updatePetugasOption();


        }
    );


</script>

@endsection