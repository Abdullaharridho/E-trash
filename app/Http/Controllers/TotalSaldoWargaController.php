<?php

namespace App\Http\Controllers;

use App\Models\User;

class TotalSaldoWargaController extends Controller
{
    public function index()
    {
        $warga = User::with('saldo')
            ->where('role', 'warga')
            ->get();
  
        $totalSaldo = $warga->sum(function ($data) {
            return $data->saldo->saldo ?? 0;
        });

        return view(
            'admin.saldo.warga.index',
            compact(
                'warga',
                'totalSaldo'
            )
        );
    }
}