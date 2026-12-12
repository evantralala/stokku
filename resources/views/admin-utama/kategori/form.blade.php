{{-- Form tambah / ubah kategori bahan. Variabel dari KategoriController::dataForm(). --}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route($rute) }}">{{ __('Kategori bahan') }}</a>
@endsection
@section('judul', $item ? __('Ubah Kategori') : __('Tambah Kategori'))
@section('sub', $item?->nama ?? '')

@section('content')
    <div class="isi-master" data-popup-isi data-popup-ukuran="pendek">
        <form class="panel" method="POST"
              action="{{ $item ? route($rute.'.perbarui', $item) : route($rute.'.simpan') }}" novalidate>
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="form-grid">
                <x-form.teks name="nama" :label="__('Nama Kategori')" :value="$item?->nama" wajib
                             :maxlength="$maksNama" autocomplete="off" :placeholder="__('Contoh: Sayur')" />

                <x-isian-jumlah name="urutan" :label="__('Urutan Tampil')" :value="$item?->urutan ?? $urutanBerikutnya" wajib
                                maxlength="4" :bantu="__('Kecil tampil lebih dulu.')" />
            </div>

            <x-form.simpan :batal="route($rute)"
                           :label="$item ? __('Simpan Perubahan') : __('Simpan Kategori')"
                           :tambah-lagi="! $item" />
        </form>

        @if ($item)
            <x-master.kelola :rute="$rute" :item="$item" :label="__('kategori bahan')" :bisa-dihapus="$bisaDihapus"
                             :dampak="__('tidak muncul di pilihan kategori saat menambah bahan baku')" />
        @endif
    </div>
@endsection