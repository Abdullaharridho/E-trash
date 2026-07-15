@extends('sideadmin')

@section('title','Tambah Sampah')
@section('header','Tambah Sampah')

@section('konten')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold">
                Tambah Sampah
            </h1>

        </div>

        <form
            action="{{ route('sampah.simpan') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 space-y-5">

            @csrf

            <div>

                <label class="font-medium">
                    Nama Sampah
                </label>

                <input
                    type="text"
                    name="nama_sampah"
                    value="{{ old('nama_sampah') }}"
                    class="w-full mt-2 border rounded-xl p-3 @error('nama_sampah') border-red-500 @enderror">

                @error('nama_sampah')
                <small class="text-red-500">
                    {{ $message }}
                </small>
                @enderror

            </div>

            <div>

                <label class="font-medium">
                    Harga Per Kg
                </label>

                <input
                    type="number"
                    name="harga_per_kg"
                    value="{{ old('harga_per_kg') }}"
                    class="w-full mt-2 border rounded-xl p-3 @error('harga_per_kg') border-red-500 @enderror">

                @error('harga_per_kg')
                <small class="text-red-500">
                    {{ $message }}
                </small>
                @enderror

            </div>

            <div>

                <label class="font-medium">
                    Gambar Sampah
                </label>

                <input
                    type="file"
                    name="gambar"
                    accept="image/*"
                    onchange="previewGambar(event)"
                    class="w-full mt-2 border rounded-xl p-3 @error('gambar') border-red-500 @enderror">


                @error('gambar')
                <small class="text-red-500">
                    {{ $message }}
                </small>
                @enderror


                <!-- Preview Gambar -->
                <div id="previewContainer" class="mt-4 hidden">

                    <p class="text-sm text-gray-500 mb-2">
                        Preview Gambar:
                    </p>

                    <img
                        id="previewImage"
                        class="w-48 h-48 object-cover rounded-xl border shadow">

                </div>

            </div>
            <div class="flex justify-end gap-3">

                <a href="{{ route('sampah.index') }}"
                    class="px-5 py-3 bg-gray-200 rounded-xl">

                    Kembali

                </a>

                <button
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-save mr-2"></i>
                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>
<script>

function previewGambar(event)
{
    const file = event.target.files[0];

    const preview = document.getElementById('previewImage');
    const container = document.getElementById('previewContainer');


    if(file)
    {
        preview.src = URL.createObjectURL(file);
        container.classList.remove('hidden');
    }
    else
    {
        preview.src = "";
        container.classList.add('hidden');
    }
}

</script>
@endsection