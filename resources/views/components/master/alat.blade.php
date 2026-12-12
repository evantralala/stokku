{{--
    Kartu alat di kepala daftar data master. Baris 1: kotak cari + saringan tambahan (slot). Baris 2: chip status dan
    tombol hapus saringan, lalu tombol aksi halaman (slot aksi: riwayat, impor/ekspor, tambah) di kanan.
    Prop: rute (awalan nama route), filter (['cari', 'status']), placeholder.
    Status berupa chip tautan yang mempertahankan saringan lain.
--}}
@props(['rute', 'filter', 'placeholder' => null])

@php
    $pilihanStatus = ['aktif' => __('Aktif'), 'nonaktif' => __('Tidak Aktif'), 'semua' => __('Semua')];
    $tautanStatus = fn (string $status) => route($rute, array_filter(request()->except(['status', 'page']) + ['status' => $status], fn ($v) => $v !== null && $v !== ''));
@endphp

<div class="alat alat-master">
    <form class="alat-master-form" method="GET" action="{{ route($rute) }}" role="search">
        <div class="kotak-cari">
            <x-ikon nama="cari" width="18" height="18" />
            <label class="tersembunyi" for="cari">{{ $placeholder ?? __('Cari') }}</label>
            <input class="kotak-cari-isian" id="cari" type="search" name="cari" value="{{ $filter['cari'] }}"
                   placeholder="{{ $placeholder ?? __('Cari') }}" enterkeyhint="search" autocomplete="off" data-cari-utama>
        </div>

        {{ $slot }}

        <input type="hidden" name="status" value="{{ $filter['status'] }}">
    </form>

    <div class="alat-master-saring">
        <nav class="chip-saring chip-geser" aria-label="{{ __('Saring status') }}">
            @foreach ($pilihanStatus as $nilai => $teks)
                <a class="chip" href="{{ $tautanStatus($nilai) }}"{!! $filter['status'] === $nilai ? ' aria-current="true"' : '' !!}>{{ $teks }}</a>
            @endforeach
        </nav>

        <a class="btn tombol-reset" href="{{ route($rute) }}" aria-label="{{ __('Hapus saringan') }}" title="{{ __('Hapus saringan') }}">
            <x-ikon nama="ulang" width="18" height="18" />
        </a>
    </div>

    @isset($aksi)
        <div class="alat-master-aksi">{{ $aksi }}</div>
    @endisset
</div>
