{{--
    Kiriman Gudang Pusat. Variabel dari Pusat\KirimanController@index (juga Admin Utama):
      $siapKirim, $kurang ([permintaan id => barang yang stoknya kurang: bahan, perlu, stok, kurang], KirimanService::kekuranganStok),
      $kiriman, $lokasi, $rute (awalan route).
    Barang yang stoknya kurang dilipat per permintaan; status buka-tutupnya dipertahankan saat halaman disegarkan.
    Permintaan siap kirim bisa dicentang lalu dikirim sekaligus lewat bilah bawah, atau dibuka satu per satu.
    Tombol Tutup Sisa hanya muncul bila route $rute.tutup-sisa ada (Admin Utama).
--}}
@extends('layouts.app')

@section('judul', \App\Support\Bahasa::konteks('Kiriman', 'menu'))
@section('segar', 'ya')

@section('aksi')
    <x-tombol-unduh :href="route($rute.'.unduh')" periode />
@endsection

@php
    $keBeli = fn ($bahan, $qty) => \App\Support\Angka::tampil($bahan->keSatuanBeli($qty)).' '.$bahan->satuanBeli->nama;
@endphp

@section('content')
    <div class="kartu-grid kartu-grid-master">
        <x-kartu-angka ikon="ceklis" :label="__('Siap Dikirim')" :angka="$siapKirim->count()" :nada="$siapKirim->isNotEmpty() ? 'perhatian' : 'baik'" :ket="__('permintaan disetujui')" />
        <x-kartu-angka ikon="truk" :label="__('Riwayat Kiriman')" :angka="$kiriman->total()" :ket="__('semua kiriman ke cabang')" />
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>{{ __('Siap Dikirim') }} <span class="num">{{ $siapKirim->count() }}</span></h2>
            @if ($siapKirim->isNotEmpty())
                <div class="kanan">
                    <a class="btn btn-sm" href="{{ route($rute.'.siap-kirim-pdf') }}" download>
                        <x-ikon nama="masuk" width="18" height="18" />
                        {{ __('Daftar Siap Kirim (PDF)') }}
                    </a>
                </div>
            @endif
        </div>

        @if ($siapKirim->isEmpty())
            <x-kosong gambar="selesai">{{ __('Semua sudah dikirim.') }}</x-kosong>
        @else
            <x-pilih.semua-hp form="pilih-kirim" />
            <div class="tabel-bungkus">
                <table class="tabel-kartu tabel-dokumen tabel-siap-kirim">
                    <thead>
                        <tr>
                            <th>{{ __('Cabang') }}</th>
                            <th>{{ __('Diajukan') }}</th>
                            <th class="ka">{{ __('Barang') }}</th>
                            <th><span class="tersembunyi">{{ __('Aksi') }}</span></th>
                            <th class="ka kolom-pilih"><x-pilih.semua form="pilih-kirim" :label="__('semua permintaan')" /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siapKirim as $p)
                            <tr>
                                <td class="kartu-judul" data-label="{{ __('Cabang') }}">
                                    <span class="nama-barang">{{ $p->cabang->nama }}</span>
                                    <span class="barang-ket num">{{ $p->nomor }}</span>
                                    @if ($kurang[$p->id] ?? [])
                                        <details class="stok-kurang" id="stok-kurang-{{ $p->id }}">
                                            <summary>
                                                <span class="badge b-lewat">{!! __('Stok kurang :n barang', ['n' => '<span class="num">'.e(count($kurang[$p->id])).'</span>']) !!}</span>
                                                <span class="stok-kurang-buka"><span class="saat-tutup">{{ __('Rincian') }}</span><span class="saat-buka">{{ __('Sembunyikan') }}</span></span>
                                            </summary>
                                            <ul class="stok-kurang-daftar">
                                                @foreach ($kurang[$p->id] as $b)
                                                    <li>
                                                        <span class="stok-kurang-nama">{{ $b['bahan']->nama }}</span>
                                                        <span class="stok-kurang-jumlah num teks-kurang">{{ __('Kurang :jumlah', ['jumlah' => $keBeli($b['bahan'], $b['kurang'])]) }}</span>
                                                        <span class="stok-kurang-ket num">{{ __('Perlu :perlu, stok :stok', ['perlu' => $keBeli($b['bahan'], $b['perlu']), 'stok' => $keBeli($b['bahan'], $b['stok'])]) }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </details>
                                    @endif
                                </td>
                                <td data-label="{{ __('Diajukan') }}">{{ $p->diajukan_pada->diffForHumans() }}</td>
                                <td class="ka num" data-label="{{ __('Barang') }}">{{ __(':n barang', ['n' => $p->utang_count]) }}</td>
                                <td class="ka kartu-aksi" data-label="">
                                    @if (Route::has($rute.'.tutup-sisa'))
                                        <form method="POST" action="{{ route($rute.'.tutup-sisa', $p) }}"
                                              data-konfirmasi="{{ __('Sisa :nomor untuk :lokasi tidak dikirim lagi dan permintaan dianggap selesai.', ['nomor' => $p->nomor, 'lokasi' => $p->cabang->nama]) }}"
                                              data-konfirmasi-judul="{{ __('Tutup Sisa?') }}"
                                              data-konfirmasi-tombol="{{ __('Ya, Tutup') }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-garis">{{ __('Tutup Sisa') }}</button>
                                        </form>
                                    @endif
                                    <a class="btn btn-sm btn-garis" href="{{ route($rute.'.buat', $p) }}">{{ __('Kirim') }}</a>
                                </td>
                                <td class="ka sel-pilih" data-label="">
                                    <x-pilih.kotak form="pilih-kirim" name="permintaan[]" :value="$p->id" :label="$p->nomor.' '.$p->cabang->nama" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pilih.bilah id="pilih-kirim" :action="route($rute.'.banyak.simpan')" :tombol="__('Kirim yang Dicentang')"
                           :konfirmasi="__('Barang permintaan yang dicentang dikirim sesuai persetujuan dan stok :lokasi langsung berkurang. Stok yang kurang dikirim sebagian.', ['lokasi' => $lokasi->nama])"
                           :judul-konfirmasi="__('Kirim yang Dicentang?')" :tombol-konfirmasi="__('Ya, Kirim')" />
        @endif
    </section>

    <section class="panel">
        <div class="panel-head"><h2>{{ __('Riwayat') }}</h2></div>

        <x-tabel-dokumen :kolom="['Tujuan', 'Dikirim']">
            @foreach ($kiriman as $k)
                @php [$label, $kelas] = $k->tampilanStatus(); @endphp
                <x-baris-dokumen :href="route($rute.'.lihat', $k)" :nomor="$k->nomor"
                                 :sel="[$k->keCabang->nama, $k->dikirim_pada?->translatedFormat('j M, H.i')]"
                                 :label="$label" :kelas="$kelas" :jumlah="__(':n barang', ['n' => $k->detail_count])" />
            @endforeach
            <x-slot:kosong>{{ __('Belum ada kiriman.') }}</x-slot:kosong>
        </x-tabel-dokumen>

        <x-master.halaman :daftar="$kiriman" />
    </section>
@endsection
