{{--
    Kirim barang untuk satu permintaan yang sudah disetujui. Variabel dari Pusat\KirimanController@create (juga Admin Utama), $rute (awalan route):
      $permintaan, $lokasi (gudang pengirim), $keputusan (Persetujuan disetujui terakhir, bisa null), $maksCatatan,
      $baris (per barang: detail, stok gudang, kirim = yang terkirim sekarang, kurang = sisa yang menyusul).
    Jumlah tidak diketik ulang: mengikuti persetujuan Admin Utama, atau sebanyak stok gudang bila kurang (KirimanService::kirimYangAda).
--}}
@extends('layouts.app')

@php
    $keBeli = fn ($bahan, $qty) => \App\Support\Angka::tampil($bahan->keSatuanBeli($qty)).' '.$bahan->satuanBeli->nama;
    $adaKurang = $baris->contains(fn ($b) => $b['kurang'] > 0);
    $terkirim = $baris->filter(fn ($b) => $b['kirim'] > 0)->count();
@endphp

@section('crumb')
    <a class="link" href="{{ route($rute) }}">{{ __('Kiriman') }}</a>
@endsection
@section('judul', __('Kirim ke :lokasi', ['lokasi' => $permintaan->cabang->nama]))
@section('sub', __('Permintaan :nomor', ['nomor' => $permintaan->nomor]))

@section('content')
    <x-dokumen.kepala ikon="truk" nada="keluar" jenis="Siap Dikirim" :nomor="$permintaan->nomor" :ket="__('diajukan :waktu', ['waktu' => $permintaan->diajukan_pada?->translatedFormat('d/m/Y, H.i')])" :info="[
        'Dari'      => $lokasi->nama,
        'Tujuan'    => $permintaan->cabang->nama,
        'Disetujui' => $keputusan ? ($keputusan->oleh?->nama ?? __('Sistem')).', '.$keputusan->pada?->translatedFormat('j M, H.i') : null,
        'Barang'    => __(':n barang', ['n' => $baris->count()]),
    ]">
        <x-slot:status>
            <span @class(['badge', 'b-lewat' => $adaKurang, 'b-jalan' => ! $adaKurang])>{{ $adaKurang ? __('Stok Kurang') : __('Siap Dikirim') }}</span>
        </x-slot:status>
    </x-dokumen.kepala>

    <x-dokumen.tata>
        <form class="panel" method="POST" action="{{ route($rute.'.simpan', $permintaan) }}" novalidate
              data-konfirmasi="{{ __('Stok :lokasi langsung berkurang sesuai daftar ini.', ['lokasi' => $lokasi->nama]) }}"
              data-konfirmasi-judul="{{ __('Kirim Barang Sekarang?') }}"
              data-konfirmasi-tombol="{{ __('Ya, Kirim') }}">
            @csrf

            <div class="panel-head">
                <div>
                    <h2>{{ __('Barang Dikirim') }} <span class="num">{{ $terkirim }}</span></h2>
                    <div class="sub">{{ __('Jumlah mengikuti persetujuan Admin Utama.') }}@if ($adaKurang) {{ __('Barang yang stoknya kurang dikirim sebanyak yang ada; sisanya menyusul.') }}@endif</div>
                </div>
            </div>

            <div class="tabel-bungkus">
                <table class="tabel-kartu tabel-ringkas tabel-barang">
                    <thead>
                        <tr>
                            <th>{{ __('Bahan') }}</th>
                            <th class="ka">{{ __('Disetujui') }}</th>
                            <th class="ka">{{ __('Stok Gudang') }}</th>
                            <th class="ka">{{ __('Dikirim Sekarang') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($baris as $b)
                            @php $d = $b['detail']; $bahan = $d->bahanBaku; @endphp
                            <tr>
                                <td class="kartu-judul" data-label="{{ __('Bahan') }}">
                                    <div class="dengan-foto">
                                        <x-foto :src="$bahan->urlFoto()" :nama="$bahan->nama" />
                                        <div class="dengan-foto-teks">
                                            <span class="nama-barang">{{ $bahan->nama }}</span>
                                            @if ($d->qty_dikirim > 0)
                                                <span class="barang-ket">{{ __('Sudah dikirim :jumlah', ['jumlah' => $keBeli($bahan, $d->qty_dikirim)]) }}</span>
                                            @endif
                                            @if ($b['kurang'] > 0)
                                                <span class="barang-ket teks-kurang">{{ __('Kurang :jumlah, menyusul', ['jumlah' => $keBeli($bahan, $b['kurang'])]) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="ka num" data-label="{{ __('Disetujui') }}">{{ $keBeli($bahan, $d->utang_kiriman) }}</td>
                                <td @class(['ka', 'num', 'teks-kurang' => $b['kurang'] > 0]) data-label="{{ __('Stok Gudang') }}">{{ $keBeli($bahan, max(0, $b['stok'])) }}</td>
                                <td class="ka num kartu-utama" data-label="">{{ $b['kirim'] > 0 ? $keBeli($bahan, $b['kirim']) : __('Belum bisa') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-grid">
                <x-form.area name="catatan_pusat" :label="__('Catatan')" :maxlength="$maksCatatan"
                             :placeholder="__('Opsional, mis. dikirim dengan motor sore ini')" />
            </div>

            @if ($terkirim > 0)
                <x-form.simpan :batal="route($rute)" :label="__('Kirim Sekarang')" />
            @else
                <div class="simpan-bar">
                    <p class="simpan-info">{{ __('Stok :lokasi kosong untuk semua barang ini. Catat Barang Masuk dulu.', ['lokasi' => $lokasi->nama]) }}</p>
                    <a class="btn" href="{{ route($rute) }}">{{ __('Kembali') }}</a>
                </div>
            @endif
        </form>

        <x-dokumen.dampak>{{ __('Stok :asal langsung berkurang saat dikirim. Stok :tujuan bertambah setelah cabang mengecek barang yang tiba.', ['asal' => $lokasi->nama, 'tujuan' => $permintaan->cabang->nama]) }}</x-dokumen.dampak>

        <x-slot:samping>
            <x-dokumen.berkas :daftar="[[
                'judul' => 'Permintaan barang',
                'ket'   => 'Daftar barang yang disetujui',
                'url'   => route($rute.'.permintaan-pdf', $permintaan),
            ]]" />
            <section class="panel">
                <div class="panel-head"><h2>{{ __('Setelah Dikirim') }}</h2></div>
                <ol class="langkah-ringkas">
                    <li>{{ __('Cetak Surat Jalan dari halaman kiriman, bawa bersama barang.') }}</li>
                    <li>{{ __('Cabang mencocokkan barang yang tiba lalu menyimpan penerimaan.') }}</li>
                    <li>{{ __('Bila jumlah diterima berbeda, Admin Utama diberi tahu otomatis.') }}</li>
                </ol>
            </section>
        </x-slot:samping>
    </x-dokumen.tata>
@endsection
