<?php

namespace App\Http\Controllers;

use App\Mail\KontakMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class KontakController extends Controller
{
    public function show()
    {
        return view('guest.contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email|max:100',
            'subjek' => 'required|string|max:150',
            'pesan'  => 'required|string|max:2000',
        ]);

        try {
            // tujuan: email admin (MAIL_FROM_ADDRESS di .env)
            Mail::to(config('mail.from.address'))->send(new KontakMail($data));
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email kontak: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Pesan gagal dikirim. Coba lagi beberapa saat.');
        }

        return back()->with('success', 'Pesan Anda berhasil dikirim. Kami akan membalas lewat email.');
    }
}
