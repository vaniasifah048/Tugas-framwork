<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class kontak extends Controller
{
    function index() {
      return view('kontak');
      //return ",<h1>Selamat Datang dihalaman Kontak</h1>";

    }

    function kirim(Request $request){
      $nama = $request->nama;
      $email = $request->email;
      $no_hp = $request->no_hp;
      $pesan = $request->pesan;

      $text = "Nama: $nama\nEmail: $email\nNo. HP: $no_hp\nPesan: $pesan";
      $no_tujuan = "6285601811809"; // Ganti dengan tujuan yang diinginkan
      $url = "https://api.whatsapp.com/send?phone=$no_tujuan&text=" . urlencode($text); urldecode($text);
      return redirect()->away($url);
    }
}
