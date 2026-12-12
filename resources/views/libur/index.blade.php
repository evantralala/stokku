{{--
    Hari libur semua cabang (Admin Pusat). Variabel dari LiburController@index: $daftar (paginasi PenjualanLibur),
    $rute (pusat.libur), $bolehCatat (hak akses Libur Cabang: catat).
--}}
@extends('layouts.app')

@section('judul', __('Libur Cabang'))
@section('sub', __('Hari tanpa penjualan yang tidak diingatkan'))

@if ($bolehCatat)
    @section('aksi')
        <a class="btn btn-merah" href="{{ route($rute.'.catat') }}" data-popup>
            <x-ikon nama="plus" />
            {{ __('Tandai Libur') }}
        </a>
    @endsection
@endif

@section('content')
    <section class="panel">
        <div class="tabel-bungkus">
            <table class="tabel-kartu tabel-ringkas tabel-dokumen">
                <thead>
                    <tr>
                        <th>{{ __('Tanggal') }}</th>
                        <th>{{ __('Cabang') }}</th>
                        <th>{{ __('Pencatat') }}</th>
                        <th class="ka">{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $libur)
                        @include('libur._baris', ['libur' => $libur, 'tampilCabang' => true, 'kolomSisa' => 1, 'ruteHapus' => $bolehCatat ? $rute.'.hapus' : null])
                    @empty
                        <tr><td colspan="4" class="kosong"><x-kosong gambar="dokumen">{{ __('Belum ada hari libur.') }}</x-kosong></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
