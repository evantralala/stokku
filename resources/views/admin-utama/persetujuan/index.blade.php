{{--
    Antrean persetujuan Admin Utama. Variabel dari PersetujuanController@index:
      $antrean (baris AntreanPersetujuanService), $jumlahWajar, $jenis, $pilihanJenis.
    Dokumen wajar bisa dicentang lalu disetujui sekaligus lewat bilah bawah.
--}}
@extends('layouts.app')

@section('judul', __('Persetujuan'))
@section('segar', 'ya')
@section('sub', $antrean->isEmpty() ? __('Tidak ada yang menunggu') : __(':n dokumen menunggu', ['n' => $antrean->count()]))

@section('alat')
    <nav class="chip-saring chip-geser" aria-label="{{ __('Jenis dokumen') }}">
        <a class="chip" href="{{ route('admin-utama.persetujuan') }}" @if ($jenis === '') aria-current="true" @endif>{{ __('Semua') }}</a>
        @foreach ($pilihanJenis as $nilai => $teks)
            <a class="chip" href="{{ route('admin-utama.persetujuan', ['jenis' => $nilai]) }}" @if ($jenis === $nilai) aria-current="true" @endif>{{ $teks }}</a>
        @endforeach
    </nav>
@endsection

@section('content')
    <div class="kartu-grid kartu-grid-master">
        <x-kartu-angka ikon="ceklis" :label="__('Menunggu Keputusan')" :angka="$antrean->count()" :nada="$antrean->isNotEmpty() ? 'perhatian' : 'baik'" :ket="__('semua jenis dokumen')" />
        <x-kartu-angka ikon="perisai" :label="__('Wajar')" :angka="$jumlahWajar" nada="baik" :ket="__('bisa disetujui sekaligus')" />
    </div>

    <section class="panel">
        @if ($antrean->isEmpty())
            <x-kosong gambar="selesai" :ket="__('Dokumen baru dari Gudang Pusat dan cabang akan muncul di sini.')">{{ __('Semua sudah diputuskan.') }}</x-kosong>
        @else
            @include('admin-utama.persetujuan._tabel-antrean', ['daftar' => $antrean, 'pilih' => $jumlahWajar > 0 ? 'pilih-setujui' : null])
            @if ($jumlahWajar > 0)
            <x-pilih.bilah id="pilih-setujui" :action="route('admin-utama.persetujuan.wajar.setujui')" :tombol="__('Setujui yang Dicentang')" hijau
                           :konfirmasi="__('Semua dokumen wajar yang dicentang disetujui sekaligus dan tidak bisa diubah lagi.')"
                           :judul-konfirmasi="__('Setujui yang Dicentang?')" :tombol-konfirmasi="__('Ya, Setujui')" />
            @endif
        @endif

    </section>
@endsection
