{{--
    Unggah file Impor Sekaligus (popup dari dashboard). $pilihanMode: [kunci => [label]] untuk lembar Stok, $mode: bawaan.
    Penjelasan tiap lembar ada di lembar Petunjuk pada templat, tidak diulang di sini.
--}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route(auth()->user()->ruteDashboard()) }}">{{ __('Dashboard') }}</a>
@endsection
@section('judul', __('Impor Sekaligus'))

@section('content')
    <section class="panel impor-excel" data-popup-isi>
        <div class="kontrol-isi">
            @include('admin-utama.excel._form-unggah', [
                'ket' => __('Isi lembar yang diperlukan saja, lembar lain boleh dikosongkan.'),
                'templat' => route('admin-utama.impor-sekaligus.templat'), 'labelTemplat' => __('Unduh Templat'),
                'aksi' => route('admin-utama.impor-sekaligus.pratinjau'),
                'labelMode' => __('Cara Simpan Stok'), 'terima' => '.xlsx,.xls', 'teksFile' => __('Pilih File Excel'),
            ])
        </div>
    </section>
@endsection
