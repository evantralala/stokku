{{-- Daftar kategori menu. Variabel dari KategoriMenuController. --}}
@extends('layouts.app')

@section('judul', __('Kategori Menu'))
@section('sub', __(':aktif aktif, :nonaktif tidak aktif', ['aktif' => $jumlahAktif, 'nonaktif' => $jumlahNonaktif]))

@section('content')
    <x-master.ringkas :label="__('kategori menu')" ikon="label" :aktif="$jumlahAktif" :nonaktif="$jumlahNonaktif" />

    <section class="panel">
        <div class="panel-head">
            <x-master.alat :rute="$rute" :filter="$filter" :placeholder="__('Cari kategori menu')">
                <x-slot:aksi>
                    <x-tombol-riwayat jenis="kategori-menu" />
                    <x-master.tombol-excel master="kategori-menu" />
                    <a class="btn btn-merah btn-tambah" href="{{ route($rute.'.tambah') }}" data-popup>
                        <x-ikon nama="plus" />
                        {{ __('Tambah Kategori') }}
                    </a>
                </x-slot:aksi>
            </x-master.alat>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas">
                <thead>
                    <tr>
                        <th class="kolom-no">{{ __('No') }}</th>
                        <th class="ka">{{ __('Urutan') }}</th>
                        <th>{{ __('Kategori') }}</th>
                        <th class="ka">{{ __('Jumlah Menu') }}</th>
                        <th class="tg">{{ __('Status') }}</th>
                        <th class="ka"><span class="tersembunyi">{{ __('Tindakan') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $kategori)
                        <tr>
                            <td class="kolom-no num hp-sembunyi" data-label="">{{ $daftar->firstItem() + $loop->index }}</td>
                            <td class="ka num" data-label="{{ __('Urutan ke-') }}">{{ $kategori->urutan }}</td>
                            <td class="kartu-judul" data-label="{{ __('Kategori') }}"><a class="nama-barang tautan-baris" href="{{ route($rute.'.ubah', $kategori) }}" data-popup>{{ $kategori->nama }}</a></td>
                            <td class="ka num kartu-utama" data-label="{{ __('Jumlah menu') }}">{{ $kategori->jumlah_menu }}<span class="hp-saja-teks"> {{ __('menu') }}</span></td>
                            <td @class(['tg', 'hp-sembunyi' => $kategori->aktif]) data-label=""><x-master.status :aktif="$kategori->aktif" /></td>
                            <td class="ka kartu-aksi kartu-aksi-hp">
                                <div class="aksi-baris">
                                    <x-master.tombol-ubah :href="route($rute.'.ubah', $kategori)" :nama="$kategori->nama" />
                                    <x-master.tombol-hapus :action="route($rute.'.hapus', $kategori)" :nama="$kategori->nama" :label="__('kategori menu')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-master.kosong :kolom="6" :ada-data="$jumlahAktif + $jumlahNonaktif > 0" :rute="$rute" :label="__('kategori menu')" />
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
