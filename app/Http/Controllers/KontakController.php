<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesanKontak;

class KontakController extends Controller
{
    public function index()
    {
        return view('sections.kontak');
    }

    public function store(Request $request)
    {
        // Cek apakah browser masih dalam masa jeda 5 jam
        if ($request->cookie('kontak_cooldown')) {
            return redirect()
                ->route('kontak.index')
                ->withFragment('kontak')
                ->with('error', 'Kamu sudah mengirim pesan. Silakan tunggu hingga 5 jam sebelum mengirim lagi.');
        }


        // Validasi data formulir
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'pesan' => ['required', 'string', 'min:10'],
        ]);

        // Simpan pesan ke database
        PesanKontak::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'pesan' => $validated['pesan'],
            'status' => 'belum_dibaca',
        ]);

        // Kembali ke bagian kontak dengan pesan sukses
        return redirect()
            ->route('kontak.index')
            ->withFragment('kontak')
            ->withCookie(cookie('kontak_cooldown', 'aktif', 300))
            ->with('success', 'Pesan berhasil dikirim!');
    }
}
