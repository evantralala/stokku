{{--
    Grafik batang transaksi stok masuk dan keluar: per hari (Bulan Ini, Bulan Lalu) atau per bulan (Tahun Ini, Tahun Lalu),
    dipilih lewat ?gerak= di alamat. Prop: lokasi (Cabang, atau null = semua lokasi).
    Data dari App\Services\GrafikDasborService::pergerakan().
--}}
@props(['lokasi' => null])

@php
    $layanan = \App\Services\GrafikDasborService::class;
    $periode = $layanan::periode(request()->query('gerak'));
    $data = app($layanan)->pergerakan($lokasi, $periode);
    $totalMasuk = array_sum(array_column($data, 'masuk'));
    $totalKeluar = array_sum(array_column($data, 'keluar'));
@endphp

<section {{ $attributes->class(['panel', 'grafik-kartu']) }} id="grafik-pergerakan">
    <div class="panel-head">
        <div>
            <h2>{{ __('Pergerakan Stok') }}</h2>
            <div class="sub">{{ $lokasi ? __('Transaksi masuk dan keluar di :lokasi, :periode', ['lokasi' => $lokasi->nama, 'periode' => $layanan::keterangan($periode)]) : __('Transaksi masuk dan keluar semua lokasi, :periode', ['periode' => $layanan::keterangan($periode)]) }}</div>
        </div>
        <div class="kanan grafik-legenda" aria-hidden="true">
            <span><i class="legenda-masuk"></i>{{ __('Masuk') }}</span>
            <span><i class="legenda-keluar"></i>{{ __('Keluar') }}</span>
        </div>
    </div>

    <div class="grafik-saring">
        <x-grafik.periode nama="gerak" :terpilih="$periode" jangkar="grafik-pergerakan" />
    </div>

    <div class="grafik-badan">
        <x-grafik.batang :data="$data" :seri="['masuk' => ['Masuk', 'batang-masuk'], 'keluar' => ['Keluar', 'batang-keluar']]"
                         :ringkas="__('Transaksi :periode: :masuk masuk, :keluar keluar', ['periode' => $layanan::keterangan($periode), 'masuk' => $totalMasuk, 'keluar' => $totalKeluar])"
                         :judul-tabel="__('Transaksi stok masuk dan keluar')" :keterangan="$layanan::keterangan($periode)" />
    </div>
</section>
