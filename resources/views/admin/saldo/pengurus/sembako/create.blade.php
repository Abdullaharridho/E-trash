@extends('sideadmin')

@section('title','Ajukan Penukaran Sembako')
@section('header','Ajukan Penukaran Sembako')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-3xl shadow p-8">

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-slate-800">
                Ajukan Penukaran Sembako
            </h1>

            <p class="text-slate-500 mt-2">
                Pilih beberapa sembako yang ingin ditukarkan menggunakan saldo Anda.
            </p>

        </div>

        <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">

            <div class="text-sm text-slate-600">
                Saldo Anda
            </div>

            <div class="text-3xl font-bold text-green-600">
                Rp {{ number_format($totalSaldo,0,',','.') }}
            </div>

        </div>

        @if(session('error'))

        <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-4 mb-6">

            {{ session('error') }}

        </div>

        @endif

        @if($errors->any())

        <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-4 mb-6">

            <ul>

                @foreach($errors->all() as $error)

                <li>• {{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif

        <form
            action="{{ route('saldo_pengurus.sembako.store') }}"
            method="POST">

            @csrf

            <div id="items-container">

                <div class="item bg-slate-50 border rounded-2xl p-6 mb-6">

                    <div class="flex justify-between items-center mb-5">

                        <h3 class="text-lg font-bold text-slate-700">

                            Item
                            <span class="nomor-item">
                                1
                            </span>

                        </h3>

                        <button
                            type="button"
                            class="hapus-item hidden bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">

                            <i class="fas fa-trash"></i>

                        </button>

                    </div>

                    <div class="grid grid-cols-2 gap-5">

                        <div>

                            <label class="block mb-2 font-medium">

                                Pilih Sembako

                            </label>

                            <select
                                name="items[0][sembako_id]"
                                class="barang w-full border rounded-xl px-4 py-3">

                                <option value="">
                                    -- Pilih Barang --
                                </option>

                                @foreach($sembako as $item)

                                <option
                                    value="{{ $item->id }}"
                                    data-harga="{{ $item->harga }}"
                                    data-volume="{{ $item->volume }}"
                                    data-stok="{{ $item->stok_tersedia }}">

                                    {{ $item->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div>

                            <label class="block mb-2 font-medium">

                                Harga

                            </label>

                            <input
                                type="text"
                                readonly
                                class="harga w-full border rounded-xl px-4 py-3 bg-slate-100">

                        </div>

                        <div>

                            <label class="block mb-2 font-medium">

                                Stok Tersedia

                            </label>

                            <input
                                type="text"
                                readonly
                                class="stok w-full border rounded-xl px-4 py-3 bg-slate-100">

                        </div>

                        <div>

                            <label class="block mb-2 font-medium">

                                Satuan

                            </label>

                            <input
                                type="text"
                                readonly
                                class="volume w-full border rounded-xl px-4 py-3 bg-slate-100">

                        </div>

                    </div>

                    <div class="mt-5">

                        <label class="block mb-2 font-medium">

                            Jumlah

                        </label>

                        <input
                            type="number"
                            min="1"
                            value="1"
                            name="items[0][jumlah]"
                            class="jumlah w-full border rounded-xl px-4 py-3">

                    </div>

                    <div class="mt-5">

                        <label class="block mb-2 font-medium">

                            Subtotal

                        </label>

                        <input
                            type="text"
                            readonly
                            class="subtotal w-full border rounded-xl px-4 py-3 bg-orange-50 font-bold text-orange-600">

                    </div>

                    <div class="mt-5">

                        <label class="block mb-2 font-medium">

                            Catatan

                        </label>

                        <textarea
                            rows="4"
                            name="items[0][catatan]"
                            class="catatan w-full border rounded-xl px-4 py-3">{{ old('items.0.catatan') }}</textarea>

                    </div>

                </div>
                                <div class="flex justify-between items-center mb-6">

                    <button
                        type="button"
                        id="tambah-item"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

                        <i class="fas fa-plus mr-2"></i>

                        Tambah Item

                    </button>

                </div>

            </div>

            <div class="bg-orange-50 border border-orange-200 rounded-2xl p-5">

                <div class="text-sm text-slate-600">

                    Total Penukaran

                </div>

                <div
                    id="grand-total"
                    class="text-3xl font-bold text-orange-600 mt-2">

                    Rp 0

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a
                    href="{{ route('saldo_pengurus.sembako') }}"
                    class="bg-slate-300 hover:bg-slate-400 px-5 py-3 rounded-xl">

                    Kembali

                </a>

                <button
                    type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-paper-plane mr-2"></i>

                    Ajukan Penukaran

                </button>

            </div>

        </form>

    </div>

</div>

<template id="item-template">

    <div class="item bg-slate-50 border rounded-2xl p-6 mb-6">

        <div class="flex justify-between items-center mb-5">

            <h3 class="text-lg font-bold text-slate-700">

                Item
                <span class="nomor-item"></span>

            </h3>

            <button
                type="button"
                class="hapus-item bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">

                <i class="fas fa-trash"></i>

            </button>

        </div>

        <div class="grid grid-cols-2 gap-5">

            <div>

                <label class="block mb-2 font-medium">

                    Pilih Sembako

                </label>

                <select
                    class="barang w-full border rounded-xl px-4 py-3">

                    <option value="">
                        -- Pilih Barang --
                    </option>

                    @foreach($sembako as $item)

                    <option
                        value="{{ $item->id }}"
                        data-harga="{{ $item->harga }}"
                        data-volume="{{ $item->volume }}"
                        data-stok="{{ $item->stok_tersedia }}">

                        {{ $item->nama }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="block mb-2 font-medium">

                    Harga

                </label>

                <input
                    type="text"
                    readonly
                    class="harga w-full border rounded-xl px-4 py-3 bg-slate-100">

            </div>

            <div>

                <label class="block mb-2 font-medium">

                    Stok Tersedia

                </label>

                <input
                    type="text"
                    readonly
                    class="stok w-full border rounded-xl px-4 py-3 bg-slate-100">

            </div>

            <div>

                <label class="block mb-2 font-medium">

                    Satuan

                </label>

                <input
                    type="text"
                    readonly
                    class="volume w-full border rounded-xl px-4 py-3 bg-slate-100">

            </div>

        </div>

        <div class="mt-5">

            <label class="block mb-2 font-medium">

                Jumlah

            </label>

            <input
                type="number"
                min="1"
                value="1"
                class="jumlah w-full border rounded-xl px-4 py-3">

        </div>

        <div class="mt-5">

            <label class="block mb-2 font-medium">

                Subtotal

            </label>

            <input
                type="text"
                readonly
                class="subtotal w-full border rounded-xl px-4 py-3 bg-orange-50 font-bold text-orange-600">

        </div>

        <div class="mt-5">

            <label class="block mb-2 font-medium">

                Catatan

            </label>

            <textarea
                rows="4"
                class="catatan w-full border rounded-xl px-4 py-3"></textarea>

        </div>

    </div>

</template>

<script>
    const container = document.getElementById('items-container');
const template = document.getElementById('item-template');
const btnTambah = document.getElementById('tambah-item');
const grandTotal = document.getElementById('grand-total');

function formatRupiah(angka)
{
    return 'Rp ' + angka.toLocaleString('id-ID');
}

function updateItem(item)
{
    const barang = item.querySelector('.barang');
    const harga = item.querySelector('.harga');
    const stok = item.querySelector('.stok');
    const volume = item.querySelector('.volume');
    const jumlah = item.querySelector('.jumlah');
    const subtotal = item.querySelector('.subtotal');

    const option = barang.options[barang.selectedIndex];

    const h = parseFloat(option?.dataset?.harga || 0);
    const s = option?.dataset?.stok || 0;
    const v = option?.dataset?.volume || '';

    harga.value = formatRupiah(h);
    stok.value = s + ' ' + v;
    volume.value = v;

    const total = h * (parseInt(jumlah.value) || 0);

    subtotal.value = formatRupiah(total);

    hitungGrandTotal();
}

function hitungGrandTotal()
{
    let total = 0;

    document.querySelectorAll('.item').forEach(function(item){

        const barang = item.querySelector('.barang');
        const jumlah = item.querySelector('.jumlah');

        const option = barang.options[barang.selectedIndex];

        const harga = parseFloat(option?.dataset?.harga || 0);

        total += harga * (parseInt(jumlah.value) || 0);

    });

    grandTotal.innerHTML = formatRupiah(total);
}

function refreshIndex()
{
    document.querySelectorAll('#items-container .item').forEach(function(item,index){

        item.querySelector('.nomor-item').innerText = index + 1;

        item.querySelector('.barang')
            .setAttribute(
                'name',
                `items[${index}][sembako_id]`
            );

        item.querySelector('.jumlah')
            .setAttribute(
                'name',
                `items[${index}][jumlah]`
            );

        item.querySelector('.catatan')
            .setAttribute(
                'name',
                `items[${index}][catatan]`
            );

        const btnHapus = item.querySelector('.hapus-item');

        if(index === 0 && container.children.length === 1)
        {
            btnHapus.classList.add('hidden');
        }
        else
        {
            btnHapus.classList.remove('hidden');
        }

    });
}
function pasangEvent(item)
{
    item.querySelector('.barang')
        .addEventListener('change', function () {

            updateItem(item);

        });

    item.querySelector('.jumlah')
        .addEventListener('input', function () {

            updateItem(item);

        });

    item.querySelector('.hapus-item')
        .addEventListener('click', function () {

            item.remove();

            refreshIndex();

            hitungGrandTotal();

        });

    updateItem(item);
}

document
    .querySelectorAll('#items-container .item')
    .forEach(function (item) {

        pasangEvent(item);

    });

btnTambah.addEventListener('click', function () {

    const clone = template.content.cloneNode(true);

    container.appendChild(clone);

    const itemBaru = container.lastElementChild;

    pasangEvent(itemBaru);

    refreshIndex();

});

refreshIndex();

hitungGrandTotal();

</script>

@endsection