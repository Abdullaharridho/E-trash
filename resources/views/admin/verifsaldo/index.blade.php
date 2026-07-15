@extends('sideadmin')

@section('title', 'Verifikasi Pencairan')
@section('header', 'Verifikasi Pencairan')

@section('konten')

@php
    $isAllowed = auth()->user()->jabatan &&
        in_array(auth()->user()->jabatan->nama_jabatan, ['Bendahara', 'Super Admin']);
@endphp

<div class="bg-white rounded-2xl shadow p-6">

    <h1 class="text-2xl font-bold mb-6">
        Data Pengajuan Pencairan
    </h1>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if(session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">

        <table class="w-full border border-gray-200">

            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Warga</th>
                    <th class="p-3">Nominal</th>
                    <th class="p-3">Metode</th>
                    <th class="p-3">Catatan</th>
                    <th class="p-3">Tanggal Pengajuan</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Diverifikasi Oleh</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pencairan as $item)

                <tr class="border-b text-center">

                    <td class="p-3">{{ $loop->iteration }}</td>

                    <td class="p-3">{{ $item->warga->nama }}</td>

                    <td class="p-3">
                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </td>

                    <td class="p-3">{{ ucfirst($item->metode) }}</td>

                    <td class="p-3">{{ $item->catatan ?? '-' }}</td>

                    <td class="p-3">
                        {{ $item->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="p-3">

                        @if($item->status == 'pending')
                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700">
                                Pending
                            </span>

                        @elseif($item->status == 'disetujui')
                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">
                                Disetujui
                            </span>

                        @else
                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700">
                                Ditolak
                            </span>
                        @endif

                    </td>

                    <td class="p-3">
                        {{ $item->pengurus->nama ?? '-' }}
                    </td>

                    <td class="p-3">

                        <div class="flex justify-center gap-2">

                            {{-- SETUJUI --}}
                            <form action="{{ route('verifpencairan.setujui', $item->id) }}" method="POST">
                                @csrf
                               <button
    type="submit"
    onclick="return confirm('Yakin menyetujui pencairan ini?')"
    class="
        px-3 py-1 rounded text-white
        {{
            $isAllowed && $item->status == 'pending'
                ? 'bg-green-600 hover:bg-green-700'
                : 'bg-gray-400 cursor-not-allowed'
        }}
    "
    {{ !$isAllowed || $item->status != 'pending' ? 'disabled' : '' }}
>
    Setujui
</button>
                            </form>

                            {{-- TOLAK --}}
                           @php
    $canReject = $isAllowed && $item->status == 'pending';
@endphp

<form action="{{ route('verifpencairan.tolak', $item->id) }}" method="POST">
    @csrf

    <button
        type="submit"
        onclick="return confirm('Yakin menolak pencairan ini?')"
        class="px-3 py-1 rounded text-white
            {{ $canReject
                ? 'bg-red-600 hover:bg-red-700'
                : 'bg-gray-400 cursor-not-allowed' }}"
        {{ $canReject ? '' : 'disabled' }}
    >
        Tolak
    </button>
</form>
                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="9" class="p-5 text-center text-gray-500">
                        Belum ada pengajuan pencairan.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection