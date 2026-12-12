{{--
    Penjualan per menu (dikelompokkan per kategori menu, dengan subtotal) dan pemakaian bahan (dikelompokkan per kategori bahan).
    Variabel dari LaporanController@penjualan: $menu, $bahan, $hariLibur (jumlah hari libur cabang di periode), saringan.
--}}
@extends('layouts.app')

@include('admin-utama.laporan._kepala')

@section('aksi')
    <a class="btn tombol-ikon-hp" href="{{ route('admin-utama.penjualan') }}" aria-label="{{ __('Catatan penjualan per hari') }}">
        <x-ikon nama="kalender" />
        <span>{{ __('Catatan Penjualan') }}</span>
    </a>
    <x-tombol-riwayat jenis="penjualan" :label="__('Riwayat Impor')" />
    <x-master.tombol-excel master="penjualan" :label="__('penjualan')" />
@endsection

@php
    $keBeli = fn ($b, $qty) => \App\Support\Angka::tampil($b->keSatuanBeli($qty)).' '.$b->satuanBeli->nama;
    $totalPorsi = $menu->sum('porsi');
    $kolomMenu = 2;
@endphp

@section('content')
    @include('admin-utama.laporan._saring')

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>{{ __('Porsi per Menu') }}</h2>
                <div class="sub">{{ __('Total :n porsi', ['n' => \App\Support\Angka::tampil($totalPorsi)]) }}{{ $hariLibur > 0 ? ', '.__(':n hari libur', ['n' => $hariLibur]) : '' }}</div>
            </div>
        </div>
        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas">
                <thead>
                    <tr>
                        <th>{{ __('Menu') }}</th>
                        <th class="ka">{{ __('Porsi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menu->groupBy('kategori') as $namaKategori => $daftar)
                        @php $porsiKategori = $daftar->sum('porsi'); @endphp
                        <tr class="baris-kategori">
                            <th colspan="{{ $kolomMenu }}" scope="colgroup">
                                {{ $namaKategori }}
                                <span class="satuan">
                                    {{ __(':n porsi', ['n' => \App\Support\Angka::tampil($porsiKategori)]) }}, {{ \App\Support\Angka::tampil($totalPorsi > 0 ? $porsiKategori / $totalPorsi * 100 : 0, 1) }}%
                                </span>
                            </th>
                        </tr>
                        @foreach ($daftar as $m)
                            <tr>
                                <td class="kartu-judul" data-label="{{ __('Menu') }}"><span class="nama-barang">{{ $m->nama }}</span></td>
                                <td class="ka num kartu-utama" data-label="{{ __('Porsi') }}">{{ \App\Support\Angka::tampil($m->porsi) }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="{{ $kolomMenu }}" class="kosong"><x-kosong gambar="grafik">{{ __('Tidak ada penjualan pada periode ini.') }}</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>{{ __('Pemakaian Bahan') }}</h2>
                <div class="sub">
                    {!! __('<strong>Hilang</strong> = kurang saat opname. Persentase tinggi patut dicek.') !!}
                </div>
            </div>
        </div>
        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas">
                <thead>
                    <tr>
                        <th>{{ __('Bahan') }}</th>
                        <th class="ka">{{ __('Pemakaian Resep') }}</th>
                        <th class="ka">{{ __('Rusak') }}</th>
                        <th class="ka">{{ __('Hilang (Opname)') }}</th>
                        <th class="ka">{{ __('Lebih (Opname)') }}</th>
                        <th class="ka">{{ __('Hilang / Pemakaian') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bahan->groupBy(fn ($r) => $r['bahan']->kategori->nama) as $namaKategori => $daftar)
                        <tr class="baris-kategori">
                            <th colspan="6" scope="colgroup">
                                {{ $namaKategori }}
                                <span class="satuan">{{ __(':n bahan', ['n' => $daftar->count()]) }}</span>
                            </th>
                        </tr>
                        @foreach ($daftar as $r)
                            @php $b = $r['bahan']; @endphp
                            <tr>
                                <td class="kartu-judul" data-label="{{ __('Bahan') }}"><span class="nama-barang">{{ $b->nama }}</span></td>
                                <td @class(['ka num kartu-utama']) data-label="{{ __('Pemakaian resep') }}">{{ $r['pemakaian'] > 0 ? $keBeli($b, $r['pemakaian']) : '—' }}</td>
                                <td @class(['ka num', 'hp-sembunyi' => $r['rusak'] <= 0]) data-label="{{ __('Rusak') }}">{{ $r['rusak'] > 0 ? $keBeli($b, $r['rusak']) : '—' }}</td>
                                <td @class(['ka num', 'teks-kurang' => $r['hilang'] > 0, 'hp-sembunyi' => $r['hilang'] <= 0]) data-label="{{ __('Hilang (opname)') }}">{{ $r['hilang'] > 0 ? $keBeli($b, $r['hilang']) : '—' }}</td>
                                <td @class(['ka num', 'hp-sembunyi' => $r['lebih'] <= 0]) data-label="{{ __('Lebih (opname)') }}">{{ $r['lebih'] > 0 ? $keBeli($b, $r['lebih']) : '—' }}</td>
                                <td @class(['ka num', 'teks-kurang' => ($r['persen_hilang'] ?? 0) > $b->toleransi_persen, 'hp-sembunyi' => $r['persen_hilang'] === null]) data-label="{{ __('Hilang / pemakaian') }}">
                                    {{ $r['persen_hilang'] === null ? '—' : \App\Support\Angka::tampil($r['persen_hilang'], 1).'%' }}
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="6" class="kosong"><x-kosong gambar="grafik">{{ __('Belum ada pemakaian, barang rusak, atau koreksi opname pada periode ini.') }}</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
