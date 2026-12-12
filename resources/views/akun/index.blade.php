{{--
    Akun pengguna yang sedang masuk. Butuh $pengguna dari LayoutComposer.
    Dari AkunController@index: $email (EmailLaporan), $pilihanLaporan ([kunci => label] sesuai peran), $jamKirim.
--}}
@extends('layouts.app')

@section('judul', __('Akun'))
@section('sub', $pengguna->username)

@section('content')
    <section class="panel profil-akun">
        <div class="profil-akun-atas">
            <x-ava :pengguna="$pengguna" class="ava-besar" />
            <div class="profil-akun-teks">
                <h2>{{ $pengguna->nama }}</h2>
                <div class="sub">{{ $pengguna->label_role }}, {{ $pengguna->cabang?->nama ?? __('Semua Lokasi') }}</div>
            </div>
            <x-master.status :aktif="$pengguna->aktif" />
        </div>
        <dl class="kepala-dokumen-info">
            <div><dt>{{ __('Username') }}</dt><dd>{{ $pengguna->username }}</dd></div>
            <div><dt>{{ __('Peran') }}</dt><dd>{{ $pengguna->label_role }}</dd></div>
            <div><dt>{{ __('Lokasi') }}</dt><dd>{{ $pengguna->cabang?->nama ?? __('Semua Lokasi') }}</dd></div>
        </dl>
        <p class="panduan">{{ __('Nama, username, peran, dan lokasi diatur Admin Utama.') }}</p>
    </section>

    <form id="foto-profil" class="panel" method="POST" action="{{ route('akun.foto') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="panel-head">
            <div>
                <h2>{{ __('Foto Profil') }}</h2>
                <div class="sub">{{ __('Tampil di pojok kanan atas. Tanpa foto, yang tampil inisial nama.') }}</div>
            </div>
        </div>

        <div class="form-grid">
            <x-form.foto :src="$pengguna->urlFoto()" :nama="$pengguna->nama" />
        </div>

        <div class="simpan-bar">
            <div class="simpan-aksi">
                <button type="submit" class="btn btn-merah">
                    <x-ikon nama="ceklis" />
                    {{ __('Simpan Foto') }}
                </button>
            </div>
        </div>
    </form>

    <section class="panel pasang-aplikasi" aria-labelledby="judul-pasang">
        <div class="panel-head">
            <div>
                <h2 id="judul-pasang"><x-ikon-judul nama="rumah" />{{ __('Pasang di HP') }}</h2>
                <div class="sub">{{ __(':aplikasi bisa dipasang seperti aplikasi: ada ikon di layar utama dan terbuka layar penuh.', ['aplikasi' => \App\Support\Identitas::aplikasi()]) }}</div>
            </div>
        </div>
        <div class="pasang-isi">
            <p class="pasang-status" data-aplikasi-terpasang hidden>{{ __('Aplikasi sudah terpasang dan sedang dibuka dari layar utama.') }}</p>
            <ul class="pasang-langkah">
                <li>{!! __('<strong>Android (Chrome):</strong> tekan tombol <strong>Pasang aplikasi</strong> bila muncul, atau menu <strong>⋮</strong> lalu <strong>Instal aplikasi</strong> / <strong>Tambahkan ke layar utama</strong>.') !!}</li>
                <li data-pasang-ios hidden>{!! __('<strong>iPhone / iPad (Safari):</strong> tekan <strong>Bagikan</strong> lalu <strong>Tambah ke Layar Utama</strong>.') !!}</li>
                <li>{!! __('<strong>Laptop (Chrome / Edge):</strong> tekan ikon pasang di ujung kanan kolom alamat.') !!}</li>
            </ul>
        </div>
        <div class="simpan-bar" data-pasang-aplikasi hidden>
            <div class="simpan-aksi">
                <button type="button" class="btn btn-merah">
                    <x-ikon nama="masuk" />
                    {{ __('Pasang Aplikasi') }}
                </button>
            </div>
        </div>
    </section>

    @if (\App\Services\PushService::aktif())
        <section class="panel notif-hp" aria-labelledby="judul-notif-hp">
            <div class="panel-head">
                <div>
                    <h2 id="judul-notif-hp"><x-ikon-judul nama="lonceng" />{{ __('Notifikasi HP') }}</h2>
                    <div class="sub">{{ __('Notifikasi juga muncul di perangkat ini walau aplikasi sedang ditutup.') }}</div>
                </div>
            </div>
            <div class="pasang-isi">
                <p class="pasang-status" data-push-keadaan="aktif" hidden>{{ __('Aktif di perangkat ini.') }}</p>
                <p class="pasang-status" data-push-keadaan="mati" hidden>{{ __('Belum aktif di perangkat ini.') }}</p>
                <p class="pasang-status" data-push-keadaan="diblokir" hidden>{{ __('Diblokir di pengaturan browser. Izinkan notifikasi untuk situs ini, lalu muat ulang halaman.') }}</p>
                <p class="pasang-status" data-push-keadaan="tidak-didukung" hidden>{{ __('Browser ini belum bisa menerima notifikasi. Di iPhone, pasang dulu ke Layar Utama, lalu buka dari ikonnya.') }}</p>
            </div>
            <div class="simpan-bar">
                <div class="simpan-aksi">
                    <button type="button" class="btn" data-push-matikan hidden>{{ __('Matikan') }}</button>
                    <button type="button" class="btn btn-merah" data-push-aktifkan hidden>
                        <x-ikon nama="lonceng" />
                        {{ __('Aktifkan') }}
                    </button>
                </div>
            </div>
        </section>
    @endif

    @php
        $gagalEmail = $errors->hasAny(['aktif', 'alamat_teks', 'laporan', 'laporan.0']);
        $aktifEmail = $gagalEmail ? (bool) old('aktif') : $email->aktif;
        $laporanDipilih = $gagalEmail ? (array) old('laporan', []) : (array) $email->laporan;
        $alamatTeks = implode("\n", (array) $email->alamat);
        $bantuAlamat = __('Satu email per baris, maksimal :n.', ['n' => \App\Support\DaftarLaporanEmail::MAKS_ALAMAT]);
    @endphp

    <form id="email-laporan" class="panel" method="POST" action="{{ route('akun.email') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="panel-head">
            <div>
                <h2><x-ikon-judul nama="lonceng" />{{ __('Email Laporan Harian') }}</h2>
                <div class="sub">{{ __('Dikirim otomatis setiap hari pukul :jam: ringkasan di email, rincian di file Excel.', ['jam' => $jamKirim]) }}</div>
            </div>
        </div>

        <div class="form-grid">
            <label class="centang-baris lebar">
                <input type="checkbox" name="aktif" value="1" @checked($aktifEmail)>
                <span>{{ __('Kirim otomatis') }}</span>
            </label>

            <x-form.area name="alamat_teks" :label="__('Email Tujuan')" :value="$alamatTeks" :bantu="$bantuAlamat" autocomplete="off" />

            <fieldset class="kelompok-centang lebar">
                <legend>{{ __('Laporan') }}</legend>
                @foreach ($pilihanLaporan as $kunci => $label)
                    <label class="centang-baris">
                        <input type="checkbox" name="laporan[]" value="{{ $kunci }}" @checked(in_array($kunci, $laporanDipilih, true))>
                        <span>{{ __($label) }}</span>
                    </label>
                @endforeach
                @error('laporan') <p class="pesan-galat" role="alert">{{ $message }}</p> @enderror
            </fieldset>

            @if ($email->terakhir_dikirim)
                <p class="satuan lebar">{{ __('Terakhir terkirim: laporan :tanggal.', ['tanggal' => $email->terakhir_dikirim->translatedFormat('j F Y')]) }}</p>
            @endif
        </div>

        <div class="simpan-bar">
            <div class="simpan-aksi">
                @if ($email->exists)
                    <button type="submit" class="btn" form="kirim-email-laporan">{{ __('Kirim Sekarang') }}</button>
                @endif
                <button type="submit" class="btn btn-merah">
                    <x-ikon nama="ceklis" />
                    {{ __('Simpan') }}
                </button>
            </div>
        </div>
    </form>

    @if ($email->exists)
        <form id="kirim-email-laporan" method="POST" action="{{ route('akun.email.kirim') }}" hidden
              data-konfirmasi="{{ __('Laporan hari ini dikirim sekarang ke :alamat.', ['alamat' => implode(', ', (array) $email->alamat)]) }}"
              data-konfirmasi-judul="{{ __('Kirim Laporan Sekarang?') }}"
              data-konfirmasi-tombol="{{ __('Ya, Kirim') }}">
            @csrf
        </form>
    @endif

    <form class="panel" method="POST" action="{{ route('akun.password') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="panel-head">
            <div>
                <h2>{{ __('Ganti Password') }}</h2>
                <div class="sub">{{ __('Perangkat lain yang memakai akun ini akan dikeluarkan.') }}</div>
            </div>
        </div>

        <div class="form-grid">
            <x-form.teks name="password_lama" :label="__('Password Lama')" type="password" wajib lebar
                         autocomplete="current-password" />
            <x-form.teks name="password_baru" :label="__('Password Baru')" type="password" wajib
                         autocomplete="new-password" :bantu="__('Minimal 8 karakter.')" />
            <x-form.teks name="password_baru_confirmation" :label="__('Ulangi Password')" type="password" wajib
                         autocomplete="new-password" />
        </div>

        <x-form.simpan :batal="route($pengguna->ruteDashboard())" :label="__('Ganti Password')" />
    </form>
@endsection
