{{--
    Tabel antrean persetujuan. Variabel: $daftar (baris AntreanPersetujuanService), $pilihanJenis,
    $ringkas (opsional, untuk kolom sempit seperti dashboard: lokasi dan batas digabung di bawah nomor),
    $pilih (opsional, id x-pilih.bilah: dokumen wajar bisa dicentang lalu disetujui sekaligus).
--}}
@php $ringkas ??= false; $pilih ??= null; @endphp
@if ($pilih)
    <x-pilih.semua-hp :form="$pilih" :label="__('Pilih Semua Wajar')" />
@endif
<div class="tabel-bungkus">
    <table class="tabel-kartu tabel-dokumen tabel-antrean">
        <thead>
            <tr>
                <th>{{ __('Dokumen') }}</th>
                @unless ($ringkas)
                    <th>{{ __('Lokasi') }}</th>
                    <th>{{ __('Putuskan Sebelum') }}</th>
                @endunless
                <th>{{ __('Cek') }}</th>
                <th><span class="tersembunyi">{{ __('Aksi') }}</span></th>
                @if ($pilih)
                    <th class="ka kolom-pilih"><x-pilih.semua :form="$pilih" :label="__('semua dokumen wajar')" /></th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar as $a)
                @include('admin-utama.persetujuan._antrean')
            @endforeach
        </tbody>
    </table>
</div>
