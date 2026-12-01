<?php

namespace App\Http\Controllers;

use App\Services\OngkirService;
use Illuminate\Http\Request;

class OngkirController extends Controller
{
    public function cari(Request $request)
    {
        $q = trim($request->query('q', ''));

        return response()->json(strlen($q) >= 3 ? OngkirService::cari($q) : []);
    }

    public function hitung(Request $request)
    {
        $request->validate(['tujuan_id' => 'required|string']);

        $berat = OngkirService::beratKeranjang(session('keranjang', []));

        return response()->json(OngkirService::opsi($request->tujuan_id, $berat));
    }
}