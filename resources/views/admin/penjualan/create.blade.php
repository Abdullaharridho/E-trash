@extends('sideadmin')

@section('konten')

<div class="min-h-screen bg-slate-50 p-6"
     x-data="{
        master: {{ Js::from($sampah->map(fn($x) => [
            'id' => $x->id,
            'nama' => $x->nama_sampah,
            'harga' => $x->harga_per_kg
        ])) }},

        detail: {{ Js::from(
            old('detail') ?? [
                [
                    'sampah_id' => '',
                    'berat' => '',
                    'harga_per_kg' => ''
                ]
            ]
        ) }},

        add() {
            this.detail.push({
                sampah_id: '',
                berat: '',
                harga_per_kg: ''
            });
        },

        remove(index) {
            if (this.detail.length > 1) {
                this.detail.splice(index, 1);
            }
        },

        pilih(index) {
            let data = this.master.find(
                x => x.id == this.detail[index].sampah_id
            );

            if (data) {
                this.detail[index].harga_per_kg = Number(data.harga);
            }
        },

        subtotal(item) {
            return Number(item.berat || 0) *
                   Number(item.harga_per_kg || 0);
        },

        total() {
            return this.detail.reduce((sum, item) => {
                return sum + this.subtotal(item);
            }, 0);
        }
     }"
>

<div class="flex justify-between items-center mb-8">

    <div>
        <h1 class="text-3xl font-bold text-slate-800">
            Tambah Penjualan
        </h1>

        <p class="text-slate-500">
            Pengiriman otomatis menggunakan antar sendiri
        </p>
    </div>

    <a href="{{ route('penjualan_pengurus.index') }}"
       class="px-5 py-3 rounded-xl bg-slate-200">
        Kembali
    </a>

</div>


@if ($errors->any())
<div class="mb-6 rounded-xl bg-red-100 p-4">
    <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
        <li class="text-red-700">
            {{ $error }}
        </li>
        @endforeach
    </ul>
</div>
@endif


<form method="POST" action="{{ route('penjualan_pengurus.store') }}">
@csrf

<div class="bg-white rounded-3xl shadow p-8">

<div class="grid md:grid-cols-2 gap-6">

<div>
<label class="block mb-2">
Tanggal Jual
</label>

<input type="date"
       name="tanggal_jual"
       value="{{ old('tanggal_jual') }}"
       required
       class="w-full p-3 rounded-xl border">
</div>


<div>
<label class="block mb-2">
Metode Pencairan
</label>

<select name="metode_pencairan"
        class="w-full p-3 rounded-xl border">

    <option value="saldo">Saldo</option>
    <option value="cash">Cash</option>
    <option value="hibah">Hibah</option>

</select>

</div>

</div>


<div class="mt-10">

<div class="flex justify-between mb-5">

<h2 class="font-semibold text-lg">
Detail Sampah
</h2>

<button type="button"
        @click="add()"
        class="bg-blue-600 text-white px-4 py-2 rounded-xl">
    + Tambah
</button>

</div>


<template x-for="(item,index) in detail" :key="index">

<div class="border rounded-2xl p-5 mb-5">

<div class="grid md:grid-cols-4 gap-4">


<div>
<label class="block mb-2">
Jenis Sampah
</label>

<select :name="'detail['+index+'][sampah_id]'"
        x-model="item.sampah_id"
        @change="pilih(index)"
        required
        class="w-full p-3 rounded-xl border">

<option value="">Pilih</option>

<template x-for="s in master" :key="s.id">
<option :value="s.id" x-text="s.nama"></option>
</template>

</select>

</div>


<div>
<label class="block mb-2">
Berat (Kg)
</label>

<input type="number"
       step="0.01"
       min="0.1"
       required
       :name="'detail['+index+'][berat]'"
       x-model="item.berat"
       class="w-full p-3 rounded-xl border">
</div>


<div>
<label class="block mb-2">
Harga / Kg
</label>

<input type="number"
       readonly
       :name="'detail['+index+'][harga_per_kg]'"
       x-model="item.harga_per_kg"
       class="w-full p-3 rounded-xl bg-slate-100 border">
</div>


<div>
<label class="block mb-2">
Subtotal
</label>

<div class="p-3 rounded-xl bg-emerald-50">

Rp <span x-text="subtotal(item).toLocaleString()"></span>

</div>

</div>

</div>


<button type="button"
        @click="remove(index)"
        class="mt-4 text-red-500">

Hapus

</button>

</div>

</template>


<div class="text-right">

<div class="text-sm text-slate-500">
Total Estimasi
</div>

<div class="text-3xl font-bold text-emerald-600">

Rp <span x-text="total().toLocaleString()"></span>

</div>

</div>


<button type="submit"
        class="mt-8 w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-xl">

Simpan Penjualan

</button>

</div>

</div>

</form>

</div>

@endsection