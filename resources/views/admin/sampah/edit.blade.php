@extends('sideadmin')

@section('title','Edit Sampah')
@section('header','Edit Sampah')

@section('konten')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold">
                Edit Sampah
            </h1>

        </div>

        <form
            action="{{ route('sampah.update',$sampah->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 space-y-5">

            @csrf
            @method('PUT')

            <div>

                <label>Nama Sampah</label>

                <input
                    type="text"
                    name="nama_sampah"
                    value="{{ old('nama_sampah',$sampah->nama_sampah) }}"
                    class="w-full mt-2 border rounded-xl p-3">

            </div>

            <div>

                <label>Harga Per Kg</label>

                <input
                    type="number"
                    name="harga_per_kg"
                    value="{{ old('harga_per_kg',$sampah->harga_per_kg) }}"
                    class="w-full mt-2 border rounded-xl p-3">

            </div>

            <div>

                <label>Gambar Saat Ini</label>

                <img
                    src="{{ asset('storage/sampah/'.$sampah->gambar) }}"
                    class="w-40 h-40 object-cover rounded-xl mt-2">

            </div>

            <div>

                <label>Ganti Gambar</label>

                <input
                    type="file"
                    name="gambar"
                    class="w-full mt-2 border rounded-xl p-3">

            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('sampah.index') }}"
                    class="px-5 py-3 bg-gray-200 rounded-xl">

                    Kembali

                </a>

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-floppy-disk mr-2"></i>
                    Update

                </button>

            </div>

        </form>

    </div>

</div>

@endsection