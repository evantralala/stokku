{{--
    Tutup buku (Mulai Periode Baru). Dibuka sebagai popup dari Pengaturan > Periode Buku (bagian data-popup-isi), atau halaman biasa tanpa JavaScript.
    Variabel dari PeriodeBukuController@form: $penghalang (alasan belum bisa), $mulai (awal periode berjalan), $usulNama, $kata, $maksNama.
--}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route('admin-utama.pengaturan') }}">{{ __('Pengaturan') }}</a>
@endsection
@section('judul', __('Mulai Periode Baru'))

@section('content')
    <form class="panel" method="POST" action="{{ route('admin-utama.kontrol-sistem.periode.simpan') }}" novalidate data-popup-isi>
        @csrf

        <div class="form-grid">
            @if ($penghalang !== [])
                <div class="field lebar kilat kilat-galat" role="alert">
                    <x-ikon nama="peringatan" />
                    <div>
                        <p><strong>{{ __('Belum bisa tutup buku.') }}</strong> {{ __('Selesaikan dulu:') }}</p>
                        <ul class="periode-penghalang">
                            @foreach ($penghalang as $alasan)
                                <li>{{ $alasan }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <ol class="field lebar langkah-ringkas periode-langkah">
                <li>{{ $mulai ? __('Semua transaksi sejak :tanggal disimpan ke file Excel dan cadangan database.', ['tanggal' => $mulai->translatedFormat('j M Y')]) : __('Semua transaksi disimpan ke file Excel dan cadangan database.') }}</li>
                <li>{{ __('Transaksi, riwayat stok, dan notifikasi dikosongkan.') }}</li>
                <li>{{ __('Bahan, menu, resep, lokasi, akun, dan pengaturan tetap.') }}</li>
                <li>{{ __('Stok terakhir tiap lokasi menjadi stok awal periode baru.') }}</li>
            </ol>

            <p class="field lebar satuan">{{ __('Lakukan setelah penjualan hari ini dicatat semua. Penjualan yang sudah diarsipkan tidak bisa dicatat lagi.') }}</p>

            @if ($penghalang === [])
                <x-form.teks name="nama" :label="__('Nama Periode')" :value="$usulNama" :maxlength="$maksNama" wajib lebar />
                <x-form.teks name="konfirmasi" :label="__('Ketik :kata', ['kata' => $kata])" wajib autocomplete="off"
                             autocapitalize="characters" spellcheck="false" :placeholder="$kata" />
                <x-form.teks name="password" type="password" :label="__('Password Anda')" wajib autocomplete="current-password" />
            @endif
        </div>

        <div class="simpan-bar lekat">
            <div class="simpan-aksi">
                <a class="btn" href="{{ route('admin-utama.pengaturan') }}" data-popup-batal>{{ $penghalang === [] ? __('Batal') : __('Tutup') }}</a>
                @if ($penghalang === [])
                    <button type="submit" class="btn btn-merah">
                        <x-ikon nama="kalender" />
                        {{ __('Tutup Buku') }}
                    </button>
                @endif
            </div>
        </div>
    </form>
@endsection
