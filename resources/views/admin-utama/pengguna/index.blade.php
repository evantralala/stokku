{{-- Daftar pengguna. Variabel dari PenggunaController. --}}
@extends('layouts.app')

@section('judul', __('Pengguna'))
@section('sub', __(':aktif aktif, :nonaktif tidak aktif', ['aktif' => $jumlahAktif, 'nonaktif' => $jumlahNonaktif]))

@section('content')
    <x-master.ringkas :label="__('pengguna')" ikon="pengguna" :aktif="$jumlahAktif" :nonaktif="$jumlahNonaktif" />

    <section class="panel">
        <div class="panel-head">
            <x-master.alat :rute="$rute" :filter="$filter" :placeholder="__('Cari nama atau username')">
                <label class="tersembunyi" for="filter-peran">{{ __('Peran') }}</label>
                <select class="isian" id="filter-peran" name="peran" data-kirim-otomatis>
                    <option value="">{{ __('Semua Peran') }}</option>
                    @foreach ($pilihanPeran as $nilai => $teks)
                        <option value="{{ $nilai }}" @selected($filter['peran'] === $nilai)>{{ $teks }}</option>
                    @endforeach
                </select>

                <x-slot:aksi>
                    <x-tombol-riwayat jenis="pengguna" />
                    <x-master.tombol-excel master="pengguna" />
                    <a class="btn btn-merah btn-tambah" href="{{ route($rute.'.tambah') }}" data-popup="panjang">
                        <x-ikon nama="plus" />
                        {{ __('Tambah Pengguna') }}
                    </a>
                </x-slot:aksi>
            </x-master.alat>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas">
                <thead>
                    <tr>
                        <th class="kolom-no">{{ __('No') }}</th>
                        <th>{{ __('Pengguna') }}</th>
                        <th>{{ __('Peran') }}</th>
                        <th>{{ __('Lokasi') }}</th>
                        <th class="tg">{{ __('Status') }}</th>
                        <th class="ka"><span class="tersembunyi">{{ __('Tindakan') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $u)
                        @php $bisaKelola = $u->bisaDikelolaOleh($pengguna); @endphp
                        <tr>
                            <td class="kolom-no num hp-sembunyi" data-label="">{{ $daftar->firstItem() + $loop->index }}</td>
                            <td class="kartu-judul" data-label="{{ __('Pengguna') }}">
                                @if ($bisaKelola)
                                    <a class="nama-barang tautan-baris" href="{{ route($rute.'.ubah', $u) }}" data-popup="panjang">{{ $u->nama }}</a>
                                @else
                                    <span class="nama-barang">{{ $u->nama }}</span>
                                @endif
                                @if ($u->is($pengguna))
                                    <span class="badge b-jalan">{{ __('Anda') }}</span>
                                @endif
                                <div class="satuan">{{ $u->username }}</div>
                            </td>
                            <td class="kartu-utama" data-label="{{ __('Peran') }}">
                                <span class="badge {{ $u->isAdminUtama() ? 'b-pusat' : 'b-draf' }}">{{ $u->label_role }}</span>
                            </td>
                            <td data-label="">{{ $u->cabang?->nama ?? __('Semua Lokasi') }}</td>
                            <td @class(['tg', 'hp-sembunyi' => $u->aktif]) data-label=""><x-master.status :aktif="$u->aktif" /></td>
                            <td class="ka kartu-aksi kartu-aksi-hp">
                                <div class="aksi-baris">
                                    @if ($bisaKelola)
                                        <x-master.tombol-ubah :href="route($rute.'.ubah', $u)" :nama="$u->nama" popup="panjang" />
                                    @endif
                                    @unless ($u->is(auth()->user()) || ! $bisaKelola)
                                        <x-master.tombol-hapus :action="route($rute.'.hapus', $u)" :nama="$u->nama" :label="__('pengguna')" />
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-master.kosong popup="panjang" :kolom="6" :ada-data="$jumlahAktif + $jumlahNonaktif > 0" :rute="$rute" :label="__('pengguna')" />
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
