@extends('sideadmin')

@section('title','Edit Pemasukan')
@section('header','Edit Pemasukan')

@section('konten')

<div class="max-w-2xl mx-auto">

    <!-- CARD -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl
                border border-slate-100 dark:border-slate-700 p-6
                animate-fade-in transition-all duration-300">

        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-800 dark:text-white">
                Edit Pemasukan
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-300">
                Perbarui data pemasukan
            </p>
        </div>

        <form action="{{ route('pemasukan.update',$data->id) }}" method="POST" enctype="multipart/form-data"
              class="space-y-4">

            @csrf
            @method('PUT')

            <!-- NAMA -->
            <div>
                <label class="text-sm text-slate-600 dark:text-slate-300">Nama</label>
                <input type="text" name="nama"
                       value="{{ $data->nama }}"
                       class="w-full mt-1 p-3 rounded-xl border border-slate-200 dark:border-slate-600
                              bg-white dark:bg-slate-900 text-slate-800 dark:text-white
                              focus:ring-2 focus:ring-yellow-500 outline-none transition"
                       required>
            </div>

            <!-- NOMINAL -->
            <div>
                <label class="text-sm text-slate-600 dark:text-slate-300">Nominal</label>
                <input type="number" name="nominal"
                       value="{{ $data->nominal }}"
                       class="w-full mt-1 p-3 rounded-xl border border-slate-200 dark:border-slate-600
                              bg-white dark:bg-slate-900 text-slate-800 dark:text-white
                              focus:ring-2 focus:ring-yellow-500 outline-none transition"
                       required>
            </div>

            <!-- PENGURUS -->
            

            <!-- KETERANGAN -->
            <div>
                <label class="text-sm text-slate-600 dark:text-slate-300">Keterangan</label>
                <textarea name="keterangan" rows="3"
                          class="w-full mt-1 p-3 rounded-xl border border-slate-200 dark:border-slate-600
                                 bg-white dark:bg-slate-900 text-slate-800 dark:text-white
                                 focus:ring-2 focus:ring-yellow-500 outline-none transition"
                          placeholder="Opsional...">{{ $data->keterangan }}</textarea>
            </div>

            <!-- GAMBAR LAMA -->
            <div>
                <label class="text-sm text-slate-600 dark:text-slate-300">Gambar Saat Ini</label>

                <div class="mt-2">
                    @if($data->gambar)
                        <img src="{{ asset('storage/'.$data->gambar) }}"
                             class="w-24 h-24 object-cover rounded-xl shadow-md hover:scale-105 transition">
                    @else
                        <p class="text-slate-400">Tidak ada gambar</p>
                    @endif
                </div>
            </div>

            <!-- UPLOAD BARU -->
            <div>
                <label class="text-sm text-slate-600 dark:text-slate-300">Ganti Gambar (opsional)</label>

                <input type="file" name="gambar"
                       class="w-full mt-1 p-3 rounded-xl border border-slate-200 dark:border-slate-600
                              bg-white dark:bg-slate-900 text-slate-800 dark:text-white
                              file:mr-4 file:py-2 file:px-4 file:rounded-lg
                              file:border-0 file:bg-yellow-500 file:text-white
                              hover:file:bg-yellow-600 transition">
            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-yellow-500 hover:bg-yellow-600
                           text-white font-semibold shadow-lg
                           transition-all duration-300 hover:scale-[1.02]">

                <i class="fas fa-pen mr-2"></i>
                Update Pemasukan

            </button>

        </form>

    </div>

</div>

@endsection