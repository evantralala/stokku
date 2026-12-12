{{-- Daftar menu. Variabel dari MenuController. --}}
@extends('layouts.app')

@section('judul', __('Menu'))
@section('sub', __(':aktif aktif, :nonaktif tidak aktif', ['aktif' => $jumlahAktif, 'nonaktif' => $jumlahNonaktif]))

@section('content')
    <x-master.ringkas :label="__('menu')" ikon="mangkuk" :aktif="$jumlahAktif" :nonaktif="$jumlahNonaktif">
        <x-kartu-angka ikon="peringatan" :label="__('Belum Ada Resep')" :angka="$tanpaResep" :nada="$tanpaResep > 0 ? 'perhatian' : 'baik'"
                       :ket="__('menu aktif tanpa resep')" :tautan="route($rute, ['resep' => 'belum'])" />
    </x-master.ringkas>

    @if ($tanpaResep > 0 && ! $filter['resep'])
        <div class="kilat kilat-info" role="status">
            <x-ikon nama="peringatan" />
            <p>
                {{ $tanpaResep }} {{ __('menu aktif belum punya resep, jadi penjualannya tidak memotong stok.') }}
                <a class="link" href="{{ route($rute, ['resep' => 'belum']) }}">{{ __('Lihat') }}</a>
            </p>
        </div>
    @endif

    <div class="baris-excel">
        <p>{{ __('Resep lewat Excel: satu baris per bahan. Menu yang belum ada ikut dibuat.') }}</p>
        <div class="baris-excel-aksi">
            <x-master.tombol-excel master="resep" :label="__('resep')" />
        </div>
    </div>

    <section class="panel">
        <div class="panel-head">
            <x-master.alat :rute="$rute" :filter="$filter" :placeholder="__('Cari nama menu')">
                <label class="tersembunyi" for="filter-kategori">{{ __('Kategori Menu') }}</label>
                <select class="isian" id="filter-kategori" name="kategori" data-kirim-otomatis>
                    <option value="">{{ __('Semua Kategori') }}</option>
                    @foreach ($pilihanKategori as $id => $nama)
                        <option value="{{ $id }}" @selected($filter['kategori'] === $id)>{{ $nama }}</option>
                    @endforeach
                </select>

                <label class="tersembunyi" for="filter-resep">{{ __('Resep') }}</label>
                <select class="isian" id="filter-resep" name="resep" data-kirim-otomatis>
                    <option value="">{{ __('Semua Resep') }}</option>
                    <option value="belum" @selected($filter['resep'] === 'belum')>{{ __('Belum Ada Resep') }}</option>
                </select>

                <x-slot:aksi>
                    <x-tombol-riwayat jenis="menu" />
                    <x-master.tombol-excel master="menu" />
                    <a class="btn btn-merah btn-tambah" href="{{ route($rute.'.tambah') }}" data-popup="panjang">
                        <x-ikon nama="plus" />
                        {{ __('Tambah Menu') }}
                    </a>
                </x-slot:aksi>
            </x-master.alat>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas">
                <thead>
                    <tr>
                        <th class="kolom-no">{{ __('No') }}</th>
                        <th>{{ __('Menu') }}</th>
                        <th>{{ __('Kategori') }}</th>
                        <th>{{ __('Resep') }}</th>
                        <th class="tg">{{ __('Status') }}</th>
                        <th class="ka"><span class="tersembunyi">{{ __('Tindakan') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $menu)
                        <tr>
                            <td class="kolom-no num hp-sembunyi" data-label="">{{ $daftar->firstItem() + $loop->index }}</td>
                            <td class="kartu-judul" data-label="{{ __('Menu') }}">
                                <div class="dengan-foto">
                                    <x-foto :src="$menu->urlFoto()" :nama="$menu->nama" />
                                    <div class="dengan-foto-teks">
                                        <a class="nama-barang tautan-baris" href="{{ route($rute.'.ubah', $menu) }}" data-popup="panjang">{{ $menu->nama }}</a>
                                    </div>
                                </div>
                            </td>
                            <td data-label="">{{ $menu->kategoriMenu->nama }}</td>
                            <td data-label="">
                                <a class="di-atas-tautan" href="{{ route($rute.'.resep', $menu) }}">
                                    @if ($menu->versi_berlaku)
                                        <span class="badge b-aman">{{ __('Resep :tanggal', ['tanggal' => $menu->versi_berlaku->translatedFormat('j M')]) }}</span>
                                    @else
                                        <span class="badge b-awas">{{ __('Belum Ada Resep') }}</span>
                                    @endif
                                </a>
                                @if ($menu->ada_jadwal)
                                    <span class="badge b-jalan">{{ __('Ada Jadwal Baru') }}</span>
                                @endif
                            </td>
                            <td @class(['tg', 'hp-sembunyi' => $menu->aktif]) data-label=""><x-master.status :aktif="$menu->aktif" /></td>
                            <td class="ka kartu-aksi kartu-aksi-hp">
                                <div class="aksi-baris">
                                    <x-master.tombol-ubah :href="route($rute.'.resep', $menu)" :nama="$menu->nama" :popup="false" ikon="mangkuk" :teks="__('Resep')" />
                                    <x-master.tombol-ubah :href="route($rute.'.ubah', $menu)" :nama="$menu->nama" popup="panjang" />
                                    <x-master.tombol-hapus :action="route($rute.'.hapus', $menu)" :nama="$menu->nama" :label="__('menu')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-master.kosong popup="panjang" :kolom="6" :ada-data="$jumlahAktif + $jumlahNonaktif > 0" :rute="$rute" :label="__('menu')" />
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
