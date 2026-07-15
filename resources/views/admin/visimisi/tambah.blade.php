@extends('sideadmin')

@section('title', 'Tambah Visi Misi')
@section('header', 'Tambah Visi Misi')

@section('konten')

<div class="max-w-3xl mx-auto">


    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-3xl p-6 text-white shadow-lg">

        <h1 class="text-3xl font-bold">
            Tambah Visi & Misi
        </h1>

        <p class="mt-2 text-green-100">
            Masukkan data visi atau misi baru.
        </p>

    </div>


    <!-- Form -->
    <div class="bg-white rounded-3xl shadow-lg p-8 mt-6">


        @if($errors->any())

        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">

            <ul class="list-disc ml-5">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif


        <form action="{{ route('visimisi.store') }}"
              method="POST">

            @csrf


            <div class="mb-5">

                <label class="font-semibold text-gray-700">
                    Jenis
                </label>

                <select name="jenis"
                    class="w-full mt-2 p-3 border rounded-xl">

                    <option value="">
                        -- Pilih Jenis --
                    </option>

                    <option value="visi"
                        {{ old('jenis') == 'visi' ? 'selected' : '' }}>
                        Visi
                    </option>


                    <option value="misi"
                        {{ old('jenis') == 'misi' ? 'selected' : '' }}>
                        Misi
                    </option>

                </select>

            </div>


            <div class="mb-6">

                <label class="font-semibold text-gray-700">
                    Isi
                </label>

                <textarea name="isi"
                    rows="5"
                    class="w-full mt-2 p-3 border rounded-xl"
                    placeholder="Masukkan isi visi atau misi...">{{ old('isi') }}</textarea>

            </div>


            <div class="flex justify-end gap-3">

                <a href="{{ route('visimisi.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl">

                    Kembali

                </a>


                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

                    Simpan

                </button>


            </div>


        </form>


    </div>


</div>

@endsection