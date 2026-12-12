{{-- Riwayat perubahan satu fitur atau satu data (popup). Variabel dari RiwayatController: $judul, $daftar (paginator LogPerubahan), $kembali. --}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ $kembali }}">{{ __('Kembali') }}</a>
@endsection
@section('judul', $judul)
@section('sub', __(':n catatan', ['n' => $daftar->total()]))

@section('content')
    <section class="panel" data-popup-isi>
        @include('admin-utama.kontrol-sistem._log', ['daftar' => $daftar])

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
