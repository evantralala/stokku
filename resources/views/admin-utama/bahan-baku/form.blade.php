{{-- Form tambah / ubah bahan baku. Variabel dari BahanBakuController::dataForm(). --}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route($rute) }}">{{ __('Bahan baku') }}</a>
@endsection
@section('judul', $item ? __('Ubah Bahan Baku') : __('Tambah Bahan Baku'))
@section('sub', $item?->nama ?? '')

@section('content')
    <div class="isi-master" data-popup-isi data-popup-ukuran="panjang">
        @if (! $pilihanKategori || ! $pilihanSatuan)
            <div class="kilat kilat-info" role="status">
                <x-ikon nama="peringatan" />
                <p>
                    @if (! $pilihanKategori && ! $pilihanSatuan)
                        {!! __('Isi dulu :kategori dan :satuan sebelum menambah bahan baku.', ['kategori' => '<a class="link" href="'.e(route('admin-utama.kategori.tambah')).'" data-popup>'.e(__('kategori bahan')).'</a>', 'satuan' => '<a class="link" href="'.e(route('admin-utama.satuan.tambah')).'" data-popup>'.e(__('satuan')).'</a>']) !!}
                    @elseif (! $pilihanKategori)
                        {!! __('Isi dulu :kategori sebelum menambah bahan baku.', ['kategori' => '<a class="link" href="'.e(route('admin-utama.kategori.tambah')).'" data-popup>'.e(__('kategori bahan')).'</a>']) !!}
                    @else
                        {!! __('Isi dulu :satuan sebelum menambah bahan baku.', ['satuan' => '<a class="link" href="'.e(route('admin-utama.satuan.tambah')).'" data-popup>'.e(__('satuan')).'</a>']) !!}
                    @endif
                </p>
            </div>
        @endif

        <form class="panel" method="POST"
              action="{{ $item ? route($rute.'.perbarui', $item) : route($rute.'.simpan') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="form-grid">
                <x-form.teks name="nama" :label="__('Nama Bahan')" :value="$item?->nama" wajib lebar
                             :maxlength="$maks['nama']" autocomplete="off" :placeholder="__('Contoh: Daun bawang')" />

                <x-form.teks name="nama_lain" :label="__('Nama Lain')" :value="$item?->nama_lain" lebar maxlength="500" autocomplete="off"
                             :placeholder="__('Opsional, pisahkan dengan koma. Contoh: telor, egg')" />

                <x-form.foto :src="$item?->urlFoto()" :nama="$item?->nama ?? ''" />

                <x-form.pilihan name="kategori_id" :label="__('Kategori')" :pilihan="$pilihanKategori"
                                :value="$item?->kategori_id" :kosong="__('Pilih Kategori')" wajib />

                <x-form.pilihan name="satuan_id" :label="__('Satuan')" :pilihan="$pilihanSatuan"
                                :value="$item?->satuan_beli_id" :kosong="__('Pilih Satuan')" wajib
                                :bantu="$satuanTerkunci ? __('Sudah punya stok, hanya bisa diganti ke satuan sejenis (mis. kg ke gram).') : __('Untuk kg dan liter, resep ditulis dalam gram dan ml.')" />

                <x-isian-jumlah name="toleransi_persen" :label="__('Toleransi Selisih')" desimal satuan="%" maxlength="6" wajib
                                :value="\App\Support\Angka::isian($item?->toleransi_persen ?? $toleransiBawaan, 2)"
                                :bantu="__('Selisih di bawah ini dianggap wajar.')" />
            </div>

            <x-form.simpan :batal="route($rute)"
                           :label="$item ? __('Simpan Perubahan') : __('Simpan Bahan')"
                           :tambah-lagi="! $item" />
        </form>

        @if ($item)
            <x-master.kelola :rute="$rute" :item="$item" :label="__('bahan baku')" :bisa-dihapus="$bisaDihapus"
                             :dampak="__('tidak muncul di pilihan bahan pada transaksi baru')" />
        @endif
    </div>
@endsection
