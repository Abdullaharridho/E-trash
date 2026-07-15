@extends('sidewarga')

@section('title','Ajukan Pencairan')

@section('header','Ajukan Pencairan')

@section('konten')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-3xl shadow p-8">

        <div class="mb-8">

            <h1 class="text-3xl font-bold">

                Ajukan Pencairan Saldo

            </h1>

            <p class="text-gray-500 mt-2">

                Ajukan pencairan dan tunggu verifikasi pengurus.

            </p>

        </div>


        @if($errors->any())

        <div
            class="bg-red-100 text-red-700 rounded-xl p-4 mb-6">

            <ul>

                @foreach($errors->all() as $error)

                <li>

                    • {{ $error }}

                </li>

                @endforeach

            </ul>

        </div>

        @endif



        <div
            class="bg-green-50 rounded-2xl p-6 mb-6">

            <p class="text-gray-500">

                Saldo Tersedia

            </p>

            <h2
                class="text-4xl font-bold text-green-700 mt-2">

                Rp
                {{ number_format(
$totalSaldo,
0,
',',
'.'
) }}

            </h2>

        </div>



        <form
            action="{{ route('saldo.ajukan') }}"
            method="POST">

            @csrf


            <div class="mb-5">

                <label class="block mb-2 font-medium">

                    Nominal Pencairan

                </label>

                <input
                    type="number"
                    name="nominal"
                    min="1000"
                    max="{{ $totalSaldo }}"
                    value="{{ old('nominal') }}"
                    required
                    class="w-full border rounded-xl px-4 py-3">

            </div>



            <div class="mb-5">

                <label class="block mb-2 font-medium">

                    Metode Pencairan

                </label>

                <select
                    name="metode"
                    required
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="">

                        Pilih Metode

                    </option>

                    <option value="cash">

                        Cash
                        (Ambil ke Pengurus)

                    </option>

                    <option value="hibah">

                        Program Hibah

                    </option>

                </select>

            </div>



            <div class="mb-6">

                <label class="block mb-2 font-medium">

                    Catatan

                </label>

                <textarea
                    name="catatan"
                    rows="4"
                    class="w-full border rounded-xl px-4 py-3"
                    placeholder="Opsional..."></textarea>

            </div>



            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('warga.saldo') }}"
                    class="bg-gray-300 px-5 py-3 rounded-xl">

                    Kembali

                </a>


                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-paper-plane mr-2"></i>

                    Ajukan Pencairan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection