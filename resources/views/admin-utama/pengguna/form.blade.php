{{-- Form tambah / ubah pengguna. Variabel dari PenggunaController::dataForm(). --}}
@extends('layouts.app')

@section('crumb')
    <a class="link" href="{{ route($rute) }}">{{ __('Pengguna') }}</a>
@endsection
@section('judul', $item ? __('Ubah Pengguna') : __('Tambah Pengguna'))
@section('sub', $item?->nama ?? '')

@section('content')
    <div class="isi-master" data-popup-isi data-popup-ukuran="panjang">
        <form class="panel" method="POST"
              action="{{ $item ? route($rute.'.perbarui', $item) : route($rute.'.simpan') }}" novalidate>
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="form-grid">
                <x-form.teks name="nama" :label="__('Nama Lengkap')" :value="$item?->nama" wajib
                             :maxlength="$maks['nama']" autocomplete="off" :placeholder="__('Contoh: Fitri Nuraini')" />

                <x-form.teks name="username" :label="__('Username')" :value="$item?->username" wajib
                             :maxlength="$maks['username']" autocapitalize="none" autocorrect="off" spellcheck="false"
                             autocomplete="off" :placeholder="__('Contoh: fitri')" />

                @if ($akunSendiri)
                    <x-form.tetap :label="__('Peran')" :nilai="$item->label_role" name="role" :value="$item->role"
                                  :bantu="__('Peran akun sendiri tidak bisa diubah.')" />
                @else
                    <x-form.pilih-kotak name="role" :label="__('Peran')" :pilihan="$pilihanPeran" :kolom="count($pilihanPeran)"
                                        :value="$item?->role" wajib
                                        :bantu="__('Admin Cabang hanya melihat cabangnya sendiri.')" />
                @endif

                <div class="field" data-tampil-jika="role:{{ \App\Models\User::ROLE_ADMIN_PUSAT }}">
                    <span class="label-tetap">{{ __('Lokasi') }}</span>
                    @if ($gudangPusat)
                        <div class="nilai-tetap">{{ $gudangPusat->nama }}</div>
                        <span class="bantu">{{ __('Admin Pusat otomatis bertugas di Gudang Pusat.') }}</span>
                    @else
                        <div class="nilai-tetap">{{ __('Belum ada Gudang Pusat aktif') }}</div>
                        <span class="bantu">{!! __(':tautan terlebih dahulu.', ['tautan' => '<a class="link" href="'.e(route('admin-utama.lokasi.tambah')).'" data-popup>'.e(__('Tambahkan Gudang Pusat')).'</a>']) !!}</span>
                    @endif
                </div>

                <div data-tampil-jika="role:{{ \App\Models\User::ROLE_ADMIN_CABANG }}">
                    <x-form.pilihan name="cabang_id" :label="__('Cabang')" :pilihan="$pilihanCabang"
                                    :value="$item?->isAdminCabang() ? $item->cabang_id : null" :kosong="__('Pilih Cabang')" wajib
                                    :bantu="$pilihanCabang ? null : __('Belum ada cabang aktif. Tambahkan di menu Lokasi.')" />
                </div>

                @unless ($item)
                    <x-form.teks name="password" :label="__('Password')" type="password" wajib
                                 autocomplete="new-password" :bantu="__('Minimal 8 karakter.')" />
                    <x-form.teks name="password_confirmation" :label="__('Ulangi Password')" type="password" wajib
                                 autocomplete="new-password" />
                @endunless
            </div>

            <x-form.simpan :batal="route($rute)"
                           :label="$item ? __('Simpan Perubahan') : __('Simpan Pengguna')"
                           :tambah-lagi="! $item" />
        </form>

        @if ($item && ! $akunSendiri)
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>{{ __('Atur Ulang Password') }}</h2>
                        <div class="sub">{{ __('Dipakai bila :nama lupa password. Ia akan keluar dari semua perangkat.', ['nama' => $item->nama]) }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route($rute.'.password', $item) }}" novalidate
                      data-konfirmasi="{{ __(':nama harus masuk lagi dengan password baru.', ['nama' => $item->nama]) }}"
                      data-konfirmasi-judul="{{ __('Ganti Password?') }}"
                      data-konfirmasi-tombol="{{ __('Ya, Ganti') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-grid">
                        <x-form.teks name="password_baru" :label="__('Password Baru')" type="password" wajib
                                     autocomplete="new-password" :bantu="__('Minimal 8 karakter.')" />
                        <x-form.teks name="password_baru_confirmation" :label="__('Ulangi Password')" type="password" wajib
                                     autocomplete="new-password" />
                    </div>

                    <div class="simpan-bar">
                        <div class="simpan-aksi">
                            <button type="submit" class="btn">{{ __('Ganti Password') }}</button>
                        </div>
                    </div>
                </form>
            </section>
        @elseif ($akunSendiri)
            <div class="kilat kilat-info" role="status">
                <x-ikon nama="kunci" />
                <p>{!! __('Ini akun Anda. Ganti password lewat halaman :tautan.', ['tautan' => '<a class="link" href="'.e(route('akun')).'">'.e(__('Akun saya')).'</a>']) !!}</p>
            </div>
        @endif

        @if ($item && ! $akunSendiri)
            <x-master.kelola :rute="$rute" :item="$item" :label="__('pengguna')" :bisa-dihapus="$bisaDihapus"
                             :dampak="__('tidak bisa masuk ke sistem')" />
        @endif
    </div>
@endsection
