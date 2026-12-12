{{--
    Catatan penjualan harian semua cabang (Admin Utama). Variabel dari AdminUtama\PenjualanController@index:
      $daftar (paginasi), $baris (isi halaman ini ditambah hari libur), $pilihanLokasi ([id => nama cabang]),
      $lokasi (id cabang yang disaring, atau null), $ruteLibur (admin-utama.libur / pusat.libur, null bila tidak boleh).
--}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route('admin-utama.laporan.penjualan') }}">{{ __('Laporan Penjualan') }}</a>
@endsection
@section('judul', __('Catatan Penjualan'))
@section('sub', __('Buka catatan untuk melihat atau membetulkan porsi'))

@if ($ruteLibur)
    @section('aksi')
        <a class="btn" href="{{ route($ruteLibur.'.catat', array_filter(['cabang' => $lokasi])) }}" data-popup>
            <x-ikon nama="kalender" />
            {{ __('Tandai Libur') }}
        </a>
    @endsection
@endif

@section('content')
    @if ($pilihanLokasi->count() > 1)
        <nav class="chip-saring chip-geser" aria-label="{{ __('Saring cabang') }}">
            <a class="chip" href="{{ route('admin-utama.penjualan') }}"{!! $lokasi === null ? ' aria-current="true"' : '' !!}>{{ __('Semua Cabang') }}</a>
            @foreach ($pilihanLokasi as $id => $nama)
                <a class="chip" href="{{ route('admin-utama.penjualan', ['lokasi' => $id]) }}"{!! $lokasi === $id ? ' aria-current="true"' : '' !!}>{{ $nama }}</a>
            @endforeach
        </nav>
    @endif

    <section class="panel">
        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas tabel-dokumen">
                <thead>
                    <tr>
                        <th>{{ __('Tanggal') }}</th>
                        <th>{{ __('Cabang') }}</th>
                        <th>{{ __('Pencatat') }}</th>
                        <th class="ka">{{ __('Menu') }}</th>
                        <th class="ka">{{ __('Porsi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($baris as $p)
                        @if ($p instanceof \App\Models\PenjualanLibur)
                            @include('libur._baris', ['libur' => $p, 'tampilCabang' => true, 'kolomSisa' => 2, 'ruteHapus' => $ruteLibur ? $ruteLibur.'.hapus' : null])
                            @continue
                        @endif
                        <tr>
                            <td class="kartu-judul" data-label="{{ __('Tanggal') }}">
                                <a class="tautan-baris nama-barang" href="{{ route('admin-utama.penjualan.lihat', $p) }}">{{ $p->tanggal->translatedFormat('l, j M Y') }}</a>
                            </td>
                            <td data-label="">{{ $p->cabang->nama }}</td>
                            <td data-label="">{{ $p->namaPencatat() }}</td>
                            <td class="ka num" data-label="">{{ __(':n menu', ['n' => $p->detail_count]) }}</td>
                            <td class="ka num kartu-utama" data-label="">{{ __(':n porsi', ['n' => \App\Support\Angka::tampil($p->total_porsi ?? 0)]) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="kosong"><x-kosong gambar="dokumen">{{ __('Belum ada penjualan yang dicatat.') }}</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
