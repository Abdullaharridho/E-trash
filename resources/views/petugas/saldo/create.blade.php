@extends('sidepetugas')

@section('title','Pengajuan Pencairan')

@section('header','Pengajuan Pencairan')


@section('konten')

<div class="bg-white p-6 rounded-2xl shadow">

<form action="{{ route('petugas.pencairan.store') }}"
      method="POST">

@csrf


<div class="mb-4">

<label>
Nominal Pencairan
</label>

<input type="number"
       name="nominal"
       class="w-full border rounded-lg p-2"
       required>

</div>


<div class="mb-4">

<label>
Metode
</label>

<select name="metode"
        class="w-full border rounded-lg p-2">

    <option value="cash">
        Cash
    </option>

    <option value="hibah">
        Hibah
    </option>

</select>

</div>


<div class="mb-4">

<label>
Catatan
</label>

<textarea name="catatan"
          class="w-full border rounded-lg p-2">
</textarea>

</div>


<button class="bg-green-600 text-white px-6 py-2 rounded-lg">

Kirim Pengajuan

</button>


</form>

</div>

@endsection