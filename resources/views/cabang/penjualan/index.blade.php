{{--
    Daftar penjualan harian cabang. Variabel dari PenjualanController@index: $daftar (paginasi), $baris (isi halaman ini
    ditambah hari libur), $liburHariIni, $bolehLibur (hak akses Libur), $lokasi,
    $sudahHariIni (catatan hari operasional), $hariOperasional (sebelum jam ganti hari = kemarin),
    $hariDiarsipkan (penjualan hari operasional sudah ikut tutup buku).
    Impor Excel membuka popup unggah (PenjualanExcelController); hasilnya sama dengan Catat Hari Ini.
--}}
@extends('layouts.app')

@section('segar', 'ya')

@section('judul', __('Penjualan'))
@section('sub', $lokasi->nama)

@php
    $labelHari = $hariOperasional->isToday() ? __('Hari Ini') : $hariOperasional->translatedFormat('j M');
    $diarsipkan = ! $sudahHariIni && $hariDiarsipkan;
@endphp

@section('aksi')
    <x-tombol-unduh :href="route('cabang.penjualan.unduh')" periode />
    <a class="btn tombol-ikon-hp" href="{{ route('cabang.penjualan.impor') }}" data-popup aria-label="{{ __('Impor penjualan dari Excel') }}">
        <x-ikon nama="keluar" />
        <span>{{ __('Impor Excel') }}</span>
    </a>
    @if ($bolehLibur)
        <a class="btn tombol-ikon-hp" href="{{ route('cabang.libur.catat') }}" data-popup aria-label="{{ __('Tandai libur') }}">
            <x-ikon nama="kalender" />
            <span>{{ __('Libur') }}</span>
        </a>
    @endif
    @unless ($diarsipkan || $liburHariIni)
        <a class="btn btn-merah" href="{{ $sudahHariIni ? route('cabang.penjualan.lihat', $sudahHariIni) : route('cabang.penjualan.catat') }}"
           @unless ($sudahHariIni) data-popup="panjang" @endunless>
            <x-ikon nama="{{ $sudahHariIni ? 'ceklis' : 'plus' }}" />
            {{ $sudahHariIni ? __('Lihat :hari', ['hari' => $labelHari]) : __('Catat :hari', ['hari' => $labelHari]) }}
        </a>
    @endunless
@endsection

@section('content')
    <div class="kartu-grid kartu-grid-master">
        <x-kartu-angka ikon="mangkuk" :label="$labelHari" :angka="$sudahHariIni ? __('Sudah') : ($diarsipkan ? __('Arsip') : ($liburHariIni ? __('Libur') : __('Belum')))"
                       :nada="$sudahHariIni || $diarsipkan || $liburHariIni ? 'baik' : 'perhatian'"
                       :ket="$sudahHariIni ? __('penjualan sudah dicatat') : ($diarsipkan ? __('ikut tutup buku') : ($liburHariIni ? __('tidak ada penjualan') : __('catat setelah tutup')))" />
        <x-kartu-angka ikon="kalender" :label="__('Catatan Penjualan')" :angka="$daftar->total()" :ket="__('hari tercatat di :lokasi', ['lokasi' => $lokasi->nama])" />
    </div>

    @unless ($sudahHariIni || $diarsipkan || $liburHariIni)
        <div class="kilat kilat-info" role="status">
            <x-ikon nama="peringatan" />
            <p>{{ __('Penjualan :hari belum dicatat. Catat setelah tutup.', ['hari' => $hariOperasional->isToday() ? __('hari ini') : $hariOperasional->translatedFormat('l, j M')]) }}</p>
        </div>
    @endunless

    <section class="panel">
        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas tabel-dokumen">
                <thead>
                    <tr>
                        <th>{{ __('Tanggal') }}</th>
                        <th>{{ __('Pencatat') }}</th>
                        <th class="ka">{{ __('Menu') }}</th>
                        <th class="ka">{{ __('Porsi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($baris as $p)
                        @if ($p instanceof \App\Models\PenjualanLibur)
                            @include('libur._baris', ['libur' => $p, 'tampilCabang' => false, 'kolomSisa' => 2, 'ruteHapus' => $bolehLibur ? 'cabang.libur.hapus' : null])
                            @continue
                        @endif
                        <tr>
                            <td class="kartu-judul" data-label="{{ __('Tanggal') }}">
                                <a class="tautan-baris nama-barang" href="{{ route('cabang.penjualan.lihat', $p) }}">{{ $p->tanggal->translatedFormat('l, j M') }}</a>
                            </td>
                            <td data-label="">{{ $p->namaPencatat() }}</td>
                            <td class="ka num" data-label="">{{ __(':n menu', ['n' => $p->detail_count]) }}</td>
                            <td class="ka num kartu-utama" data-label="">{{ __(':n porsi', ['n' => \App\Support\Angka::tampil($p->total_porsi ?? 0)]) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="kosong"><x-kosong gambar="dokumen">{{ __('Belum ada penjualan yang dicatat.') }}</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
