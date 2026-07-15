@extends('sideadmin')

@section('title','Tambah Pengeluaran')
@section('header','Tambah Pengeluaran')

@section('konten')

<div
    x-data="transaksiPengeluaran()"
    class="max-w-7xl mx-auto px-4 py-6">

    <form
        action="{{ route('transaksi-perum.simpan') }}"
        method="POST"
        enctype="multipart/form-data"
        @submit="beforeSubmit">

        @csrf

        {{-- HEADER --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

            <div class="px-8 py-6 border-b bg-gradient-to-r from-sky-600 to-blue-700">

                <h2 class="text-2xl font-bold text-white">
                    Tambah Transaksi Pengeluaran
                </h2>

                <p class="text-blue-100 mt-1">
                    Tambahkan beberapa transaksi sekaligus dalam satu tanggal.
                </p>

            </div>

            <div class="p-8">

                {{-- ERROR --}}
                @if ($errors->any())

                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                        <h3 class="font-semibold text-red-700 mb-2">
                            Terjadi Kesalahan
                        </h3>

                        <ul class="list-disc ml-5 text-red-600 space-y-1">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                @if(session('error'))

                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-700">

                        {{ session('error') }}

                    </div>

                @endif

                {{-- INFORMASI --}}
                <div class="grid lg:grid-cols-2 gap-6">

                    {{-- Tanggal --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">

                            Tanggal Transaksi

                            <span class="text-red-500">*</span>

                        </label>

                        <input
                            type="date"
                            x-model="tanggal"
                            class="w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                    </div>

                    {{-- Sumber Dana --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">

                            Sumber Dana

                            <span class="text-red-500">*</span>

                        </label>

                        <select
                            name="sumber_dana"
                            class="w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                            required>

                            <option value="">
                                -- Pilih Sumber Dana --
                            </option>

                            <option
                                value="hibah"
                                {{ old('sumber_dana')=='hibah'?'selected':'' }}>

                                Hibah

                            </option>

                            <option
                                value="kas"
                                {{ old('sumber_dana')=='kas'?'selected':'' }}>

                                Kas

                            </option>

                        </select>

                    </div>

                    {{-- Upload --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">

                            Upload Bukti

                        </label>

                        <input
                            type="file"
                            name="gambar"
                            accept=".jpg,.jpeg,.png"
                            class="block w-full rounded-xl border border-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-white hover:file:bg-blue-700">

                        <p class="text-xs text-slate-500 mt-2">

                            Format JPG, JPEG atau PNG

                        </p>

                    </div>

                    {{-- Keterangan --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">

                            Keterangan

                        </label>

                        <textarea
                            name="keterangan"
                            rows="4"
                            class="w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500">{{ old('keterangan') }}</textarea>

                    </div>

                </div>

            </div>

        </div>

        {{-- TABEL --}}
        <div class="mt-8 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

            <div class="flex items-center justify-between px-8 py-5 border-b">

                <div>

                    <h3 class="font-bold text-lg text-slate-700">

                        Daftar Transaksi

                    </h3>

                    <p class="text-sm text-slate-500">

                        Tambahkan seluruh transaksi pada tanggal yang sama.

                    </p>

                </div>

                <button
                    type="button"
                    @click="tambahBaris()"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4"/>

                    </svg>

                    Tambah Baris

                </button>

            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-slate-100">

                    <tr>

                        <th class="w-16 px-4 py-4 text-center">

                            No

                        </th>

                        <th class="px-4 py-4 text-left">

                            Nama Transaksi

                        </th>

                        <th class="w-72 px-4 py-4 text-left">

                            Nominal

                        </th>

                        <th class="w-32 px-4 py-4 text-center">

                            Aksi

                        </th>

                    </tr>

                    </thead>

                    <tbody>

                    <template
                        x-for="(item,index) in items"
                        :key="index">

                        <tr class="border-t">

                            <td class="text-center font-semibold">

                                <span x-text="index+1"></span>

                            </td>

                            <td class="p-3">

                                <input
                                    type="text"
                                    x-model="item.nama"
                                    class="w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                                    placeholder="Nama transaksi">

                            </td>

                            <td class="p-3">

                                <input
                                    type="number"
                                    min="1"
                                    x-model.number="item.nominal"
                                    class="w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                                    placeholder="0">

                            </td>

                            <td class="text-center">

                                <button
                                    type="button"
                                    @click="hapusBaris(index)"
                                    class="rounded-xl bg-red-500 px-4 py-2 text-white hover:bg-red-600">

                                    Hapus

                                </button>

                            </td>

                        </tr>

                    </template>

                    </tbody>

                </table>

            </div>

            <div class="border-t bg-slate-50 px-8 py-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <p class="text-slate-500">

                        Total Transaksi

                    </p>

                    <h2
                        class="text-3xl font-bold text-green-600"
                        x-text="formatRupiah(totalNominal())">

                    </h2>

                </div>

                <div class="flex gap-3">

                    <a
                        href="{{ route('transaksi-perum.index') }}"
                        class="rounded-xl border border-slate-300 px-6 py-3 hover:bg-slate-100">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700">

                        Simpan Semua

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
<script>
document.addEventListener('alpine:init', () => {

    Alpine.data('transaksiPengeluaran', () => ({

        // ===========================
        // DATA
        // ===========================
        tanggal: '{{ old('tanggal_global', date('Y-m-d')) }}',

        items: [
            {
                nama: '',
                nominal: 0
            }
        ],

        // ===========================
        // TAMBAH BARIS
        // ===========================
        tambahBaris() {

            this.items.push({
                nama: '',
                nominal: 0
            });

        },

        // ===========================
        // HAPUS BARIS
        // ===========================
        hapusBaris(index) {

            if (this.items.length === 1) {

                alert('Minimal harus ada satu transaksi.');

                return;

            }

            this.items.splice(index, 1);

        },

        // ===========================
        // HITUNG TOTAL
        // ===========================
        totalNominal() {

            return this.items.reduce((total, item) => {

                return total + (Number(item.nominal) || 0);

            }, 0);

        },

        // ===========================
        // FORMAT RUPIAH
        // ===========================
        formatRupiah(angka) {

            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);

        },

        // ===========================
        // SUBMIT
        // ===========================
        beforeSubmit(e) {

            // hapus hidden input lama
            document.querySelectorAll('.hidden-generated').forEach(el => {
                el.remove();
            });

            const form = e.target;

            this.items.forEach(item => {

                // tanggal[]
                let tanggal = document.createElement('input');
                tanggal.type = 'hidden';
                tanggal.name = 'tanggal[]';
                tanggal.value = this.tanggal;
                tanggal.classList.add('hidden-generated');
                form.appendChild(tanggal);

                // nama_transaksi[]
                let nama = document.createElement('input');
                nama.type = 'hidden';
                nama.name = 'nama_transaksi[]';
                nama.value = item.nama;
                nama.classList.add('hidden-generated');
                form.appendChild(nama);

                // nominal[]
                let nominal = document.createElement('input');
                nominal.type = 'hidden';
                nominal.name = 'nominal[]';
                nominal.value = item.nominal;
                nominal.classList.add('hidden-generated');
                form.appendChild(nominal);

            });

        }

    }));

});
</script>