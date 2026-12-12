{{--
    Tombol Unduh Excel di kepala halaman daftar. Prop: href, periode (true = buka popup pilih periode dulu).
    Di HP hanya ikon.
--}}
@props(['href', 'periode' => false])

<a {{ $attributes->class('btn tombol-excel') }} href="{{ $href }}" @if ($periode) data-popup data-popup-judul="{{ __('Unduh Excel') }}" @else download @endif aria-label="{{ __('Unduh Excel') }}">
    <x-ikon nama="masuk" />
    <span>{{ __('Unduh Excel') }}</span>
</a>
