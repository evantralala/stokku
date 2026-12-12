{{--
    Form kirim barang dari cabang. Variabel dari KirimBarangController::create():
      $lokasi, $baris, $pilihanTujuan ([id => nama]; Gudang Pusat ditandai "retur"), $infoBahan, $dataBahan, $maksCatatan
    Tanpa persetujuan: stok cabang langsung berkurang saat disimpan, lokasi tujuan menghitung barang saat tiba.
--}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route('cabang.kirim-barang') }}">{{ __('Kirim barang') }}</a>
@endsection
@section('judul', __('Kirim Barang'))
@section('sub', __('Dari :lokasi', ['lokasi' => $lokasi->nama]))

@section('content')
    @php $daftarBaris = old('baris', $baris); @endphp

    <form class="panel tanpa-potong" method="POST" action="{{ route('cabang.kirim-barang.simpan') }}" novalidate data-form-info-stok data-popup-isi
          data-konfirmasi="{{ __('Stok :lokasi langsung berkurang. Cetak surat jalan setelah disimpan untuk dibawa bersama barang.', ['lokasi' => $lokasi->nama]) }}"
          data-konfirmasi-judul="{{ __('Kirim Barang Sekarang?') }}"
          data-konfirmasi-tombol="{{ __('Ya, Kirim') }}">
        @csrf

        <script type="application/json" id="data-bahan">@json($dataBahan)</script>

        <div class="form-grid">
            @if ($pilihanTujuan === [])
                <p class="pesan-galat lebar" role="alert">{{ __('Belum ada lokasi tujuan yang aktif. Hubungi Admin Utama.') }}</p>
            @else
                <x-form.pilihan name="ke_cabang_id" :label="__('Tujuan')" :pilihan="$pilihanTujuan" :kosong="__('Pilih Tujuan')" wajib />
            @endif
        </div>

        <fieldset class="kelompok-isian" data-baris-dinamis data-baris-berikutnya="{{ count($daftarBaris) ? max(array_keys($daftarBaris)) + 1 : 0 }}">
            <legend>{{ __('Bahan yang Dikirim') }}</legend>

            @error('baris')
                <p class="pesan-galat baris-galat" role="alert">{{ $message }}</p>
            @enderror

            <div class="daftar-baris" data-daftar-baris>
                @foreach ($daftarBaris as $i => $b)
                    @include('cabang.kirim-barang._baris', ['i' => $i, 'baris' => $b])
                @endforeach
            </div>

            <template data-templat-baris>
                @include('cabang.kirim-barang._baris', ['i' => '__i__', 'baris' => []])
            </template>

            <x-tempel-daftar />

            <div class="baris-tambah">
                <button type="button" class="btn" data-tambah-baris>
                    <x-ikon nama="plus" />
                    {{ __('Tambah Bahan') }}
                </button>
            </div>
        </fieldset>

        <div class="form-grid">
            <x-form.area name="catatan" :label="__('Catatan')" :maxlength="$maksCatatan" lebar
                         :placeholder="__('Opsional, mis. retur karena kemasan rusak')" />
        </div>

        <x-form.simpan :batal="route('cabang.kirim-barang')" :label="__('Kirim Barang')" />
    </form>
@endsection
