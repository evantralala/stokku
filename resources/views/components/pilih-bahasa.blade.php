@props(['melayang' => false])
<nav {{ $attributes->class(['pilih-bahasa', 'bahasa-melayang' => $melayang]) }} aria-label="{{ __('Bahasa') }}">
    @foreach (\App\Support\Bahasa::DAFTAR as $kode => $label)
        <a href="{{ route('bahasa', $kode) }}" hreflang="{{ $kode }}" lang="{{ $kode }}" aria-current="{{ $kode === app()->getLocale() ? 'true' : 'false' }}" aria-label="{{ \App\Support\Bahasa::NAMA[$kode] }}">{{ $label }}</a>
    @endforeach
</nav>
