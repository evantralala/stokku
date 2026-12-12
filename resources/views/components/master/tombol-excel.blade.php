{{--
    Tombol Impor & Ekspor Excel (gaya Majoo). Prop: master (kunci di DaftarExcelMaster), atau impor & ekspor (alamat langsung).
    label (opsional) ditambahkan di belakang teks tombol, mis. "resep" menjadi "Impor resep".
    Impor dibuka sebagai popup; ekspor langsung mengunduh isi sekarang.
--}}
@props(['master' => null, 'impor' => null, 'ekspor' => null, 'label' => null])

@php
    if ($master !== null) {
        $impor ??= \App\Services\Impor\DaftarExcelMaster::layanan($master)->bisaImpor() ? route('admin-utama.excel.unggah', $master) : null;
        $ekspor ??= route('admin-utama.excel.ekspor', $master);
    }
    $labelJudul = $label ? \App\Support\Teks::judul(__($label)) : null;
@endphp

@if ($impor)
    <a class="btn tombol-excel" href="{{ $impor }}" data-popup data-popup-judul="{{ $labelJudul ? __('Impor :label dari Excel', ['label' => $labelJudul]) : __('Impor dari Excel') }}" aria-label="{{ $labelJudul ? __('Impor :label dari Excel', ['label' => $labelJudul]) : __('Impor dari Excel') }}">
        <x-ikon nama="keluar" />
        <span>{{ $labelJudul ? __('Impor :label', ['label' => $labelJudul]) : __('Impor') }}</span>
    </a>
@endif
@if ($ekspor)
    <a class="btn tombol-excel" href="{{ $ekspor }}" download aria-label="{{ $labelJudul ? __('Ekspor :label ke Excel', ['label' => $labelJudul]) : __('Ekspor ke Excel') }}">
        <x-ikon nama="masuk" />
        <span>{{ $labelJudul ? __('Ekspor :label', ['label' => $labelJudul]) : __('Ekspor') }}</span>
    </a>
@endif
