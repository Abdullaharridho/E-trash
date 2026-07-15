@extends('sidepetugas')

@section('title', 'Edit Penjualan Sampah')
@section('header', 'Edit Penjualan Sampah')

@section('konten')

<div class="bg-white rounded-2xl shadow p-6">

    <h1 class="text-2xl font-bold mb-6">
        Edit Pengajuan Penjualan Sampah
    </h1>


    {{-- Error Validasi --}}
    @if ($errors->any())

        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form action="{{ route('petugas.penjualan.update', $penjualan->id) }}"
          method="POST">

        @csrf
        @method('PUT')


        {{-- Tanggal Penjualan --}}
        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Tanggal Penjualan
            </label>

            <input type="date"
                   name="tanggal_jual"
                   value="{{ old('tanggal_jual', $penjualan->tanggal_jual->format('Y-m-d')) }}"
                   class="w-full border rounded-lg p-3"
                   required>

        </div>


        {{-- Metode Pencairan --}}
        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Metode Pencairan
            </label>

            <select name="metode_pencairan"
                    class="w-full border rounded-lg p-3"
                    required>

                <option value="">
                    -- Pilih Metode Pencairan --
                </option>


                <option value="cash"
                    {{ old('metode_pencairan', $penjualan->metode_pencairan) == 'cash' ? 'selected' : '' }}>
                    Cash
                </option>


                <option value="saldo"
                    {{ old('metode_pencairan', $penjualan->metode_pencairan) == 'saldo' ? 'selected' : '' }}>
                    Saldo
                </option>


                <option value="hibah"
                    {{ old('metode_pencairan', $penjualan->metode_pencairan) == 'hibah' ? 'selected' : '' }}>
                    Hibah
                </option>

            </select>

        </div>


        {{-- Data Sampah --}}
        <div>

            <div class="flex justify-between items-center mb-3">

                <label class="font-semibold">
                    Data Sampah
                </label>


                <button type="button"
                        onclick="tambahBaris()"
                        class="bg-green-600 text-white px-3 py-2 rounded-lg">

                    + Tambah Sampah

                </button>

            </div>


            <div id="daftar-sampah">


                @foreach ($penjualan->detail as $detail)

                    <div class="baris-sampah grid grid-cols-12 gap-3 mb-3">


                        {{-- Jenis Sampah --}}
                        <div class="col-span-6">

                            <select name="sampah_id[]"
                                    class="w-full border rounded-lg p-3"
                                    required>

                                <option value="">
                                    Pilih Sampah
                                </option>


                                @foreach ($sampah as $item)

                                    <option value="{{ $item->id }}"
                                        {{ $detail->sampah_id == $item->id ? 'selected' : '' }}>

                                        {{ $item->nama_sampah }}
                                        -
                                        Rp {{ number_format($item->harga_per_kg,0,',','.') }}/Kg

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Berat --}}
                        <div class="col-span-4">

                            <input type="number"
                                   name="berat[]"
                                   step="0.01"
                                   min="0.1"
                                   value="{{ $detail->berat }}"
                                   class="w-full border rounded-lg p-3"
                                   required>

                        </div>


                        {{-- Tombol Hapus --}}
                        <div class="col-span-2">

                            <button type="button"
                                    onclick="hapusBaris(this)"
                                    class="w-full bg-red-600 text-white rounded-lg p-3">

                                Hapus

                            </button>

                        </div>


                    </div>

                @endforeach


            </div>


        </div>


        {{-- Tombol --}}
        <div class="mt-6 flex gap-3">


            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

                Simpan Perubahan

            </button>


            <a href="{{ route('petugas.penjualan.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

                Kembali

            </a>


        </div>


    </form>


</div>


<script>

    function tambahBaris()
    {

        let container =
            document.getElementById('daftar-sampah');


        let pertama =
            container.querySelector('.baris-sampah');


        let baru =
            pertama.cloneNode(true);


        // kosongkan pilihan sampah
        baru.querySelector('select').value = '';


        // kosongkan berat
        baru.querySelector('input').value = '';


        container.appendChild(baru);

    }


    function hapusBaris(button)
    {

        let container =
            document.getElementById('daftar-sampah');


        if(container.children.length === 1)
        {

            alert(
                'Minimal harus ada satu jenis sampah!'
            );

            return;

        }


        button
            .closest('.baris-sampah')
            .remove();

    }

</script>


@endsection