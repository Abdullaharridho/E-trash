@extends('sidewarga')

@section('title','Edit Penjualan')

@section('header','Edit Penjualan')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-3xl shadow-lg p-8">

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-slate-800">
                Edit Pengajuan Penjualan
            </h1>

            <p class="text-slate-500 mt-2">
                Anda dapat mengubah data pengajuan sebelum diproses oleh petugas.
            </p>

        </div>

        @if(session('error'))

            <div class="mb-6 bg-red-100 text-red-700 p-4 rounded-xl">
                {{ session('error') }}
            </div>

        @endif

        @if($errors->any())

            <div class="mb-6 bg-red-100 border border-red-300 text-red-700 rounded-xl p-4">

                <ul class="list-disc list-inside">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            action="{{ route('penjualan.update',$penjualan->id) }}"
            method="POST"

            x-data="{
                tipe_pengiriman:'{{ old('tipe_pengiriman',$penjualan->tipe_pengiriman) }}'
            }">

            @csrf
            @method('PUT')

            {{-- TANGGAL --}}
            <div class="mb-6">

                <label class="font-semibold block mb-2">
                    Tanggal Penjualan
                </label>

                <input
                    type="date"
                    readonly
                    name="tanggal_jual"
                    value="{{ $penjualan->tanggal_jual->format('Y-m-d') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- STATUS --}}
            <div class="mb-6">

                <label class="font-semibold block mb-2">
                    Status Pengambilan
                </label>

                @if($penjualan->status_pengambilan=='pending')

                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">
                        Menunggu Diproses
                    </span>

                @else

                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">
                        Sudah Diproses
                    </span>

                @endif

            </div>

            {{-- METODE PENGIRIMAN --}}
            <div class="mb-6">

                <label class="font-semibold block mb-3">
                    Metode Pengiriman
                </label>

                <div class="grid md:grid-cols-2 gap-4">

                    <label class="border rounded-xl p-5">

                        <input
                            type="radio"
                            name="tipe_pengiriman"
                            value="dijemput"
                            x-model="tipe_pengiriman"
                            {{ $penjualan->status_pengambilan!='pending' ? 'disabled' : '' }}>

                        <span class="ml-2">
                            Dijemput Petugas
                        </span>

                    </label>

                    <label class="border rounded-xl p-5">

                        <input
                            type="radio"
                            name="tipe_pengiriman"
                            value="diantar"
                            x-model="tipe_pengiriman"
                            {{ $penjualan->status_pengambilan!='pending' ? 'disabled' : '' }}>

                        <span class="ml-2">
                            Diantar Sendiri
                        </span>

                    </label>

                </div>

            </div>

            {{-- ALAMAT PENJEMPUTAN --}}
            <div
                class="mb-6"
                x-show="tipe_pengiriman=='dijemput'">

                <label class="font-semibold block mb-2">
                    Alamat Penjemputan
                </label>

                <textarea
                    name="tempat_penjemputan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-3"
                    {{ $penjualan->status_pengambilan!='pending' ? 'readonly' : '' }}>{{ old('tempat_penjemputan',$penjualan->tempat_penjemputan) }}</textarea>

            </div>

            {{-- METODE PENCAIRAN --}}
            <div
                class="mb-8"
                x-show="tipe_pengiriman=='diantar'">

                <label class="font-semibold block mb-2">
                    Metode Pencairan
                </label>

                <select
                    name="metode_pencairan"
                    class="w-full border rounded-xl px-4 py-3"
                    {{ $penjualan->status_pengambilan!='pending' ? 'disabled' : '' }}>

                    <option value="">Pilih Metode</option>

                    <option
                        value="cash"
                        {{ old('metode_pencairan',$penjualan->metode_pencairan)=='cash' ? 'selected' : '' }}>
                        Cash
                    </option>

                    <option
                        value="saldo"
                        {{ old('metode_pencairan',$penjualan->metode_pencairan)=='saldo' ? 'selected' : '' }}>
                        Saldo
                    </option>

                    <option
                        value="hibah"
                        {{ old('metode_pencairan',$penjualan->metode_pencairan)=='hibah' ? 'selected' : '' }}>
                        Hibah
                    </option>

                </select>

            </div>

            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('penjualan.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

                    Kembali

                </a>

                @if($penjualan->status_pengambilan=='pending')

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                        Update Penjualan

                    </button>

                @endif

            </div>

        </form>

    </div>

</div>

@endsection