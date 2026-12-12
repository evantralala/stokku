{{--
    Riwayat stok satu lokasi. Variabel dari PantauStok::mutasi():
      $lokasi, $rute, $tampil ('hari' | 'transaksi' | 'harian'), $periode, $tanggal (tab per hari), $semua (tampilkan semua bahan),
      $filter (arah, jenis, kategori, cari), $perHari (baris RiwayatStokService::perHari),
      $mutasi (paginator StokMutasi, hanya tab transaksi), $dokumen ([mutasi id => ['nomor', 'url']]),
      $pemakaian ([tanggal => ['tanggal', 'baris' => [bahan, pakai, rusak]]]), $pilihanArah, $pilihanJenis,
      $pilihanKategori, $parameterLokasi.
    Tab "Per hari": stok awal, masuk, keluar, dan stok akhir tiap bahan pada satu tanggal (bawaan hari ini), dengan tombol
    hari sebelumnya/berikutnya. Tab "Masuk & keluar": setiap mutasi sah menurut waktu dicatat. Tab "Pemakaian harian":
    pemakaian dapur dan barang rusak per tanggal dokumennya.
--}}
@extends('layouts.app')

@section('segar', 'ya')

@php
    $keBeli = fn ($b, $qty) => \App\Support\Angka::tampil($b->keSatuanBeli($qty)).' '.$b->satuanBeli->nama;
    $hari = $tampil === 'hari';
    $harian = $tampil === 'harian';
    $saring = array_filter(['kategori' => $filter['kategori'], 'cari' => $filter['cari']], fn ($v) => $v !== null && $v !== '');
    $dasar = $parameterLokasi + ['dari' => $periode->dariTanggal(), 'sampai' => $periode->sampaiTanggal()] + $saring;
    $dasarHari = $parameterLokasi + ['tampil' => 'hari', 'tanggal' => $tanggal->toDateString()] + $saring + ($semua ? ['semua' => 1] : []);
    $labelHari = fn ($t) => $t->isToday() ? __('Hari ini') : ($t->isYesterday() ? __('Kemarin') : $t->translatedFormat('l'));
    $keTanggal = fn ($t) => route($rute.'.mutasi', ['tanggal' => $t->toDateString()] + $dasarHari);
@endphp

@section('crumb')
    <a class="link" href="{{ route($rute, $parameterLokasi) }}">{{ __('Stok :lokasi', ['lokasi' => $lokasi->nama]) }}</a>
@endsection
@section('judul', __('Riwayat Stok'))
@section('sub', $lokasi->nama.', '.($hari ? $labelHari($tanggal).', '.$tanggal->translatedFormat('j M Y') : $periode->label()))

@section('aksi')
    <x-tombol-unduh :href="$hari
        ? route($rute.'.mutasi.unduh', $dasarHari)
        : route($rute.'.mutasi.unduh', $dasar + array_filter([
            'tampil' => $tampil,
            'arah'   => $harian ? null : ($filter['arah'] ?: null),
            'jenis'  => $harian ? null : ($filter['jenis'] ?: null),
        ]))" />
@endsection

