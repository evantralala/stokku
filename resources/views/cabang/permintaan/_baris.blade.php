{{--
    Satu baris bahan di form permintaan.
    Variabel: $i (indeks atau "__i__" untuk templat), $baris (['bahan_baku_id', 'qty', 'alasan']),
              $infoBahan ([id => ['nama', 'satuan', 'info']]), $maksAlasan.
--}}
@php
    $info = $infoBahan[$baris['bahan_baku_id'] ?? 0] ?? null;
@endphp

<div class="baris-transaksi" data-baris>
    <div class="baris-minta-isi">
        <x-form.pilih-bahan :name="'baris['.$i.'][bahan_baku_id]'" :label="__('Bahan')" wajib
                            :value="$baris['bahan_baku_id'] ?? null" :teks="$info['nama'] ?? null" />

        <x-isian-jumlah bebas :name="'baris['.$i.'][qty]'" :label="__('Jumlah')" wajib desimal ringkas maxlength="24"
                        :value="$baris['qty'] ?? ''" :satuan="$info['satuan'] ?? ''" placeholder="0" data-jumlah />

        <x-form.teks :name="'baris['.$i.'][alasan]'" :label="__('Alasan')" :value="$baris['alasan'] ?? null"
                     :maxlength="$maksAlasan" autocomplete="off" :placeholder="__('Opsional')" />

        <p class="info-stok" data-info-stok aria-live="polite">{{ $info['info'] ?? '' }}</p>
    </div>

    <button type="button" class="btn btn-hapus baris-hapus" data-hapus-baris>
        <x-ikon nama="silang" />
        <span>{{ __('Hapus Bahan') }}</span>
    </button>
</div>
