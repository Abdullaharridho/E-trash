<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Sampah;
use App\Models\VisiMisi;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function tampil()
    {
        return view('portal.dashboard.index');
    }

    public function kegiatan()
    {
        $kegiatan = Kegiatan::latest()->get();

        return view(
            'portal.kegiatan.index',
            compact('kegiatan')
        );
    }

    public function layanan()
    {
        $sampah = Sampah::latest()->get();

        return view(
            'portal.layanan.index',
            compact('sampah')
        );
    }
    public function tentang()
{
    $visi = VisiMisi::where('jenis', 'visi')->latest()->first();
    $misi = VisiMisi::where('jenis', 'misi')->get();

    return view('portal.tentang.index', compact('visi', 'misi'));
}
}