@section('content')
    <nav class="chip-saring tab-riwayat" aria-label="{{ __('Jenis riwayat') }}">
        <a class="chip" href="{{ route($rute.'.mutasi', $parameterLokasi + ['tampil' => 'hari'] + $saring) }}" @if ($hari) aria-current="true" @endif>{{ __('Per Hari') }}</a>
        <a class="chip" href="{{ route($rute.'.mutasi', $dasar + ['tampil' => 'transaksi']) }}" @if ($tampil === 'transaksi') aria-current="true" @endif>{{ __('Masuk & Keluar') }}</a>
        <a class="chip" href="{{ route($rute.'.mutasi', $dasar + ['tampil' => 'harian']) }}" @if ($harian) aria-current="true" @endif>{{ __('Pemakaian Harian') }}</a>
    </nav>

    @if ($hari)
        @php
            $kemarin = $tanggal->copy()->subDay();
            $besok = $tanggal->copy()->addDay();
            $berubah = $perHari->filter(fn ($r) => $r['masuk'] > 0 || $r['keluar'] > 0)->count();
        @endphp

        <section class="panel pilih-hari">
            <div class="pilih-hari-geser">
                <a class="btn tombol-hari" href="{{ $keTanggal($kemarin) }}" aria-label="{{ __('Hari sebelumnya, :tanggal', ['tanggal' => $kemarin->translatedFormat('j M Y')]) }}">
                    <x-ikon nama="panah-kanan" class="ikon-balik" />
                </a>
                <div class="pilih-hari-label">
                    <strong>{{ $labelHari($tanggal) }}</strong>
                    <span class="satuan">{{ $tanggal->translatedFormat('j F Y') }}</span>
                </div>
                @if ($tanggal->isToday())
                    <span class="btn tombol-hari" aria-disabled="true"><x-ikon nama="panah-kanan" /></span>
                @else
                    <a class="btn tombol-hari" href="{{ $keTanggal($besok) }}" aria-label="{{ __('Hari berikutnya, :tanggal', ['tanggal' => $besok->translatedFormat('j M Y')]) }}">
                        <x-ikon nama="panah-kanan" />
                    </a>
                @endif
            </div>

            <form class="pilih-hari-form" method="GET" action="{{ route($rute.'.mutasi') }}">
                @foreach ($parameterLokasi + ['tampil' => 'hari'] + ($semua ? ['semua' => 1] : []) as $kunci => $nilai)
                    <input type="hidden" name="{{ $kunci }}" value="{{ $nilai }}">
                @endforeach
                <nav class="chip-saring chip-geser" aria-label="{{ __('Tanggal cepat') }}">
                    <a class="chip" href="{{ $keTanggal(today()) }}" @if ($tanggal->isToday()) aria-current="true" @endif>{{ __('Hari Ini') }}</a>
                    <a class="chip" href="{{ $keTanggal(today()->subDay()) }}" @if ($tanggal->isYesterday()) aria-current="true" @endif>{{ __('Kemarin') }}</a>
                </nav>
                <div class="form-grid saring-grid">
                    <x-form.teks name="tanggal" :label="__('Tanggal')" type="date" :value="$tanggal->toDateString()" :max="now()->toDateString()" data-kirim-otomatis />
                    <x-form.pilihan name="kategori" :label="__('Kategori')" :pilihan="$pilihanKategori" :value="$filter['kategori']" :kosong="__('Semua Kategori')" />
                    <x-form.teks name="cari" :label="__('Cari Bahan')" type="search" :value="$filter['cari']" autocomplete="off" :placeholder="__('Nama bahan')" lebar />
                </div>
                <div class="simpan-bar">
                    <div class="simpan-aksi">
                        <button type="submit" class="btn btn-merah">{{ __('Tampilkan') }}</button>
                    </div>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>{{ __(':n bahan berubah', ['n' => $berubah]) }}</h2>
                <nav class="chip-saring" aria-label="{{ __('Bahan yang ditampilkan') }}">
                    <a class="chip" href="{{ route($rute.'.mutasi', \Illuminate\Support\Arr::except($dasarHari, 'semua')) }}" @unless ($semua) aria-current="true" @endunless>{{ __('Yang Berubah') }}</a>
                    <a class="chip" href="{{ route($rute.'.mutasi', $dasarHari + ['semua' => 1]) }}" @if ($semua) aria-current="true" @endif>{{ __('Semua Bahan') }}</a>
                </nav>
            </div>

            <div class="tabel-bungkus">
                <table class="tabel-kartu tabel-per-hari">
                    <thead>
                        <tr>
                            <th>{{ __('Bahan') }}</th>
                            <th class="ka">{{ __('Stok Awal') }}</th>
                            <th class="ka">{{ __('Masuk') }}</th>
                            <th class="ka">{{ __('Keluar') }}</th>
                            <th class="ka">{{ __('Stok Akhir') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perHari->groupBy(fn ($r) => $r['bahan']->kategori_id) as $baris)
                            <tr class="baris-kategori"><th colspan="5">{{ $baris->first()['bahan']->kategori->nama }}</th></tr>
                            @foreach ($baris as $r)
                                @php $b = $r['bahan']; @endphp
                                <tr @class(['baris-diam' => $r['masuk'] == 0 && $r['keluar'] == 0])>
                                    <td class="kartu-judul" data-label="{{ __('Bahan') }}">
                                        <a class="nama-barang" href="{{ route($rute.'.riwayat', [$b] + $parameterLokasi) }}">{{ $b->nama }}</a>
                                        @if ($r['rincian'])
                                            <div class="satuan rincian-hari">
                                                @foreach ($r['rincian'] as $label => $jumlah)
                                                    <span>{{ __($label) }} {{ $jumlah > 0 ? '+' : '' }}{{ \App\Support\Angka::tampil($b->keSatuanBeli($jumlah)) }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="ka num {{ $r['awal'] < 0 ? 'teks-kurang' : '' }}" data-label="{{ __('Stok awal') }}">{{ $keBeli($b, $r['awal']) }}</td>
                                    <td class="ka num teks-masuk" data-label="{{ __('Masuk') }}">{{ $r['masuk'] > 0 ? '+'.$keBeli($b, $r['masuk']) : '—' }}</td>
                                    <td class="ka num teks-kurang" data-label="{{ __('Keluar') }}">{{ $r['keluar'] > 0 ? '-'.$keBeli($b, $r['keluar']) : '—' }}</td>
                                    <td class="ka num stok-akhir {{ $r['akhir'] < 0 ? 'teks-kurang' : '' }}" data-label="{{ __('Stok akhir') }}">{{ $keBeli($b, $r['akhir']) }}</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="kosong">
                                    <x-kosong gambar="grafik">
                                        {{ __('Tidak ada perubahan stok pada :tanggal.', ['tanggal' => $tanggal->translatedFormat('j M Y')]) }}
                                        @unless ($semua)
                                            <a class="link" href="{{ route($rute.'.mutasi', $dasarHari + ['semua' => 1]) }}">{{ __('Lihat stok semua bahan') }}</a>
                                        @endunless
                                    </x-kosong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
    <form class="panel saring-laporan" method="GET" action="{{ route($rute.'.mutasi') }}">
        @foreach ($parameterLokasi + ['tampil' => $tampil] as $kunci => $nilai)
            <input type="hidden" name="{{ $kunci }}" value="{{ $nilai }}">
        @endforeach

        <nav class="chip-saring chip-geser saring-periode" aria-label="{{ __('Periode cepat') }}">
            @foreach (\App\Support\Periode::pilihanCepat() as $label => [$dari, $sampai])
                <a class="chip" href="{{ route($rute.'.mutasi', ['dari' => $dari, 'sampai' => $sampai, 'tampil' => $tampil] + $dasar) }}"
                   @if ($periode->dariTanggal() === $dari && $periode->sampaiTanggal() === $sampai) aria-current="true" @endif>{{ __($label) }}</a>
            @endforeach
        </nav>

        <div class="form-grid saring-grid">
            <x-form.teks name="dari" :label="__('Dari')" type="date" :value="$periode->dariTanggal()" :max="now()->toDateString()" />
            <x-form.teks name="sampai" :label="__('Sampai')" type="date" :value="$periode->sampaiTanggal()" :max="now()->toDateString()" />
            @unless ($harian)
                <x-form.pilihan name="arah" :label="__('Masuk / Keluar')" :pilihan="$pilihanArah" :value="$filter['arah']" :kosong="__('Semua')" />
                <x-form.pilihan name="jenis" :label="__('Jenis')" :pilihan="$pilihanJenis" :value="$filter['jenis']" :kosong="__('Semua Jenis')" />
            @endunless
            <x-form.pilihan name="kategori" :label="__('Kategori')" :pilihan="$pilihanKategori" :value="$filter['kategori']" :kosong="__('Semua Kategori')" />
            <x-form.teks name="cari" :label="__('Cari Bahan')" type="search" :value="$filter['cari']" autocomplete="off" :placeholder="__('Nama bahan')" />
        </div>

        <div class="simpan-bar">
            <div class="simpan-aksi">
                <button type="submit" class="btn btn-merah">{{ __('Tampilkan') }}</button>
            </div>
        </div>
    </form>

    @if ($harian)
        @forelse ($pemakaian as $hariPakai)
            <section class="panel">
                <div class="panel-head">
                    <h2>{{ $hariPakai['tanggal']->translatedFormat('l, j M Y') }}</h2>
                    <span class="satuan">{{ __(':n bahan', ['n' => $hariPakai['baris']->count()]) }}</span>
                </div>
                <div class="tabel-bungkus">
                    <table class="tabel-kartu tabel-ringkas">
                        <thead>
                            <tr>
                                <th>{{ __('Bahan') }}</th>
                                <th class="ka">{{ __('Dipakai') }}</th>
                                <th class="ka">{{ __('Rusak') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hariPakai['baris'] as $r)
                                <tr>
                                    <td class="kartu-judul" data-label="{{ __('Bahan') }}">
                                        <a class="nama-barang" href="{{ route($rute.'.riwayat', [$r['bahan']] + $parameterLokasi) }}">{{ $r['bahan']->nama }}</a>
                                    </td>
                                    <td class="ka num" data-label="{{ __('Dipakai') }}">{{ $r['pakai'] > 0 ? $keBeli($r['bahan'], $r['pakai']) : '—' }}</td>
                                    <td class="ka num {{ $r['rusak'] > 0 ? 'teks-kurang' : '' }}" data-label="{{ __('Rusak') }}">{{ $r['rusak'] > 0 ? $keBeli($r['bahan'], $r['rusak']) : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <section class="panel">
                <x-kosong gambar="grafik">{{ __('Belum ada pemakaian atau barang rusak di periode ini.') }}</x-kosong>
            </section>
        @endforelse
    @else
        <section class="panel">
            <div class="tabel-bungkus">
                <table class="tabel-kartu">
                    <thead>
                        <tr>
                            <th>{{ __('Bahan') }}</th>
                            <th>{{ __('Kejadian') }}</th>
                            <th>{{ __('Dokumen') }}</th>
                            <th class="ka">{{ __('Masuk / Keluar') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mutasi as $m)
                            @php $doc = $dokumen[$m->id] ?? ['nomor' => '—', 'url' => null]; @endphp
                            <tr>
                                <td class="kartu-judul" data-label="{{ __('Bahan') }}">
                                    <a class="nama-barang" href="{{ route($rute.'.riwayat', [$m->bahanBaku] + $parameterLokasi) }}">{{ $m->bahanBaku->nama }}</a>
                                    <div class="satuan">{{ $m->dibuat_pada->translatedFormat('j M Y, H.i') }}, {{ $m->pembuat?->nama ?? __('Sistem') }}</div>
                                </td>
                                <td data-label="{{ __('Kejadian') }}">{{ $m->labelJenis() }}</td>
                                <td class="num" data-label="{{ __('Dokumen') }}">
                                    @if ($doc['url'])
                                        <a class="link" href="{{ $doc['url'] }}">{{ $doc['nomor'] }}</a>
                                    @else
                                        {{ $doc['nomor'] }}
                                    @endif
                                </td>
                                <td class="ka num {{ (float) $m->jumlah < 0 ? 'teks-kurang' : 'teks-masuk' }}" data-label="{{ __('Masuk / keluar') }}">
                                    {{ (float) $m->jumlah > 0 ? '+' : '' }}{{ $keBeli($m->bahanBaku, $m->jumlah) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="kosong"><x-kosong gambar="grafik">{{ __('Belum ada barang masuk atau keluar di periode ini.') }}</x-kosong></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-master.halaman :daftar="$mutasi" />
        </section>
    @endif
    @endif
@endsection
