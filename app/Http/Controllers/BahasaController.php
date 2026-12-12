<?php

namespace App\Http\Controllers;

use App\Support\Bahasa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BahasaController extends Controller
{
    public function __invoke(Request $request, string $kode): RedirectResponse
    {
        $kembali = url()->previous();

        if (! str_starts_with($kembali, url('/')) || str_starts_with($kembali, url('/bahasa/'))) {
            $kembali = url('/');
        }

        return redirect()->to($kembali)
            ->withCookie(cookie(Bahasa::COOKIE, $kode, Bahasa::MENIT_COOKIE, httpOnly: false));
    }
}
