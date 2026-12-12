{{--
    Dashboard Admin Cabang: banner sapaan, kartu angka, penjualan hari ini, tombol cepat, grafik pergerakan + donat kondisi stok,
    segera habis.
    Variabel dari Cabang\DashboardController:
      $lokasi (null bila akun belum terhubung ke cabang aktif), $penjualanHariIni (catatan hari operasional), $hariOperasional,
      $hariDiarsipkan (penjualan hari operasional sudah ikut tutup buku, jadi tidak bisa dicatat lagi),
      $penjualanTerlewat (tanggal sebelumnya yang belum dicatat, paling lama 7 hari), $permintaanMenunggu, $jumlahUsulan,
      $opnameBerjalan, $jumlahPerLampu, $segeraHabis, $bolehMinta, $bolehLibur (hak akses Libur), $liburHariIni;
      $jumlah dan $pengguna dari LayoutComposer.
--}}
@extends('layouts.app')

@section('judul', __('Dashboard'))
@section('segar', 'ya')
@section('sub', ($lokasi?->nama ? $lokasi->nama.', ' : '').now()->translatedFormat('l, j F Y'))

@section('content')
    @if (! $lokasi)
        <div class="kilat kilat-galat" role="alert">
            <x-ikon nama="peringatan" />
            <p>{{ __('Akun Anda belum terhubung ke cabang yang aktif. Hubungi Admin Utama.') }}</p>
        </div>
    @else
        @if ($opnameBerjalan)
            <div class="kilat kilat-info" role="status">
                <x-ikon nama="peringatan" />
                <p>
                    {{ __('Stok cabang sedang dikunci untuk stock opname :nomor.', ['nomor' => $opnameBerjalan->nomor]) }}
                    @boleh('opname.lihat')
                        <a class="link" href="{{ route('cabang.opname.lihat', $opnameBerjalan) }}">{{ __('Buka opname') }}</a>
                    @endboleh
                </p>
            </div>
        @endif

        @php
            $merah = $jumlahPerLampu[\App\Services\PantauanStokService::LAMPU_MERAH];
            $kuning = $jumlahPerLampu[\App\Services\PantauanStokService::LAMPU_KUNING];
            $porsi = $penjualanHariIni ? \App\Support\Angka::tampil($penjualanHariIni->total_porsi ?? 0) : null;
            $kontrol = app(\App\Services\KontrolSistemService::class);
            $labelHari = $hariOperasional->isToday() ? __('Hari Ini') : $hariOperasional->translatedFormat('l, j M');
            $diarsipkan = ! $penjualanHariIni && $hariDiarsipkan;
            $statusJual = $porsi !== null ? __(':n porsi', ['n' => $porsi]) : ($diarsipkan ? __('sudah diarsipkan') : ($liburHariIni ? __('libur') : __('belum dicatat')));
            $selesai = $penjualanHariIni || $diarsipkan || $liburHariIni;
        @endphp

        @if ($penjualanTerlewat !== [])
            <div class="kilat kilat-galat penjualan-terlewat" role="alert">
                <x-ikon nama="peringatan" />
                <p>
                    {{ __('Penjualan belum dicatat:') }}
                    @foreach ($penjualanTerlewat as $t)
                        <a class="link" href="{{ route('cabang.penjualan.catat', ['tanggal' => $t->toDateString()]) }}" data-popup="panjang">{{ $t->translatedFormat('D, j M') }}</a>{{ $loop->last ? '.' : ',' }}
                    @endforeach
                    {{ __('Masih bisa dicatat sampai :n hari ke belakang.', ['n' => \App\Models\PenjualanHarian::BATAS_MUNDUR_HARI]) }}
                    @if ($bolehLibur)
                        <a class="link" href="{{ route('cabang.libur.catat', ['tanggal' => $penjualanTerlewat[array_key_last($penjualanTerlewat)]->toDateString()]) }}" data-popup>{{ __('Tandai libur') }}</a>
                    @endif
                </p>
            </div>
        @endif

        @include('dashboard._sapaan', [
            'ruteCari' => \App\View\MenuSidebar::ruteCari($pengguna),
            'ringkas'  => __(':lokasi, penjualan :hari :status, :habis bahan habis, :menipis menipis.', ['lokasi' => $lokasi->nama, 'hari' => mb_strtolower($labelHari), 'status' => $statusJual, 'habis' => $merah, 'menipis' => $kuning]),
        ])

        <div class="kartu-grid">
            <x-kartu-angka ikon="mangkuk" :label="__('Penjualan :hari', ['hari' => $labelHari])" :angka="$porsi ?? ($diarsipkan ? __('Arsip') : ($liburHariIni ? __('Libur') : '—'))"
                           :tautan="$penjualanHariIni ? route('cabang.penjualan.lihat', $penjualanHariIni) : route('cabang.penjualan')"
                           :nada="$selesai ? 'baik' : 'perhatian'" :ket="$porsi !== null ? __('porsi tercatat') : ($diarsipkan ? __('ikut tutup buku') : ($liburHariIni ? __('tidak ada penjualan') : __('belum dicatat')))" />
            <x-kartu-angka warna="biru" ikon="masuk" :label="__('Kiriman Belum Diterima')" :angka="$jumlah['kiriman_belum_dichecklist']"
                           :tautan="$kontrol->boleh($pengguna, 'terima-barang.lihat') ? route('cabang.terima-barang') : null"
                           :nada="$jumlah['kiriman_belum_dichecklist'] > 0 ? 'perhatian' : 'biasa'" :ket="__('perlu dihitung saat tiba')" />
            <x-kartu-angka warna="ungu" ikon="panah-kiri" :label="__('Permintaan Menunggu')" :angka="$permintaanMenunggu"
                           :tautan="$kontrol->boleh($pengguna, 'permintaan.lihat') ? route('cabang.permintaan') : null"
                           :ket="$jumlahUsulan > 0 ? __(':n bahan perlu diminta', ['n' => $jumlahUsulan]) : __('menunggu Admin Utama')" />
            <x-kartu-angka ikon="kotak" :label="__('Stok Habis / Menipis')" :angka="$merah.' / '.$kuning" :tautan="route('cabang.stok')"
                           :nada="$merah > 0 ? 'bahaya' : ($kuning > 0 ? 'perhatian' : 'baik')"
                           :ket="$merah + $kuning > 0 ? __('centang lalu minta di Stok') : __('Semua aman')" />
        </div>

        <section class="panel tugas-utama {{ $selesai ? 'tugas-selesai' : '' }}">
            <div class="panel-head">
                <div>
                    <h2><x-ikon-judul nama="mangkuk" />{{ __('Penjualan :hari', ['hari' => $labelHari]) }}</h2>
                    <div class="sub">
                        {{ $penjualanHariIni
                            ? __('Sudah dicatat: :n porsi', ['n' => \App\Support\Angka::tampil($penjualanHariIni->total_porsi ?? 0)])
                            : ($diarsipkan ? __('Sudah diarsipkan saat tutup buku') : ($liburHariIni ? __('Libur') : __('Belum Dicatat'))) }}
                    </div>
                </div>
                @unless ($diarsipkan)
                <div class="kanan">
                    <a class="btn {{ $penjualanHariIni || $liburHariIni ? '' : 'btn-merah' }}"
                       href="{{ $penjualanHariIni ? route('cabang.penjualan.lihat', $penjualanHariIni) : route('cabang.penjualan.catat') }}"
                       @unless ($penjualanHariIni) data-popup="panjang" @endunless>
                        {{ $penjualanHariIni ? __('Lihat') : __('Catat Sekarang') }}
                    </a>
                </div>
                @endunless
            </div>
        </section>

        <nav class="tombol-cepat-grid" aria-label="{{ __('Catat cepat') }}">
            @boleh('terima-barang.lihat')
                <x-tombol-cepat :tautan="route('cabang.terima-barang')" ikon="masuk" :label="__('Terima Barang')"
                                :ket="$jumlah['kiriman_belum_dichecklist'] > 0 ? __('Perlu dihitung') : null"
                                :angka="$jumlah['kiriman_belum_dichecklist']" />
            @endboleh
            @if ($bolehMinta)
                <x-tombol-cepat :tautan="route('cabang.permintaan.buat', $jumlahUsulan > 0 ? ['usulan' => 1] : [])" ikon="panah-kiri" :label="__('Minta Barang')" data-popup="panjang"
                                :ket="$jumlahUsulan > 0 ? __(':n perlu diminta', ['n' => $jumlahUsulan]) : ($permintaanMenunggu > 0 ? __(':n menunggu', ['n' => $permintaanMenunggu]) : null)"
                                :angka="$jumlahUsulan" />
            @else
                @boleh('permintaan.lihat')
                    <x-tombol-cepat :tautan="route('cabang.permintaan')" ikon="panah-kiri" :label="__('Permintaan')"
                                    :ket="$permintaanMenunggu > 0 ? __(':n menunggu', ['n' => $permintaanMenunggu]) : null" />
                @endboleh
            @endif
            @boleh('barang-keluar.catat')
                <x-tombol-cepat :tautan="route('cabang.barang-keluar.catat')" ikon="keluar" :label="__('Barang Rusak')" data-popup="panjang" />
            @endboleh
            @boleh('opname.lihat')
                <x-tombol-cepat :tautan="route('cabang.opname')" ikon="ceklis" :label="__('Opname')"
                                :ket="$opnameBerjalan ? __('Sedang berjalan') : null" />
            @endboleh
        </nav>

        <div class="dasbor-grafik">
            <x-grafik.pergerakan :lokasi="$lokasi" />
            <x-grafik.kondisi :jumlah="$jumlahPerLampu" rute="cabang.stok" :sub="$lokasi->nama" />
        </div>

        <x-grafik.penjualan :lokasi="$lokasi" />

        <div class="dasbor-dua">
            <section class="panel">
                <div class="panel-head">
                    <h2><x-ikon-judul nama="kotak" />{{ __('Segera Habis') }}</h2>
                </div>
                @include('dashboard._bahan', ['daftar' => $segeraHabis, 'ruteStok' => route('cabang.stok'), 'ruteRiwayat' => 'cabang.stok.riwayat'])
            </section>
        </div>
    @endif
@endsection
