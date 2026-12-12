{{--
    Detail satu bahan (dibuka sebagai popup dari daftar stok; tanpa JavaScript tampil sebagai halaman biasa).
    Susunan: kartu angka (stok, minimum, pakai/hari, cukup), data bahan, status, mutasi terakhir, tombol aksi.
    Variabel dari PantauStok::intip():
      $lokasi, $rute, $bahan, $kondisi (baris PantauanStokService, null bila bahan tidak dipantau),
      $mutasi (StokMutasi terakhir), $aksi (['label', 'url'] atau null),
      $aksiStok (tombol tambah/ubah yang boleh tampil), $parameterLokasi
--}}
@extends('layouts.app')

@php
    $keBeli = fn ($qty) => \App\Support\Angka::tampil($bahan->keSatuanBeli($qty)).' '.$bahan->satuanBeli->nama;
    $samaSatuan = (int) $bahan->satuan_beli_id === (int) $bahan->satuan_dasar_id;
@endphp

@section('crumb')
    <a class="link" href="{{ route($rute, $parameterLokasi) }}">{{ __('Stok :lokasi', ['lokasi' => $lokasi->nama]) }}</a>
@endsection
@section('judul', $bahan->nama)
@section('sub', $lokasi->nama)

@section('content')
    <section class="panel intip-bahan" data-popup-isi>
        <div class="detail-isi">
            @if ($bahan->foto)
                <x-foto :src="$bahan->urlFoto()" :nama="$bahan->nama" ukuran="besar" />
            @endif

            @if ($kondisi)
                <dl class="detail-angka">
                    <div class="detail-angka-kotak">
                        <dt>{{ __('Stok') }}</dt>
                        <dd class="num lampu-angka {{ \App\Services\PantauanStokService::kelasLampu($kondisi['status']) }}">{{ $keBeli($kondisi['saldo']) }}</dd>
                        <span class="detail-angka-ket">{{ __('saat ini') }}</span>
                    </div>
                    <div class="detail-angka-kotak">
                        <dt>{{ __('Minimum') }}</dt>
                        <dd class="num">{{ $kondisi['minimum'] > 0 ? $keBeli($kondisi['minimum']) : __('Belum diatur') }}</dd>
                        <span class="detail-angka-ket">{{ __('batas menipis') }}</span>
                    </div>
                    <div class="detail-angka-kotak">
                        <dt>{{ __('Pakai / Hari') }}</dt>
                        <dd class="num">{{ $kondisi['pakai_per_hari'] > 0 ? $keBeli($kondisi['pakai_per_hari']) : '—' }}</dd>
                        <span class="detail-angka-ket">{{ __('rata-rata 7 hari') }}</span>
                    </div>
                    <div class="detail-angka-kotak">
                        <dt>{{ __('Cukup') }}</dt>
                        <dd class="num">{{ $kondisi['cukup_hari'] !== null ? __(':n hari', ['n' => \App\Support\Angka::tampil($kondisi['cukup_hari'], 1)]) : '—' }}</dd>
                        <span class="detail-angka-ket">{{ __('perkiraan') }}</span>
                    </div>
                </dl>
            @else
                <x-kosong gambar="kotak" kecil>{{ __('Bahan ini tidak dipantau di :lokasi.', ['lokasi' => $lokasi->nama]) }}</x-kosong>
            @endif

            <dl class="detail-data">
                <div><dt>{{ __('Nama Bahan') }}</dt><dd>{{ $bahan->nama }}</dd></div>
                <div><dt>{{ __('Kategori') }}</dt><dd>{{ $bahan->kategori?->nama ?? '—' }}</dd></div>
                <div><dt>{{ __('Lokasi') }}</dt><dd>{{ $lokasi->nama }}</dd></div>
                <div>
                    <dt>{{ __('Satuan') }}</dt>
                    <dd class="num">
                        {{ $samaSatuan ? $bahan->satuanDasar->nama : '1 '.$bahan->satuanBeli->nama.' = '.\App\Support\Angka::tampil($bahan->isi_per_satuan_beli).' '.$bahan->satuanDasar->nama }}
                    </dd>
                </div>
                <div><dt>{{ __('Toleransi Selisih') }}</dt><dd class="num">{{ \App\Support\Angka::tampil($bahan->toleransi_persen, 2) }}%</dd></div>
            </dl>

            <div class="detail-status">
                <span class="detail-status-label">{{ __('Status:') }}</span>
                @if ($kondisi)
                    <x-lampu-stok :status="$kondisi['status']" />
                @endif
                <x-master.status :aktif="$bahan->aktif" />
            </div>

            @if ($kondisi && $kondisi['menunggu'] != 0)
                <p class="detail-catatan stok-menunggu">{{ __(':jumlah menunggu persetujuan', ['jumlah' => ($kondisi['menunggu'] > 0 ? '+' : '').$keBeli($kondisi['menunggu'])]) }}</p>
            @endif
            @if ($kondisi && $kondisi['status'] === \App\Services\PantauanStokService::STATUS_MINUS)
                <p class="detail-catatan teks-kurang">{{ __('Stok sistem minus. Cek dengan stock opname.') }}</p>
            @endif

            <h3 class="detail-subjudul">{{ __('Mutasi Terakhir') }}</h3>
            @if ($mutasi->isEmpty())
                <p class="detail-catatan satuan">{{ __('Belum ada pergerakan.') }}</p>
            @else
                <div class="tabel-bungkus detail-tabel">
                    <table class="tabel-kartu tabel-ringkas">
                        <thead>
                            <tr>
                                <th>{{ __('Tanggal') }}</th>
                                <th>{{ __('Kejadian') }}</th>
                                <th class="ka">{{ __('Masuk') }}</th>
                                <th class="ka">{{ __('Keluar') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mutasi as $m)
                                @php $masuk = (float) $m->jumlah > 0; @endphp
                                <tr @class(['baris-menunggu' => $m->status === \App\Models\StokMutasi::STATUS_MENUNGGU])>
                                    <td class="num hp-sembunyi" data-label="">{{ $m->dibuat_pada->translatedFormat('d/m/Y') }}</td>
                                    <td class="kartu-judul" data-label="">
                                        {{ $m->labelJenis() }}
                                        <div class="satuan hp-saja-teks">{{ $m->dibuat_pada->translatedFormat('j M Y') }}</div>
                                    </td>
                                    <td @class(['ka num teks-masuk', 'kartu-utama' => $masuk, 'hp-sembunyi' => ! $masuk]) data-label="">{{ $masuk ? '+'.$keBeli($m->jumlah) : '–' }}</td>
                                    <td @class(['ka num teks-kurang', 'kartu-utama' => ! $masuk, 'hp-sembunyi' => $masuk]) data-label="">{{ $masuk ? '–' : $keBeli($m->jumlah) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="simpan-bar lekat intip-aksi">
            <div class="simpan-aksi">
                <a class="btn" href="{{ route($rute.'.riwayat', [$bahan] + $parameterLokasi) }}">
                    <x-ikon nama="riwayat" />
                    {{ __('Kartu Stok') }}
                </a>
                @if ($bahan->aktif && $aksiStok['ubah'])
                    <a class="btn btn-ubah" href="{{ route($rute.'.ubah', [$bahan] + $parameterLokasi) }}" data-popup data-popup-judul="{{ __('Ubah stok :bahan', ['bahan' => $bahan->nama]) }}">
                        <x-ikon nama="pensil" />
                        {{ __('Ubah Stok') }}
                    </a>
                @endif
                @if ($aksiStok['tambah'])
                    <a class="btn {{ $aksi ? '' : 'btn-merah btn-tambah' }}" href="{{ route($rute.'.tambah', ['bahan' => $bahan->id] + $parameterLokasi) }}" data-popup data-popup-judul="{{ __('Tambah stok :bahan', ['bahan' => $bahan->nama]) }}">
                        <x-ikon nama="plus" />
                        {{ __('Tambah Stok') }}
                    </a>
                @endif
                @if ($aksi)
                    <a class="btn btn-merah" href="{{ $aksi['url'] }}">{{ $aksi['label'] }}</a>
                @endif
            </div>
        </div>
    </section>
@endsection
