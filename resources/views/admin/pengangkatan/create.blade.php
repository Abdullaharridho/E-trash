@extends('sideadmin')

@section('title', 'Pengangkatan Warga')
@section('header', 'Form Pengangkatan')

@section('konten')

<div class="max-w-3xl mx-auto">


    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-3xl p-6 text-white shadow-lg">

        <h1 class="text-3xl font-bold">
            Form Pengangkatan
        </h1>

        <p class="mt-2 text-green-100">
            Ubah status warga menjadi petugas atau pengurus.
        </p>

    </div>


    <!-- Card Form -->
    <div class="bg-white rounded-3xl shadow-lg p-8 mt-6">


        <!-- Error -->
        @if ($errors->any())

        <div class="mb-5 bg-red-100 text-red-700 p-4 rounded-xl">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif


        <!-- Data warga -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

            <div>
                <label class="font-semibold text-gray-700">
                    Nama Warga
                </label>

                <input type="text"
                       value="{{ $warga->nama }}"
                       readonly
                       class="w-full mt-2 p-3 rounded-xl border bg-gray-100">
            </div>


            <div>

                <label class="font-semibold text-gray-700">
                    NIK
                </label>

                <input type="text"
                       value="{{ $warga->nik }}"
                       readonly
                       class="w-full mt-2 p-3 rounded-xl border bg-gray-100">

            </div>

        </div>



        <!-- Form -->
        <form action="{{ route('pengangkatan.store', $warga->id) }}"
              method="POST">

            @csrf


            <!-- Role -->
            <div class="mb-5">

                <label class="font-semibold text-gray-700">
                    Pilih Role Baru
                </label>


                <select name="role"
                        class="w-full mt-2 p-3 rounded-xl border focus:ring-2 focus:ring-green-500">

                    <option value="">
                        -- Pilih Role --
                    </option>

                    <option value="petugas"
                        {{ old('role') == 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>

                    <option value="pengurus"
                        {{ old('role') == 'pengurus' ? 'selected' : '' }}>
                        Pengurus
                    </option>

                </select>

            </div>


            <!-- Jabatan -->
            <div class="mb-8">

                <label class="font-semibold text-gray-700">
                    Pilih Jabatan
                </label>

@php
    $ketuaSudahAda = \App\Models\User::whereHas('jabatan', function ($q) {
        $q->where('nama_jabatan', 'Ketua');
    })->exists();
@endphp


<select name="jabatan_id"
        class="w-full mt-2 p-3 rounded-xl border focus:ring-2 focus:ring-green-500">

    <option value="">
        -- Pilih Jabatan --
    </option>

    @foreach($jabatan as $item)

        
        @if($item->nama_jabatan !== 'Super Admin')

            
            @if($item->nama_jabatan === 'Ketua')

                @if(!$ketuaSudahAda)
                    <option value="{{ $item->id }}"
                        {{ old('jabatan_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_jabatan }}
                    </option>
                @endif

            @else

                <option value="{{ $item->id }}"
                    {{ old('jabatan_id') == $item->id ? 'selected' : '' }}>
                    {{ $item->nama_jabatan }}
                </option>

            @endif

        @endif

    @endforeach

</select>

            </div>


            <!-- Tombol -->
            <div class="flex justify-end gap-3">


                <a href="{{ route('pengangkatan.index') }}"
                   class="px-5 py-3 rounded-xl bg-gray-500 hover:bg-gray-600 text-white">

                    Kembali

                </a>


                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white shadow">

                    Simpan Pengangkatan

                </button>


            </div>


        </form>


    </div>


</div>

@endsection