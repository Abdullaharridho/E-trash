@extends('sideadmin')

@section('title','Edit Iuran')
@section('header','Edit Iuran')

@section('konten')

<div class="bg-white rounded-2xl shadow p-6">

    <form
        action="{{ route('iuran.update',$iuran->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-5">

            <div>

                <label class="block mb-2 font-medium">
                    Nama Iuran
                </label>

                <input
                    type="text"
                    name="nama_iuran"
                    value="{{ $iuran->nama_iuran }}"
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
                    value="{{ $iuran->nominal }}"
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
                    value="{{ $iuran->tanggal_mulai }}"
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
                    value="{{ $iuran->tanggal_jatuh_tempo }}"
                    class="w-full border rounded-xl p-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-xl p-3">

                    <option value="aktif"
                        {{ $iuran->status == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="selesai"
                        {{ $iuran->status == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                </select>

            </div>

        </div>

        <div class="mt-5">

            <label class="block mb-2 font-medium">
                Keterangan
            </label>

            <textarea
                name="keterangan"
                rows="4"
                class="w-full border rounded-xl p-3">{{ $iuran->keterangan }}</textarea>

        </div>

        <div class="flex justify-end gap-3 mt-6">

            <a href="{{ route('iuran.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">

                Kembali

            </a>

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                Update

            </button>

        </div>

    </form>

</div>

@endsection