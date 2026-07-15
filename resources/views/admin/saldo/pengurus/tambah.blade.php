@extends('sideadmin')

@section('title', 'Ajukan Pencairan Saldo')
@section('header', 'Ajukan Pencairan Saldo')

@section('konten')

<div class="min-h-screen bg-slate-50 p-6">

    <!-- Header -->
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-slate-800">

            Ajukan Pencairan Saldo

        </h1>

        <p class="text-slate-500 mt-2">

            Ajukan pencairan saldo hasil penjualan sampah yang telah Anda peroleh.

        </p>

    </div>


    <!-- Alert -->
    @if(session('error'))

        <div class="mb-6 rounded-xl border border-red-300 bg-red-100 px-4 py-3 text-red-700">

            {{ session('error') }}

        </div>

    @endif


    @if($errors->any())

        <div class="mb-6 rounded-xl border border-red-300 bg-red-100 px-4 py-3">

            <ul class="list-disc list-inside text-red-700">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <!-- Card Saldo -->
    <div
        class="
            bg-gradient-to-r
            from-emerald-600
            to-emerald-800
            rounded-3xl
            shadow-lg
            p-8
            text-white
            mb-8">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-emerald-100">

                    Saldo Saat Ini

                </p>

                <h2 class="text-4xl font-bold mt-2">

                    Rp {{ number_format($totalSaldo,0,',','.') }}

                </h2>

                <p class="mt-3 text-emerald-100">

                    Pastikan nominal pencairan tidak melebihi saldo yang tersedia.

                </p>

            </div>

            <div class="hidden md:flex">

                <div
                    class="
                        w-24
                        h-24
                        rounded-full
                        bg-white/20
                        flex
                        items-center
                        justify-center
                        text-5xl">

                    💰

                </div>

            </div>

        </div>

    </div>


    <!-- Form -->
    <div class="bg-white rounded-3xl shadow p-8">

        <form
            action="{{ route('saldo_pengurus.ajukanPencairan') }}"
            method="POST">

            @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nominal -->
                <div>

                    <label
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Nominal Pencairan

                    </label>

                    <input
                        type="number"
                        name="nominal"
                        min="1000"
                        max="{{ $totalSaldo }}"
                        value="{{ old('nominal') }}"
                        placeholder="Masukkan nominal pencairan"
                        class="
                            w-full
                            rounded-xl
                            border
                            border-slate-300
                            px-4
                            py-3
                            focus:border-emerald-500
                            focus:ring
                            focus:ring-emerald-200"
                        required>

                    <p class="mt-2 text-sm text-slate-500">

                        Minimal pencairan Rp1.000

                    </p>

                </div>


                <!-- Metode -->
                <div>

                    <label
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Metode Pencairan

                    </label>

                    <select
                        name="metode"
                        required
                        class="
                            w-full
                            rounded-xl
                            border
                            border-slate-300
                            px-4
                            py-3
                            focus:border-emerald-500
                            focus:ring
                            focus:ring-emerald-200">

                        <option value="">

                            -- Pilih Metode --

                        </option>

                        <option
                            value="cash"
                            {{ old('metode') == 'cash' ? 'selected' : '' }}>

                            Cash (Tunai)

                        </option>

                        <option
                            value="hibah"
                            {{ old('metode') == 'hibah' ? 'selected' : '' }}>

                            Hibah

                        </option>

                    </select>

                </div>

            </div>


            <!-- Catatan -->
            <div class="mt-6">

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2">

                    Catatan (Opsional)

                </label>

                <textarea
                    name="catatan"
                    rows="4"
                    maxlength="500"
                    placeholder="Tambahkan catatan jika diperlukan..."
                    class="
                        w-full
                        rounded-xl
                        border
                        border-slate-300
                        px-4
                        py-3
                        focus:border-emerald-500
                        focus:ring
                        focus:ring-emerald-200">{{ old('catatan') }}</textarea>

                <p class="mt-2 text-sm text-slate-500">

                    Maksimal 500 karakter.

                </p>

            </div>
                        <!-- Tombol -->
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-end">

                <a
                    href="{{ route('saldo_pengurus.index') }}"
                    class="
                        inline-flex
                        items-center
                        justify-center
                        px-6
                        py-3
                        rounded-xl
                        border
                        border-slate-300
                        text-slate-700
                        font-semibold
                        hover:bg-slate-100
                        transition">

                    <i class="fa-solid fa-arrow-left mr-2"></i>

                    Kembali

                </a>


                <button
                    type="submit"
                    class="
                        inline-flex
                        items-center
                        justify-center
                        px-6
                        py-3
                        rounded-xl
                        bg-emerald-600
                        text-white
                        font-semibold
                        hover:bg-emerald-700
                        transition">

                    <i class="fa-solid fa-paper-plane mr-2"></i>

                    Ajukan Pencairan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection