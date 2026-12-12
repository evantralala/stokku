{{--
    Pindah Gudang Pusat ke lokasi baru. Dibuka sebagai popup dari halaman Lokasi, atau halaman biasa tanpa JavaScript.
    Variabel: $pusat (Gudang Pusat aktif), $ringkasan (PindahGudangPusatService::ringkasan), $maks.
--}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route('admin-utama.lokasi') }}">{{ __('Lokasi') }}</a>
@endsection
@section('judul', __('Pindah Gudang Pusat'))
@section('sub', __('Dari :lokasi', ['lokasi' => $pusat->nama]))

@section('content')
    <form class="panel" method="POST" action="{{ route('admin-utama.lokasi.pindah-pusat.simpan') }}" novalidate data-popup-isi
          data-konfirmasi="{{ __('Stok, Admin Pusat, dan stok minimum :lokasi dipindah ke gudang baru, lalu :lokasi dinonaktifkan.', ['lokasi' => $pusat->nama]) }}"
          data-konfirmasi-judul="{{ __('Pindahkan Gudang Pusat?') }}"
          data-konfirmasi-tombol="{{ __('Ya, Pindahkan') }}">
        @csrf

        <div class="form-grid">
            @if ($ringkasan['hambatan'] !== [])
                <div class="field lebar kilat kilat-galat pindah-peringatan" role="alert">
                    <x-ikon nama="peringatan" />
                    <div>
                        <p><strong>{{ __('Belum bisa dipindah.') }}</strong> {{ __('Selesaikan dulu:') }}</p>
                        <ul class="pindah-daftar">
                            @foreach ($ringkasan['hambatan'] as $h)
                                <li>{{ $h }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="field lebar">
                <p class="pindah-judul">{{ __('Yang ikut pindah ke gudang baru') }}</p>
                <ul class="pindah-daftar">
                    <li>{!! __('<strong>:n bahan</strong> beserta stoknya, lewat satu kiriman yang langsung diterima.', ['n' => e($ringkasan['bahan'])]) !!}</li>
                    <li>{!! __('<strong>:n Admin Pusat</strong>; mereka tetap masuk dengan akun yang sama.', ['n' => e($ringkasan['admin'])]) !!}</li>
                    <li>{!! __('<strong>:n stok minimum</strong>.', ['n' => e($ringkasan['minimum'])]) !!}</li>
                    @if ($ringkasan['minus'] > 0)
                        <li>{!! __(':n bahan yang stoknya minus <strong>tidak</strong> ikut dipindah.', ['n' => e($ringkasan['minus'])]) !!}</li>
                    @endif
                </ul>
                <p class="pindah-ket">{{ __(':lokasi lalu dinonaktifkan. Riwayat stok dan dokumennya tetap tersimpan.', ['lokasi' => $pusat->nama]) }}</p>
            </div>

            <x-form.teks name="nama" :label="__('Nama Gudang Baru')" wajib lebar :maxlength="$maks['nama']" autocomplete="off"
                         :placeholder="__('Contoh: Gudang Pusat Baru')" />
            <x-form.teks name="kode" :label="__('Kode Singkat')" wajib :maxlength="$maks['kode']" autocomplete="off"
                         autocapitalize="characters" class="huruf-besar" :bantu="__('Muncul di nomor dokumen. Harus beda dari kode lama.')"
                         :placeholder="__('GP2')" />
            <x-form.teks name="alamat" :label="__('Alamat')" lebar :maxlength="$maks['alamat']"
                         :placeholder="__('Contoh: Jl. Merdeka No. 10, Jakarta')" />
            <x-form.teks name="password" type="password" :label="__('Password Anda')" wajib autocomplete="current-password" />
        </div>

        <div class="simpan-bar lekat">
            <div class="simpan-aksi">
                <a class="btn" href="{{ route('admin-utama.lokasi') }}" data-popup-batal>{{ __('Batal') }}</a>
                <button type="submit" class="btn btn-merah" @disabled($ringkasan['hambatan'] !== [])>
                    <x-ikon nama="truk" />
                    {{ __('Pindahkan') }}
                </button>
            </div>
        </div>
    </form>
@endsection
