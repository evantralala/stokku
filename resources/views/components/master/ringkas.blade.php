{{--
    Kartu angka di atas daftar data master: total, aktif, tidak aktif, lalu kartu tambahan halaman itu (slot).
    Prop: label (mis. "bahan baku"), aktif, nonaktif (jumlah), ikon (ikon kartu total).
--}}
@props(['label', 'aktif', 'nonaktif', 'ikon' => 'kotak'])

<div {{ $attributes->class(['kartu-grid', 'kartu-grid-master']) }}>
    <x-kartu-angka warna="ungu" :ikon="$ikon" :label="__('Total :label', ['label' => __($label)])" :angka="$aktif + $nonaktif" :ket="__(':n aktif terdaftar', ['n' => $aktif])" />
    <x-kartu-angka warna="hijau" ikon="ceklis" :label="__('Status Aktif')" :angka="$aktif" nada="baik" :ket="__('muncul di pilihan transaksi')" />
    <x-kartu-angka warna="biru" ikon="kunci" :label="__('Tidak Aktif')" :angka="$nonaktif" :ket="__('disimpan untuk riwayat')" />
    {{ $slot }}
</div>
