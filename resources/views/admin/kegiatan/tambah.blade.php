@extends('sideadmin')

@section('title','Tambah Kegiatan')
@section('header','Tambah Kegiatan')

@section('konten')

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-2xl shadow p-8">

        <div class="mb-8">

            <h2 class="text-2xl font-bold text-slate-800">
                Tambah Kegiatan
            </h2>

            <p class="text-slate-500 mt-2">
                Tambahkan kegiatan baru untuk ditampilkan pada website.
            </p>

        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kegiatan.simpan') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="block font-medium mb-2">
                        Nama Kegiatan
                    </label>

                    <input type="text"
                           name="nama_kegiatan"
                           value="{{ old('nama_kegiatan') }}"
                           class="w-full border rounded-xl px-4 py-3"
                           required>
                </div>

                <div>
                    <label class="block font-medium mb-2">
                        Tanggal Kegiatan
                    </label>

                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal') }}"
                           class="w-full border rounded-xl px-4 py-3"
                           required>
                </div>

                <div>
                    <label class="block font-medium mb-2">
                        Platform
                    </label>

                    <select
                        name="platform"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                        <option value="">Pilih Platform</option>
                        <option value="Instagram" {{ old('platform') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="TikTok" {{ old('platform') == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                        <option value="YouTube" {{ old('platform') == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                        <option value="Facebook" {{ old('platform') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="Website" {{ old('platform') == 'Website' ? 'selected' : '' }}>Website</option>
                        <option value="Lainnya" {{ old('platform') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>

                    </select>
                </div>

                <div class="md:col-span-2">

                    <label class="block font-medium mb-2">
                        Link Kegiatan
                    </label>

                    <input type="url"
                           name="link"
                           value="{{ old('link') }}"
                           class="w-full border rounded-xl px-4 py-3"
                           required>

                </div>

                <div class="md:col-span-2">

                    <label class="block font-medium mb-2">
                        Upload Gambar
                    </label>

                    <input type="file"
                           name="gambar"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="w-full border rounded-xl p-3"
                           required>

                    <small class="text-gray-500">
                        Format JPG, JPEG, PNG, WEBP (maksimal 2 MB)
                    </small>

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('kegiatan.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl">

                    Kembali

                </a>

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

                    Simpan Data

                </button>

            </div>

        </form>

    </div>

</div>

@endsection