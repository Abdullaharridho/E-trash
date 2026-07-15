@extends('sidepetugas')

@section('title','Edit Pengeluaran')
@section('header','Edit Pengeluaran')

@section('konten')

<div class="max-w-5xl mx-auto space-y-6">


    <!-- Informasi Saldo -->
    <div class="grid md:grid-cols-2 gap-5">

        <div class="bg-purple-600 text-white rounded-2xl p-6 shadow">

            <p class="text-purple-100">
                Saldo Dana Hibah
            </p>

            <h2 class="text-3xl font-bold mt-2">
                Rp {{ number_format($saldoHibah, 0, ',', '.') }}
            </h2>

        </div>


        <div class="bg-green-600 text-white rounded-2xl p-6 shadow">

            <p class="text-green-100">
                Saldo Dana Kas
            </p>

            <h2 class="text-3xl font-bold mt-2">
                Rp {{ number_format($saldoKas, 0, ',', '.') }}
            </h2>

        </div>

    </div>


    <!-- Pesan Error -->
    @if(session('error'))

        <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl">

            {{ session('error') }}

        </div>

    @endif


    <!-- Error Validasi -->
    @if($errors->any())

        <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl">

            <ul class="list-disc pl-5">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <!-- Form -->
    <div class="bg-white rounded-2xl shadow p-8">

        <form action="{{ route('petugas-pengeluaran.update', $transaksi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')


            <!-- Sumber Dana -->
            <div>

                <label class="font-medium">
                    Sumber Dana
                </label>


                <select 
                    name="sumber_dana"
                    class="w-full mt-2 border rounded-xl p-3"
                    required>

                    <option value="">
                        -- Pilih Sumber Dana --
                    </option>


                    <option 
                        value="hibah"
                        {{ old('sumber_dana', $transaksi->sumber_dana) == 'hibah' ? 'selected' : '' }}>

                        Dana Hibah

                    </option>


                    <option 
                        value="kas"
                        {{ old('sumber_dana', $transaksi->sumber_dana) == 'kas' ? 'selected' : '' }}>

                        Dana Kas

                    </option>

                </select>

            </div>


            <!-- Tanggal dan Nominal -->
            <div class="grid md:grid-cols-2 gap-5 mt-5">


                <div>

                    <label class="font-medium">
                        Tanggal
                    </label>

                    <input 
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', $transaksi->tanggal) }}"
                        class="w-full mt-2 border rounded-xl p-3"
                        required>

                </div>


                <div>

                    <label class="font-medium">
                        Nominal Pengeluaran
                    </label>

                    <input 
                        type="number"
                        name="nominal"
                        value="{{ old('nominal', $transaksi->nominal) }}"
                        min="1"
                        class="w-full mt-2 border rounded-xl p-3"
                        required>

                </div>


            </div>


            <!-- Nama Transaksi -->
            <div class="mt-5">

                <label class="font-medium">
                    Nama Transaksi
                </label>


                <input 
                    type="text"
                    name="nama_transaksi"
                    value="{{ old('nama_transaksi', $transaksi->nama_transaksi) }}"
                    class="w-full mt-2 border rounded-xl p-3"
                    required>

            </div>


            <!-- Keterangan -->
            <div class="mt-5">

                <label class="font-medium">
                    Keterangan
                </label>


                <textarea
                    name="keterangan"
                    rows="4"
                    class="w-full mt-2 border rounded-xl p-3">{{ old('keterangan', $transaksi->keterangan) }}</textarea>

            </div>


            <!-- Bukti Lama -->
            @if($transaksi->gambar)

            <div class="mt-5">

                <label class="font-medium">
                    Bukti Transaksi Saat Ini
                </label>


                <div class="mt-2">

                    <img 
                        src="{{ asset('storage/' . $transaksi->gambar) }}"
                        class="w-40 rounded-xl border">

                </div>

            </div>

            @endif


            <!-- Upload Baru -->
            <div class="mt-5">

                <label class="font-medium">
                    Ganti Bukti Transaksi
                </label>


                <input 
                    type="file"
                    name="gambar"
                    class="w-full mt-2 border rounded-xl p-3">


                <p class="text-sm text-gray-500 mt-2">
                    Kosongkan jika tidak ingin mengganti gambar.
                </p>

            </div>


            <!-- Tombol -->
            <div class="mt-8 flex justify-end gap-3">


                <a 
                    href="{{ route('petugas-pengeluaran.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

                    Kembali

                </a>


                <button
                    type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-xl">

                    Update Data

                </button>


            </div>


        </form>

    </div>

</div>

@endsection