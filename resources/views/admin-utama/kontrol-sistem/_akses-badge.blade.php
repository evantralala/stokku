{{-- Status satu aksi hak akses. Variabel: $aksi (lihat/catat), $a (['ada', 'kunci', 'boleh']). --}}
@php $label = \App\Support\DaftarKontrol::LABEL_AKSI[$aksi]; @endphp
<span class="badge {{ $a['boleh'] ? 'b-aktif' : 'b-pasif' }}"
      title="{{ __($label) }}: {{ $a['kunci'] ? __('selalu boleh (dikunci)') : ($a['boleh'] ? __('boleh') : __('tidak boleh')) }}">
    @if ($a['kunci'])
        <x-ikon nama="kunci" width="12" height="12" />
    @endif
    {{ $a['boleh'] ? __($label) : __(':aksi mati', ['aksi' => __($label)]) }}
</span>
