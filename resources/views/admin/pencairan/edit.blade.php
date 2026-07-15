@extends('sideadmin')

@section('title','Edit Pencairan')
@section('header','Edit Pencairan')

@section('konten')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="bg-white rounded-3xl shadow p-6">

        <div class="flex justify-between items-center">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">

                    Edit Pencairan

                </h1>

                <p class="text-slate-500 mt-2">

                    Perbarui metode pencairan sebelum diverifikasi.

                </p>

            </div>

            <a
                href="{{ route('pencairan.index') }}"
                class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">

                <i class="fas fa-arrow-left mr-2"></i>

                Kembali

            </a>

        </div>

    </div>


    {{-- ERROR --}}
    @if($errors->any())

    <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-5">

        <ul class="list-disc pl-5">

            @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif



    {{-- INFO --}}
    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="font-bold text-lg mb-5">

            Informasi Transaksi

        </h2>

        <div class="grid md:grid-cols-2 gap-5">

            <div>

                <p class="text-sm text-gray-500">

                    Nama Warga

                </p>

                <p class="font-semibold">

                    {{ $penjualan->warga->nama }}

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Tanggal

                </p>

                <p class="font-semibold">

                    {{ $penjualan->tanggal_jual->format('d-m-Y') }}

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Pengiriman

                </p>

                <p class="font-semibold capitalize">

                    {{ $penjualan->tipe_pengiriman }}

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Total Harga

                </p>

                <p class="font-bold text-green-600">

                    Rp
                    {{ number_format(
                        $penjualan->total_harga,
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>

        </div>

    </div>



    {{-- FORM --}}
    <div class="bg-white rounded-3xl shadow p-6">

        <form
            action="{{ route('pencairan.update',$penjualan->id) }}"
            method="POST">

            @csrf
            @method('PUT')


            {{-- METODE --}}
            <div class="mb-6">

                <label class="block mb-2 font-semibold">

                    Metode Pencairan

                </label>

                <select
                    name="metode_pencairan"
                    class="w-full border rounded-xl p-3">

                    <option value="">

                        Pilih Metode

                    </option>

                    <option
                        value="cash"
                        {{
                        old(
                        'metode_pencairan',
                        $penjualan->metode_pencairan
                        )
                        =='cash'
                        ? 'selected'
                        : ''
                        }}>

                        Cash

                    </option>

                    <option
                        value="saldo"
                        {{
                        old(
                        'metode_pencairan',
                        $penjualan->metode_pencairan
                        )
                        =='saldo'
                        ? 'selected'
                        : ''
                        }}>

                        Saldo

                    </option>

                    <option
                        value="hibah"
                        {{
                        old(
                        'metode_pencairan',
                        $penjualan->metode_pencairan
                        )
                        =='hibah'
                        ? 'selected'
                        : ''
                        }}>

                        Hibah

                    </option>

                </select>

            </div>



            {{-- STATUS --}}
            <div class="mb-8">

                <label class="block mb-2 font-semibold">

                    Status Pencairan

                </label>

                <select
                    name="status_pencairan"
                    class="w-full border rounded-xl p-3">

                    <option
                        value="pending"
                        {{
                        old(
                        'status_pencairan',
                        $penjualan->status_pencairan
                        )
                        =='pending'
                        ? 'selected'
                        : ''
                        }}>

                        Pending

                    </option>

                    <option
                        value="ditolak"
                        {{
                        old(
                        'status_pencairan',
                        $penjualan->status_pencairan
                        )
                        =='ditolak'
                        ? 'selected'
                        : ''
                        }}>

                        Ditolak

                    </option>

                </select>

            </div>



            {{-- INFO --}}
            <div
                class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-8">

                <div class="font-semibold text-yellow-800 mb-2">

                    Catatan

                </div>

                <p class="text-yellow-700">

                    Data hanya dapat diubah selama status pencairan
                    masih <b>pending</b>.
                    Setelah disetujui maka data akan dikunci.

                </p>

            </div>



            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('pencairan.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

                    Batal

                </a>

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-save mr-2"></i>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection