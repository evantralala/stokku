{{-- Form tambah / ubah menu. Variabel dari MenuController::dataForm(). --}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route($rute) }}">{{ __('Menu') }}</a>
@endsection
@section('judul', $item ? __('Ubah Menu') : __('Tambah Menu'))
@section('sub', $item?->nama ?? '')

@section('aksi')
    @if ($item)
        <a class="btn" href="{{ route($rute.'.resep', $item) }}">{{ __('Lihat Resep') }}</a>
    @endif
@endsection

@section('content')
    <div class="isi-master" data-popup-isi data-popup-ukuran="panjang">
        @unless ($pilihanKategori)
            <div class="kilat kilat-info" role="status">
                <x-ikon nama="peringatan" />
                <p>{{ __('Belum ada kategori menu.') }} <a class="link" href="{{ route('admin-utama.kategori-menu.tambah') }}" data-popup>{{ __('Tambah dulu') }}</a></p>
            </div>
        @endunless

        <form class="panel" method="POST"
              action="{{ $item ? route($rute.'.perbarui', $item) : route($rute.'.simpan') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="form-grid">
                <x-form.teks name="nama" :label="__('Nama Menu')" :value="$item?->nama" wajib lebar
                             :maxlength="$maks['nama']" autocomplete="off" :placeholder="__('Contoh: Shoyu Ramen')" />

                <x-form.foto :src="$item?->urlFoto()" :nama="$item?->nama ?? ''" />

                <x-form.pilihan name="kategori_menu_id" :label="__('Kategori Menu')" :pilihan="$pilihanKategori"
                                :value="$item?->kategori_menu_id" :kosong="__('Pilih Kategori')" wajib />
            </div>

            <x-form.simpan :batal="route($rute)"
                           :label="$item ? __('Simpan Perubahan') : __('Simpan & Isi Resep')"
                           :tambah-lagi="! $item" />
        </form>

        @if ($item)
            <x-master.kelola :rute="$rute" :item="$item" :label="__('menu')" :bisa-dihapus="$bisaDihapus"
                             :dampak="__('tidak muncul di form penjualan harian')" />
        @endif
    </div>
@endsection
