{{--
    Kiriman yang datang ke lokasi ini (cabang, atau Gudang Pusat untuk retur). Variabel dari KelolaTerimaBarang::index: $daftar, $rute, $lokasi.
    Kiriman yang belum diterima bisa dicentang lalu diterima sekaligus "sesuai semua" lewat bilah bawah.
--}}
@extends('layouts.app')

@section('judul', __('Terima Barang'))
@section('segar', 'ya')

@section('aksi')
    <x-tombol-unduh :href="route($rute.'.unduh')" periode />
@endsection

@section('content')
    <div class="kartu-grid kartu-grid-master">
        <x-kartu-angka ikon="masuk" :label="__('Kiriman Masuk')" :angka="$daftar->total()" :ket="__('ke lokasi ini')" />
        <x-kartu-angka ikon="ceklis" :label="__('Belum Diterima')" :angka="$daftar->getCollection()->filter->menungguDiterima()->count()"
                       :nada="$daftar->getCollection()->contains(fn ($k) => $k->menungguDiterima()) ? 'perhatian' : 'baik'" :ket="__('di halaman ini')" />
    </div>

    <section class="panel">
        @php $adaMenunggu = $daftar->getCollection()->contains(fn ($k) => $k->menungguDiterima()); @endphp
        <x-tabel-dokumen :kolom="['Dari', 'Dikirim']" :pilih="$adaMenunggu ? 'pilih-terima' : null">
            @foreach ($daftar as $k)
                @php [$label, $kelas] = $k->tampilanStatus(); @endphp
                <x-baris-dokumen :href="route($rute.'.lihat', $k)" :nomor="$k->nomor"
                                 :sel="[$k->dariCabang?->nama, $k->dikirim_pada?->translatedFormat('j M, H.i')]"
                                 :label="$label" :kelas="$kelas" :jumlah="__(':n barang', ['n' => $k->detail_count])"
                                 :sorot="$k->menungguDiterima() ? __('Hitung sekarang') : null"
                                 :popup="$k->menungguDiterima() ? 'panjang' : null"
                                 :pilih="! $adaMenunggu ? null : ($k->menungguDiterima() ? ['form' => 'pilih-terima', 'name' => 'kiriman[]', 'value' => $k->id] : [])" />
            @endforeach
            <x-slot:kosong>{{ __('Belum ada kiriman.') }}</x-slot:kosong>
        </x-tabel-dokumen>

        <x-master.halaman :daftar="$daftar" />

        @if ($adaMenunggu)
            <x-pilih.bilah id="pilih-terima" :action="route($rute.'.banyak.simpan')" :tombol="__('Terima yang Dicentang')" hijau
                           :konfirmasi="__('Semua barang di kiriman yang dicentang dianggap sesuai dan masuk ke stok :lokasi. Ada yang kurang atau rusak? Buka kiriman itu dan pilih Ada yang Beda.', ['lokasi' => $lokasi->nama])"
                           :judul-konfirmasi="__('Terima Kiriman yang Dicentang?')" :tombol-konfirmasi="__('Ya, Terima')" />
        @endif
    </section>
@endsection
