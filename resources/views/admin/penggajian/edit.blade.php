@extends('sideadmin')

@section('title', 'Edit Penggajian')
@section('header', 'Edit Penggajian')

@section('konten')

<div class="space-y-6">


    <!-- Informasi Kas -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-6 text-white shadow">

        <h1 class="text-2xl font-bold">
            Edit Penggajian Petugas
        </h1>

        <p class="mt-2 text-blue-100">
            Perubahan data penggajian akan tetap menggunakan dana kas.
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


    <!-- Form Edit -->
    <div class="bg-white rounded-2xl shadow p-6">


        <!-- Success -->
        @if(session('success'))
            <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-700">
                {{ session('success') }}
            </div>
        @endif


        <!-- Error -->
        @if(session('error'))
            <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-700">
                {{ session('error') }}
            </div>
        @endif


        <!-- Validation Error -->
        @if($errors->any())

            <div class="mb-4 p-4 rounded-xl bg-red-100 text-red-700">

                <ul class="list-disc pl-5">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form action="{{ route('penggajian.update', $penggajian->id) }}"
            method="POST">

            @csrf
            @method('PUT')


            <div class="grid md:grid-cols-2 gap-5">


                <!-- Petugas -->
                <div>

                    <label class="block mb-2 font-medium">
                        Petugas
                    </label>


                    <select
                        name="petugas_id"
                        required
                        class="w-full border rounded-xl p-3">

                        @foreach($petugas as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ old('petugas_id', $penggajian->petugas_id) == $item->id ? 'selected' : '' }}>

                                {{ $item->nama }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- Periode -->
                <div>

                    <label class="block mb-2 font-medium">
                        Periode Penggajian
                    </label>


                    <input
                        type="date"
                        name="periode"
                        value="{{ old('periode', $penggajian->periode) }}"
                        readonly
                        class="w-full border rounded-xl p-3 bg-gray-100">

                </div>


                <!-- Nominal -->
                <div>

                    <label class="block mb-2 font-medium">
                        Nominal Gaji
                    </label>


                    <input
                        type="number"
                        name="nominal"
                        min="1"
                        required
                        value="{{ old('nominal', $penggajian->nominal) }}"
                        placeholder="Masukkan nominal gaji"
                        class="w-full border rounded-xl p-3">

                </div>


            </div>


            <!-- Tombol -->
            <div class="mt-8 flex gap-3">


                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-save mr-2"></i>
                    Update Penggajian

                </button>


                <a href="{{ route('penggajian.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-xl">

                    Kembali

                </a>


            </div>


        </form>


    </div>


</div>

@endsection