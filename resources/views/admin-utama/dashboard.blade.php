{{--
    Dashboard Admin Utama (HP dan laptop). Variabel dari AdminUtama\DashboardController:
      $peringatan (null bila modul peringatan dini mati), $ringkasan, $jumlahLampu, $kirimanJalan, $pilihanTingkat, $maksPeringatan,
      $antrean (baris AntreanPersetujuanService), $jumlahWajar, $jumlahMendesak, $maksAntrean, $pilihanJenis.
    $jumlah dan $pengguna dari LayoutComposer.
    Urutan: banner sapaan, kartu angka, grafik pergerakan (kiri) + donat kondisi stok semua lokasi (kanan), antrean persetujuan,
    lalu kondisi per lokasi (kiri) dan peringatan dini (kanan). HP & tablet: satu kolom dengan urutan yang sama.
--}}
@extends('layouts.app')

@php
    $lampu = \App\Services\PantauanStokService::class;
    $merah = $jumlahLampu[$lampu::LAMPU_MERAH];
    $kuning = $jumlahLampu[$lampu::LAMPU_KUNING];
    $lokasiBermasalah = $ringkasan->filter(fn ($r) => $r['lampu'][$lampu::LAMPU_MERAH] + $r['lampu'][$lampu::LAMPU_KUNING] > 0)->count();
    $peringatanTinggi = $peringatan?->where('tingkat', \App\Services\PeringatanDiniService::TINGKAT_TINGGI)->count() ?? 0;
@endphp

@section('judul', __('Dashboard'))
@section('segar', 'ya')
@section('sub', now()->translatedFormat('l, j F Y'))

@section('aksi')
    <a class="btn" href="{{ route('admin-utama.impor-sekaligus') }}" data-popup>
        <x-ikon nama="keluar" />
        <span>{{ __('Impor Sekaligus') }}</span>
    </a>
@endsection

