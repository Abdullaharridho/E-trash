@extends('sideadmin')

@section('title','Tambah Iuran')
@section('header','Tambah Iuran')

@section('konten')

<div class="bg-white rounded-2xl shadow p-6">

    <form
        action="{{ route('iuran.simpan') }}"
        method="POST">

        @csrf

        <div class="grid md:grid-cols-2 gap-5">

            <div>

                <label class="block mb-2 font-medium">
                    Nama Iuran
                </label>

                <input
                    type="text"
                    name="nama_iuran"
                    class="w-full border rounded-xl p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Nominal
                </label>

                <input
                    type="number"
                    name="nominal"
                    class="w-full border rounded-xl p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    name="tanggal_mulai"
                    class="w-full border rounded-xl p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Tanggal Jatuh Tempo
                </label>

                <input
                    type="date"
                    name="tanggal_jatuh_tempo"
                    class="w-full border rounded-xl p-3"
                    required>

            </div>

        </div>

        <div class="mt-5">

            <label class="block mb-2 font-medium">
                Keterangan
            </label>

            <textarea
                name="keterangan"
                rows="4"
                class="w-full border rounded-xl p-3"></textarea>

        </div>

        <div class="flex justify-end gap-3 mt-6">

            <a href="{{ route('iuran.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">

                Kembali

            </a>

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                Simpan

            </button>

        </div>

    </form>

</div>

@endsection