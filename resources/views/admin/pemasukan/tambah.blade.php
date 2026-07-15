@extends('sideadmin')

@section('title','Tambah Pemasukan')
@section('header','Tambah Pemasukan')

@section('konten')

<div class="max-w-2xl mx-auto">

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-xl
                border border-slate-100 p-6
                animate-fade-in transition-all duration-300">

        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-800">
                Tambah Pemasukan
            </h1>
            <p class="text-sm text-slate-500">
                Masukkan data pemasukan baru ke sistem
            </p>
        </div>

        <form action="{{ route('pemasukan.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">

            @csrf

            <!-- NAMA -->
            <div>
                <label class="text-sm text-slate-600">
                    Nama
                </label>

                <input type="text"
                       name="nama"
                       class="w-full mt-1 p-3 rounded-xl border border-slate-200
                              bg-white text-slate-800
                              focus:ring-2 focus:ring-green-500 outline-none transition"
                       placeholder="Contoh: Hasil penjualan sampah"
                       required>
            </div>

            <!-- NOMINAL -->
            <div>
                <label class="text-sm text-slate-600">
                    Nominal
                </label>

                <input type="number"
                       name="nominal"
                       class="w-full mt-1 p-3 rounded-xl border border-slate-200
                              bg-white text-slate-800
                              focus:ring-2 focus:ring-green-500 outline-none transition"
                       placeholder="100000"
                       required>
            </div>

            <!-- KETERANGAN -->
            <div>
                <label class="text-sm text-slate-600">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          rows="3"
                          class="w-full mt-1 p-3 rounded-xl border border-slate-200
                                 bg-white text-slate-800
                                 focus:ring-2 focus:ring-green-500 outline-none transition"
                          placeholder="Opsional..."></textarea>
            </div>

            <!-- GAMBAR -->
            <div>
                <label class="text-sm text-slate-600">
                    Gambar Bukti
                </label>

                <input type="file"
                       name="gambar"
                       accept=".jpg,.jpeg,.png,.webp"
                       class="w-full mt-1 p-3 rounded-xl border border-slate-200
                              bg-white text-slate-800
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-lg file:border-0
                              file:bg-green-600 file:text-white
                              hover:file:bg-green-700 transition">
            </div>

            <!-- INFO USER LOGIN -->
            <div class="text-sm text-slate-500">
                <i class="fas fa-user mr-1"></i>
                Akan dicatat sebagai:
                <b>{{ Auth::user()->nama ?? Auth::user()->name }}</b>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-green-600 hover:bg-green-700
                           text-white font-semibold shadow-lg
                           transition-all duration-300 hover:scale-[1.02]">

                <i class="fas fa-save mr-2"></i>
                Simpan Pemasukan

            </button>

        </form>

    </div>

</div>

@endsection