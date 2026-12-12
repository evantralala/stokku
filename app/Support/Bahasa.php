<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;

class Bahasa
{
    public const COOKIE = 'bahasa';

    public const SUMBER = 'id';

    public const DAFTAR = ['id' => 'ID', 'en' => 'EN'];

    public const NAMA = ['id' => 'Bahasa Indonesia', 'en' => 'English'];

    public const MENIT_COOKIE = 525600;

    public const KUNCI_JS = [
        ':aksi Semua (:n)',
        ':aksi Terpilih (:n)',
        ':n bahan diisi ke daftar.',
        ':n bahan dipilih',
        ':n baris belum dikenali, betulkan nama bahannya lalu tekan Isi lagi.',
        ':n dipilih',
        'Artinya: 1 :beli = :angka :dasar',
        'Buang isian?',
        'Ciutkan Menu',
        'Ganti Foto',
        'Isian yang belum disimpan akan hilang.',
        'Isian yang belum disimpan dipulihkan.',
        'Kosongkan (:n)',
        'Lanjutkan?',
        'Lebarkan Menu',
        'Memuat…',
        'Mulai dari Awal',
        'Sembunyikan kata sandi',
        'Tampilkan kata sandi',
        'Tidak ada bahan yang cocok.',
        'Ya, Lanjutkan',
        'Ya, buang',
    ];

    public static function dariCookie(mixed $nilai): string
    {
        return is_string($nilai) && array_key_exists($nilai, self::DAFTAR) ? $nilai : self::bawaan();
    }

    public static function bawaan(): string
    {
        $kode = config('app.bahasa_bawaan');

        return is_string($kode) && array_key_exists($kode, self::DAFTAR) ? $kode : 'en';
    }

    public static function terapkan(string $kode): void
    {
        App::setLocale($kode);
        Carbon::setLocale($kode);
    }

    public static function aktif(): string
    {
        return App::getLocale();
    }

    public static function daftar(array $pilihan): array
    {
        return array_map(function ($nilai) {
            if (is_string($nilai)) {
                return __($nilai);
            }

            if (is_array($nilai) && isset($nilai[0]) && is_string($nilai[0])) {
                $nilai[0] = __($nilai[0]);
            }

            return $nilai;
        }, $pilihan);
    }

    public static function konteks(string $teks, string $konteks): string
    {
        $kunci = $teks.'@'.$konteks;
        $hasil = __($kunci);

        return $hasil === $kunci ? __($teks) : $hasil;
    }

    public static function teksJs(): array
    {
        $teks = [];

        if (self::aktif() === self::SUMBER) {
            return $teks;
        }

        foreach (self::KUNCI_JS as $kunci) {
            $teks[$kunci] = __($kunci);
        }

        return $teks;
    }
}
