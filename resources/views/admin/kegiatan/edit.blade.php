@extends('sideadmin')

@section('title','Edit Kegiatan')
@section('header','Edit Kegiatan')

@section('konten')

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-2xl shadow p-8">

        <div class="mb-8">

            <h2 class="text-2xl font-bold text-slate-800">
                Edit Kegiatan
            </h2>

            <p class="text-slate-500 mt-2">
                Perbarui data kegiatan yang sudah ada.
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

        <form action="{{ route('kegiatan.update',$kegiatan->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Nama Kegiatan -->
                <div>
                    <label class="block font-medium mb-2">
                        Nama Kegiatan
                    </label>

                    <input type="text"
                           name="nama_kegiatan"
                           value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                           class="w-full border rounded-xl px-4 py-3"
                           required>
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block font-medium mb-2">
                        Tanggal Kegiatan
                    </label>

                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal', $kegiatan->tanggal) }}"
                           class="w-full border rounded-xl px-4 py-3"
                           required>
                </div>

                <!-- Platform -->
                <div>
                    <label class="block font-medium mb-2">
                        Platform
                    </label>

                    <select
                        name="platform"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                        <option value="Instagram" {{ old('platform', $kegiatan->platform) == 'Instagram' ? 'selected' : '' }}>
                            Instagram
                        </option>

                        <option value="TikTok" {{ old('platform', $kegiatan->platform) == 'TikTok' ? 'selected' : '' }}>
                            TikTok
                        </option>

                        <option value="YouTube" {{ old('platform', $kegiatan->platform) == 'YouTube' ? 'selected' : '' }}>
                            YouTube
                        </option>

                        <option value="Facebook" {{ old('platform', $kegiatan->platform) == 'Facebook' ? 'selected' : '' }}>
                            Facebook
                        </option>

                        <option value="Website" {{ old('platform', $kegiatan->platform) == 'Website' ? 'selected' : '' }}>
                            Website
                        </option>

                        <option value="Lainnya" {{ old('platform', $kegiatan->platform) == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>

                    </select>
                </div>

                <!-- Link -->
                <div class="md:col-span-2">

                    <label class="block font-medium mb-2">
                        Link Kegiatan
                    </label>

                    <input type="url"
                           name="link"
                           value="{{ old('link', $kegiatan->link) }}"
                           class="w-full border rounded-xl px-4 py-3"
                           required>

                </div>

                <!-- Gambar -->
                <div class="md:col-span-2">

                    <label class="block font-medium mb-2">
                        Gambar Saat Ini
                    </label>

                    <img src="{{ asset('storage/'.$kegiatan->gambar) }}"
                         class="w-64 rounded-xl border shadow mb-4">

                    <input type="file"
                           name="gambar"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="w-full border rounded-xl p-3">

                    <small class="text-gray-500">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('kegiatan.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl">

                    Kembali

                </a>

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

                    Update Data

                </button>

            </div>

        </form>

    </div>

</div>

@endsection