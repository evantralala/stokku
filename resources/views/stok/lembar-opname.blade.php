{{--
    Pilih kategori untuk lembar stock opname PDF (popup). Variabel dari PantauStok::lembarOpname():
      $lokasi, $rute, $pilihanKategori, $parameterLokasi.
--}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route($rute, $parameterLokasi) }}">{{ __('Stok :lokasi', ['lokasi' => $lokasi->nama]) }}</a>
@endsection
@section('judul', __('Lembar Opname'))
@section('sub', $lokasi->nama)

@section('content')
    <form class="panel" method="GET" action="{{ route($rute.'.lembar-opname.unduh') }}" data-popup-isi>
        @foreach ($parameterLokasi as $kunci => $nilai)
            <input type="hidden" name="{{ $kunci }}" value="{{ $nilai }}">
        @endforeach

        <p class="intip-catatan satuan">{{ __('PDF berisi nama bahan, stok sistem, dan satuan per kategori, dengan kolom kosong untuk hasil hitung fisik.') }}</p>

        <div class="form-grid">
            <x-form.pilihan name="kategori" :label="__('Kategori')" :pilihan="$pilihanKategori" :kosong="__('Semua Kategori')" lebar />
        </div>

        <div class="simpan-bar lekat">
            <div class="simpan-aksi">
                <a class="btn" href="{{ route($rute, $parameterLokasi) }}" data-popup-batal>{{ __('Batal') }}</a>
                <button type="submit" class="btn btn-merah">
                    <x-ikon nama="masuk" />
                    {{ __('Unduh PDF') }}
                </button>
            </div>
        </div>
    </form>
@endsection