@section('content')
    @include('dashboard._sapaan', [
        'ruteCari' => \App\View\MenuSidebar::ruteCari($pengguna),
        'ringkas'  => __(':lokasi lokasi aktif, :habis bahan habis, :menipis menipis, :dokumen dokumen menunggu keputusan.', ['lokasi' => $ringkasan->count(), 'habis' => $merah, 'menipis' => $kuning, 'dokumen' => $antrean->count()]),
    ])

    <div class="kartu-grid">
        <x-kartu-angka warna="ungu" ikon="ceklis" :label="__('Menunggu Keputusan')" :angka="$antrean->count()" :tautan="route('admin-utama.persetujuan')"
                       :nada="$jumlahMendesak > 0 ? 'bahaya' : ($antrean->isNotEmpty() ? 'perhatian' : 'baik')"
                       :ket="$antrean->isEmpty() ? __('Semua beres') : ($jumlahMendesak > 0 ? __(':n mendesak', ['n' => $jumlahMendesak]) : __(':n wajar', ['n' => $jumlahWajar]))" />
        @if ($peringatan !== null)
            <x-kartu-angka warna="jingga" ikon="peringatan" :label="__('Peringatan')" :angka="$peringatan->count()"
                           :nada="$peringatanTinggi > 0 ? 'bahaya' : ($peringatan->isNotEmpty() ? 'perhatian' : 'baik')"
                           :ket="$peringatanTinggi > 0 ? __(':n perlu segera', ['n' => $peringatanTinggi]) : null"
                           :tautan="$peringatan->isNotEmpty() ? '#peringatan-dini' : null" />
        @endif
        <x-kartu-angka ikon="kotak" :label="__('Stok Habis / Menipis')" :angka="$merah.' / '.$kuning" :tautan="route('admin-utama.stok')"
                       :nada="$merah > 0 ? 'bahaya' : ($kuning > 0 ? 'perhatian' : 'baik')"
                       :ket="$lokasiBermasalah > 0 ? __('di :n lokasi', ['n' => $lokasiBermasalah]) : __('Semua aman')" />
        <x-kartu-angka warna="biru" ikon="truk" :label="__('Kiriman di Jalan')" :angka="$kirimanJalan" :tautan="route('admin-utama.kiriman')" />
    </div>

    <div class="dasbor-grafik">
        <x-grafik.pergerakan />
        <x-grafik.kondisi :jumlah="$jumlahLampu" jangkar="#ringkasan-lokasi" :judul="__('Kondisi Stok')" :sub="__('Gabungan semua lokasi')" />
    </div>

    <x-grafik.penjualan :pilihan-lokasi="\App\Models\Cabang::query()->cabang()->orderBy('nama')->pluck('nama', 'id')" />

    <section class="panel" id="antrean-persetujuan">
        <div class="panel-head">
            <h2><x-ikon-judul nama="ceklis" />{{ __('Antrean Persetujuan') }} <span class="num">{{ $antrean->count() }}</span></h2>
        </div>

        @if ($antrean->isEmpty())
            <x-kosong gambar="selesai" kecil>{{ __('Semua sudah diputuskan.') }}</x-kosong>
        @else
            @include('admin-utama.persetujuan._tabel-antrean', ['daftar' => $antrean->take($maksAntrean), 'pilih' => $jumlahWajar > 0 ? 'pilih-setujui' : null])
            @if ($jumlahWajar > 0)
            <x-pilih.bilah id="pilih-setujui" :action="route('admin-utama.persetujuan.wajar.setujui')" :tombol="__('Setujui yang Dicentang')" hijau
                           :konfirmasi="__('Semua dokumen wajar yang dicentang disetujui sekaligus dan tidak bisa diubah lagi.')"
                           :judul-konfirmasi="__('Setujui yang Dicentang?')" :tombol-konfirmasi="__('Ya, Setujui')" />
            @endif
            <div class="panel-kaki">
                <a class="link" href="{{ route('admin-utama.persetujuan') }}">
                    {{ $antrean->count() > $maksAntrean ? __('Lihat semua (:n)', ['n' => $antrean->count()]) : __('Buka Persetujuan') }}
                </a>
            </div>
        @endif
    </section>

    <div class="dasbor-dua">
        <section class="panel" id="ringkasan-lokasi">
            <div class="panel-head">
                <h2><x-ikon-judul nama="lokasi" />{{ __('Ringkasan per Lokasi') }}</h2>
                <div class="kanan"><a class="link" href="{{ route('admin-utama.stok') }}">{{ __('Buka stok') }}</a></div>
            </div>
            <div class="tabel-bungkus">
                <table class="tabel-kartu tabel-ringkas tabel-dokumen tabel-lokasi">
                    <thead>
                        <tr>
                            <th>{{ __('Lokasi') }}</th>
                            <th>{{ __('Kondisi Stok') }}</th>
                            <th>{{ __('Penjualan Hari Ini') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ringkasan as $r)
                            @php
                                $perhatian = \Illuminate\Support\Arr::except($r['lampu'], $lampu::LAMPU_HIJAU);
                                $total = max(1, array_sum($r['lampu']));
                            @endphp
                            <tr>
                                <td class="kartu-judul" data-label="{{ __('Lokasi') }}">
                                    <a class="tautan-baris nama-barang" href="{{ route('admin-utama.stok', ['lokasi' => $r['lokasi']->id]) }}">{{ $r['lokasi']->nama }}</a>
                                    <span class="barang-ket">{{ $r['lokasi']->isPusat() ? __('Gudang Pusat') : __('Cabang') }}@if ($r['lokasi']->opname_aktif), {{ __('sedang opname') }}@endif</span>
                                </td>
                                <td class="kartu-lebar" data-label="">
                                    <span class="batang-lampu" aria-hidden="true">
                                        @foreach ($r['lampu'] as $l => $n)
                                            <span class="{{ $lampu::TAMPILAN_LAMPU[$l][1] }}" style="width: {{ round($n / $total * 100, 1) }}%"></span>
                                        @endforeach
                                    </span>
                                    <x-ringkas-lampu class="satuan" :jumlah="array_sum($perhatian) > 0 ? $perhatian : $r['lampu']" />
                                </td>
                                <td class="kartu-utama" data-label="">
                                    @if ($r['lokasi']->isPusat())
                                        <span class="satuan">—</span>
                                    @elseif ($r['porsiHariIni'] !== null)
                                        <span class="badge b-setuju">{{ __(':n porsi', ['n' => \App\Support\Angka::tampil($r['porsiHariIni'])]) }}</span>
                                    @elseif ($r['liburHariIni'])
                                        <span class="badge b-pasif">{{ __('Libur') }}</span>
                                    @else
                                        <span class="badge b-tolak">{{ __('Belum Dicatat') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="kosong">
                                    <x-kosong gambar="kotak" kecil>
                                        {{ __('Belum ada lokasi.') }} <a class="link" href="{{ route('admin-utama.lokasi.tambah') }}" data-popup>{{ __('Tambah lokasi') }}</a>
                                    </x-kosong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if ($peringatan !== null)
            <section class="panel" id="peringatan-dini">
                <div class="panel-head">
                    <h2><x-ikon-judul nama="peringatan" />{{ __('Peringatan') }} <span class="num">{{ $peringatan->count() }}</span></h2>
                </div>

                @forelse ($peringatan->take($maksPeringatan) as $p)
                    @include('dashboard._peringatan')
                @empty
                    <x-kosong gambar="selesai" kecil>{{ __('Aman, tidak ada yang perlu dicek.') }}</x-kosong>
                @endforelse

                @if ($peringatan->count() > $maksPeringatan)
                    <details class="peringatan-lain">
                        <summary>{{ __(':n peringatan lain', ['n' => $peringatan->count() - $maksPeringatan]) }}</summary>
                        @foreach ($peringatan->slice($maksPeringatan) as $p)
                            @include('dashboard._peringatan')
                        @endforeach
                    </details>
                @endif
            </section>
        @endif
    </div>
@endsection
