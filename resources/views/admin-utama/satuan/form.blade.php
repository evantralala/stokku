{{-- Form tambah / ubah satuan. Variabel dari SatuanController::dataForm(). --}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route($rute) }}">{{ __('Satuan') }}</a>
@endsection
@section('judul', $item ? __('Ubah Satuan') : __('Tambah Satuan'))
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
                <x-form.teks name="nama" :label="__('Nama Satuan')" :value="$item?->nama" wajib
                             :maxlength="$maksNama" autocomplete="off" autocapitalize="none"
                             :bantu="$item ? __('Langsung berubah di semua bahan yang memakainya.') : __('Mis. gram, kg, pcs.')"
                             :placeholder="__('gram')" />
            </div>

            <x-form.simpan :batal="route($rute)"
                           :label="$item ? __('Simpan Perubahan') : __('Simpan Satuan')"
                           :tambah-lagi="! $item" />
        </form>

        @if ($item)
            <x-master.kelola :rute="$rute" :item="$item" :label="__('satuan')" :bisa-dihapus="$bisaDihapus"
                             :dampak="__('tidak muncul di pilihan satuan saat menambah bahan baku')" />
        @endif
    </div>
@endsection