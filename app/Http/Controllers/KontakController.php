<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PesanKontak;

class KontakController extends Controller
{
    public function index()
    {
        return redirect(route('home') . '#kontak');
    }

    public function store(Request $request)
    {
        if ($request->cookie('kontak_cooldown')) {
            return redirect(route('home') . '#kontak')
                ->with('error', 'Kamu sudah mengirim pesan. Silakan tunggu hingga 5 jam sebelum mengirim lagi.');
        }

        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'pesan' => ['required', 'string', 'min:10'],
        ]);

        if ($validator->fails()) {
            return redirect(url()->previous() . '#kontak')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        PesanKontak::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'pesan' => $validated['pesan'],
            'status' => 'belum_dibaca',
        ]);

        return redirect(route('home') . '#kontak')
            ->withCookie(cookie('kontak_cooldown', 'aktif', 300))
            ->with('success', 'Pesan berhasil dikirim!');
    }
}
