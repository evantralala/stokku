{{-- Daftar barang rusak (Admin Pusat dan cabang). Variabel dari KelolaBarangKeluar::index(): $daftar, $rute, $lokasi, $perluDiperbaiki. --}}
@extends('layouts.app')

@section('segar', 'ya')

@section('judul', __('Barang Rusak'))

@section('aksi')
    <x-tombol-unduh :href="route($rute.'.unduh')" periode />
    <a class="btn btn-merah btn-tambah" href="{{ route($rute.'.catat') }}" data-popup="panjang">
        <x-ikon nama="plus" />
        {{ __('Catat') }}
    </a>
@endsection

@section('content')
    <div class="kartu-grid kartu-grid-master">
        <x-kartu-angka ikon="keluar" :label="__('Dokumen Barang Rusak')" :angka="$daftar->total()" :ket="$lokasi->nama" />
        <x-kartu-angka ikon="pensil" :label="__('Perlu Diperbaiki')" :angka="$perluDiperbaiki" :nada="$perluDiperbaiki > 0 ? 'bahaya' : 'baik'" :ket="__('dikembalikan Admin Utama')" />
    </div>

    @if ($perluDiperbaiki > 0)
        <div class="kilat kilat-galat" role="status">
            <x-ikon nama="peringatan" />
            <p>{!! __(':n dokumen perlu diperbaiki. Buka yang berstatus :status.', ['n' => e($perluDiperbaiki), 'status' => '<strong>'.e(__('Perlu diperbaiki')).'</strong>']) !!}</p>
        </div>
    @endif

    <section class="panel">
        <x-tabel-dokumen :kolom="['Tanggal', 'Pencatat']">
            @foreach ($daftar as $d)
                <x-baris-dokumen :href="route($rute.'.lihat', $d)" :nomor="$d->nomor"
                                 :sel="[$d->tanggal->translatedFormat('j M Y'), $d->pencatat->nama]"
                                 :label="$d->label_status" :kelas="$d->kelas_status" :jumlah="__(':n barang', ['n' => $d->detail_count])" />
            @endforeach
            <x-slot:kosong>
                {{ __('Belum ada barang rusak.') }}
                <a class="link" href="{{ route($rute.'.catat') }}" data-popup="panjang">{{ __('Catat yang pertama') }}</a>
            </x-slot:kosong>
        </x-tabel-dokumen>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
