@extends('sideadmin')

@section('title','Tambah Stok')
@section('header','Tambah Stok')

@section('konten')

<div class="max-w-3xl bg-white rounded-2xl shadow p-8">

    {{-- Saldo Kas --}}
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
        <p class="text-sm text-slate-600">Saldo Kas Saat Ini</p>
        <h3 class="text-2xl font-bold text-blue-700">
            Rp {{ number_format($saldoKas, 0, ',', '.') }}
        </h3>
    </div>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Tambah Stok Sembako
        </h2>

        <p class="text-slate-500 mt-1">
            Tambahkan stok baru hasil pembelian sembako.
        </p>
    </div>

    <form action="{{ route('stok.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-2 gap-5">

            {{-- Barang --}}
            <div>

                <label class="block mb-2 font-medium">
                    Barang
                </label>

                <select
                    name="sembako_id"
                    id="barang"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="">-- Pilih Barang --</option>

                    @foreach($sembako as $item)

                        <option
                            value="{{ $item->id }}"
                            data-volume="{{ $item->volume }}"
                            {{ old('sembako_id') == $item->id ? 'selected' : '' }}>

                            {{ $item->nama }}

                        </option>

                    @endforeach

                </select>

                @error('sembako_id')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            {{-- Satuan --}}
            <div>

                <label class="block mb-2 font-medium">
                    Satuan
                </label>

                <input
                    type="text"
                    id="volume"
                    class="w-full border rounded-xl px-4 py-3 bg-slate-100"
                    readonly>

            </div>

            {{-- Jumlah --}}
            <div>

                <label class="block mb-2 font-medium">
                    Jumlah
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="jumlah"
                    id="jumlah"
                    value="{{ old('jumlah') }}"
                    class="w-full border rounded-xl px-4 py-3">

                @error('jumlah')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            {{-- Harga --}}
            <div>

                <label class="block mb-2 font-medium">
                    Harga Beli / Satuan
                </label>

                <input
                    type="number"
                    name="harga_beli"
                    id="harga"
                    value="{{ old('harga_beli') }}"
                    class="w-full border rounded-xl px-4 py-3">

                @error('harga_beli')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

        </div>

        {{-- Upload Resi --}}
        <div class="mt-5">

            <label class="block mb-2 font-medium">
                Foto Resi Pembelian
            </label>

            <input
                type="file"
                name="gambar"
                id="gambar"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full border rounded-xl px-4 py-3">

            @error('gambar')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

            {{-- Preview --}}
            <div class="mt-4">

                <img
                    id="preview"
                    src=""
                    class="hidden w-56 rounded-xl border shadow">

            </div>

        </div>

        {{-- Keterangan --}}
        <div class="mt-5">

            <label class="block mb-2 font-medium">
                Keterangan
            </label>

            <textarea
                name="keterangan"
                rows="3"
                class="w-full border rounded-xl px-4 py-3"
                placeholder="Opsional">{{ old('keterangan') }}</textarea>

        </div>

        {{-- Total --}}
        <div class="mt-5">

            <label class="block mb-2 font-medium">
                Total Pembelian
            </label>

            <input
                type="text"
                id="total"
                class="w-full border rounded-xl px-4 py-3 bg-slate-100"
                readonly>

        </div>

        <div class="flex justify-end gap-3 mt-8">

            <a
                href="{{ route('stok.index') }}"
                class="bg-slate-200 hover:bg-slate-300 px-5 py-3 rounded-xl">

                Batal

            </a>

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                <i class="fas fa-save mr-2"></i>

                Simpan

            </button>

        </div>

    </form>

</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if($errors->any())

<script>

Swal.fire({
    icon:'error',
    title:'Gagal Menyimpan',
    html:`{!! implode('<br>', $errors->all()) !!}`,
    confirmButtonColor:'#dc2626'
});

</script>

@endif

<script>

const barang = document.getElementById('barang');
const volume = document.getElementById('volume');

const jumlah = document.getElementById('jumlah');
const harga = document.getElementById('harga');
const total = document.getElementById('total');

const gambar = document.getElementById('gambar');
const preview = document.getElementById('preview');

function updateVolume(){

    const selected = barang.options[barang.selectedIndex];

    volume.value = selected.dataset.volume ?? '';

}

function hitung(){

    let j = parseFloat(jumlah.value) || 0;

    let h = parseFloat(harga.value) || 0;

    total.value = 'Rp ' + (j * h).toLocaleString('id-ID');

}

barang.addEventListener('change', updateVolume);

jumlah.addEventListener('input', hitung);

harga.addEventListener('input', hitung);

updateVolume();

hitung();

gambar.addEventListener('change', function(){

    const file = this.files[0];

    if(file){

        preview.src = URL.createObjectURL(file);

        preview.classList.remove('hidden');

    }else{

        preview.src = '';

        preview.classList.add('hidden');

    }

});

</script>

@endsection