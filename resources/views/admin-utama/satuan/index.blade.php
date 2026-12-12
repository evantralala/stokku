{{-- Daftar satuan. Variabel dari SatuanController. --}}
@extends('layouts.app')

@section('judul', __('Satuan'))
@section('sub', __(':aktif aktif, :nonaktif tidak aktif', ['aktif' => $jumlahAktif, 'nonaktif' => $jumlahNonaktif]))

@section('content')
    <x-master.ringkas :label="__('satuan')" ikon="timbangan" :aktif="$jumlahAktif" :nonaktif="$jumlahNonaktif" />

    <section class="panel">
        <div class="panel-head">
            <x-master.alat :rute="$rute" :filter="$filter" :placeholder="__('Cari satuan')">
                <x-slot:aksi>
                    <x-tombol-riwayat jenis="satuan" />
                    <x-master.tombol-excel master="satuan" />
                    <a class="btn btn-merah btn-tambah" href="{{ route($rute.'.tambah') }}" data-popup>
                        <x-ikon nama="plus" />
                        {{ __('Tambah Satuan') }}
                    </a>
                </x-slot:aksi>
            </x-master.alat>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas">
                <thead>
                    <tr>
                        <th class="kolom-no">{{ __('No') }}</th>
                        <th>{{ __('Satuan') }}</th>
                        <th class="ka">{{ __('Dipakai di Resep') }}</th>
                        <th class="ka">{{ __('Dipakai sebagai Satuan Bahan') }}</th>
                        <th class="tg">{{ __('Status') }}</th>
                        <th class="ka"><span class="tersembunyi">{{ __('Tindakan') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $satuan)
                        <tr>
                            <td class="kolom-no num hp-sembunyi" data-label="">{{ $daftar->firstItem() + $loop->index }}</td>
                            <td class="kartu-judul" data-label="{{ __('Satuan') }}"><a class="nama-barang tautan-baris" href="{{ route($rute.'.ubah', $satuan) }}" data-popup>{{ $satuan->nama }}</a></td>
                            <td @class(['ka num', 'hp-sembunyi' => ! $satuan->jumlah_dasar]) data-label="{{ __('Di resep') }}">{{ $satuan->jumlah_dasar }} {{ __('bahan') }}</td>
                            <td @class(['ka num', 'hp-sembunyi' => ! $satuan->jumlah_beli]) data-label="{{ __('Satuan bahan') }}">{{ $satuan->jumlah_beli }} {{ __('bahan') }}</td>
                            <td @class(['tg', 'hp-sembunyi' => $satuan->aktif]) data-label=""><x-master.status :aktif="$satuan->aktif" /></td>
                            <td class="ka kartu-aksi kartu-aksi-hp">
                                <div class="aksi-baris">
                                    <x-master.tombol-ubah :href="route($rute.'.ubah', $satuan)" :nama="$satuan->nama" />
                                    <x-master.tombol-hapus :action="route($rute.'.hapus', $satuan)" :nama="$satuan->nama" :label="__('satuan')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-master.kosong :kolom="6" :ada-data="$jumlahAktif + $jumlahNonaktif > 0" :rute="$rute" :label="__('satuan')" />
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection