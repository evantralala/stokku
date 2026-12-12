{{-- Daftar stock opname satu lokasi. Variabel dari KelolaOpname::index(): $daftar, $rute, $lokasi, $berjalan. --}}
@extends('layouts.app')

@section('segar', 'ya')

@section('judul', __('Opname'))
@section('sub', $lokasi->nama)

@section('aksi')
    @boleh('opname.catat')
        @unless ($berjalan)
            <x-master.tombol-excel :impor="route($rute.'.impor')" :label="__('opname')" />
            <form method="POST" action="{{ route($rute.'.mulai') }}"
                  data-konfirmasi="{{ __('Stok :lokasi dikunci sampai Admin Utama memutuskan hasilnya. Kiriman dan persetujuan untuk lokasi ini ditahan dulu.', ['lokasi' => $lokasi->nama]) }}"
                  data-konfirmasi-judul="{{ __('Mulai Opname?') }}"
                  data-konfirmasi-tombol="{{ __('Ya, Mulai') }}">
                @csrf
                <button type="submit" class="btn btn-merah">
                    <x-ikon nama="plus" />
                    {{ __('Mulai Opname') }}
                </button>
            </form>
        @endunless
    @endboleh
@endsection

@section('content')
    <div class="kartu-grid kartu-grid-master">
        <x-kartu-angka ikon="ceklis" :label="__('Opname')" :angka="$daftar->total()" :ket="__('tercatat di :lokasi', ['lokasi' => $lokasi->nama])" />
        <x-kartu-angka ikon="kunci" :label="__('Sedang Berjalan')" :angka="$berjalan ? __('Ya') : __('Tidak')" :nada="$berjalan ? 'perhatian' : 'baik'"
                       :ket="$berjalan ? __('stok dikunci: :nomor', ['nomor' => $berjalan->nomor]) : __('stok bisa dipakai')" />
    </div>

    @if ($berjalan)
        <div class="kilat kilat-info" role="status">
            <x-ikon nama="peringatan" />
            <p>
                {{ $berjalan->sedangDihitung() ? __('Opname sedang dihitung.') : __('Opname menunggu keputusan Admin Utama.') }} {{ __('Stok dikunci.') }}
                <a class="link" href="{{ route($rute.'.lihat', $berjalan) }}">{{ $berjalan->sedangDihitung() ? __('Lanjut hitung') : __('Lihat') }}</a>
            </p>
        </div>
    @endif

    <section class="panel">
        <x-tabel-dokumen :kolom="['Tanggal', 'Petugas']" :jumlah="__('Bahan')">
            @foreach ($daftar as $o)
                @php [$label, $kelas] = $o->tampilanStatus(); @endphp
                <x-baris-dokumen :href="route($rute.'.lihat', $o)" :nomor="$o->nomor"
                                 :sel="[$o->tanggal->translatedFormat('j M Y'), $o->petugas->nama]"
                                 :label="$label" :kelas="$kelas" :jumlah="__(':n bahan', ['n' => $o->detail_count])" />
            @endforeach
            <x-slot:kosong>{{ __('Belum pernah opname di sini.') }}</x-slot:kosong>
        </x-tabel-dokumen>

        <x-master.halaman :daftar="$daftar" />
    </section>
@endsection
