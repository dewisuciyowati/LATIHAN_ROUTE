<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index()
    {
        $tempatList = [
            ['nama' => 'Papuma', 'harga' => 20000],
            ['nama' => 'Watu Ulo', 'harga' => 15000],
            ['nama' => 'Payangan', 'harga' => 25000],
            ['nama' => 'Tancak', 'harga' => 10000],
        ];

        return view('daftar_tiket', compact('tempatList'));
    }

    public function show($tempat, $harga)
    {
        
        $tempat = str_replace('%20', ' ', $tempat); 
        $tempat = str_replace('-', ' ', $tempat);   
        $tempat = ucwords(str_replace(['+', '_'], ' ', $tempat));

        
        $harga = preg_replace('/[^0-9]/', '', $harga);
        $harga = (int) $harga;

        return view('tiket', [
            'tempat' => $tempat,
            'harga' => $harga,
        ]);
    }
}
