@extends('sideadmin')

@section('title','Edit Pengeluaran')
@section('header','Edit Pengeluaran')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-2xl shadow p-8">

        <h2 class="text-2xl font-bold text-slate-700 mb-2">
            Edit Transaksi Pengeluaran
        </h2>

        <p class="text-sm text-slate-500 mb-6">
            Silakan ubah data transaksi sesuai kebutuhan.
        </p>

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div class="mb-5 bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transaksi-perum.update', $transaksi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-5">

                <!-- Tanggal -->
                <div>
                    <label class="block mb-2 font-medium">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', $transaksi->tanggal) }}"
                        class="w-full border rounded-xl p-3">
                </div>

                <!-- Nominal -->
                <div>
                    <label class="block mb-2 font-medium">
                        Nominal (Rp)
                    </label>

                    <input
                        type="number"
                        name="nominal"
                        min="1"
                        value="{{ old('nominal', $transaksi->nominal) }}"
                        class="w-full border rounded-xl p-3">
                </div>

            </div>

            <!-- Nama Transaksi -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">
                    Nama Transaksi
                </label>

                <input
                    type="text"
                    name="nama_transaksi"
                    value="{{ old('nama_transaksi', $transaksi->nama_transaksi) }}"
                    class="w-full border rounded-xl p-3">
            </div>

            <!-- Sumber Dana -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">
                    Sumber Dana
                </label>

                <select
                    name="sumber_dana"
                    class="w-full border rounded-xl p-3">

                    <option value="hibah"
                        {{ old('sumber_dana', $transaksi->sumber_dana) == 'hibah' ? 'selected' : '' }}>
                        Hibah
                    </option>

                    <option value="kas"
                        {{ old('sumber_dana', $transaksi->sumber_dana) == 'kas' ? 'selected' : '' }}>
                        Kas
                    </option>

                </select>
            </div>

            <!-- Upload Bukti -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">
                    Bukti Transaksi
                </label>

                <input
                    type="file"
                    name="gambar"
                    class="w-full border rounded-xl p-3">

                <p class="text-xs text-gray-500 mt-2">
                    Kosongkan jika tidak ingin mengganti bukti transaksi.
                </p>

                @if($transaksi->gambar)
                    <div class="mt-4">
                        <p class="text-sm text-gray-500 mb-2">
                            Bukti saat ini
                        </p>

                        <img
                            src="{{ asset('storage/'.$transaksi->gambar) }}"
                            class="w-48 rounded-xl border shadow">
                    </div>
                @endif
            </div>

            <!-- Keterangan -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    rows="4"
                    class="w-full border rounded-xl p-3">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
            </div>

            <!-- Tombol -->
            <div class="mt-8 flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                    Update Data

                </button>

                <a
                    href="{{ route('transaksi-perum.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-xl">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection