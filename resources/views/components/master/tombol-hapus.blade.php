{{--
    Tombol ikon sampah (merah) di kolom aksi daftar data master, di sebelah tombol Ubah.
    Data yang belum pernah dipakai dihapus permanen; yang sudah punya riwayat diarsipkan (hilang dari daftar,
    laporan dan kartu stok lama tetap ada, bisa ditambahkan lagi dengan nama yang sama).
    Prop: action (alamat DELETE), nama (nama data), label (jenis data, mis. "bahan baku").
--}}
@props(['action', 'nama', 'label'])

<form method="POST" action="{{ $action }}" class="form-ikon"
      data-konfirmasi="{{ \Illuminate\Support\Str::ucfirst(__(':label :nama hilang dari daftar dan pilihan. Bila sudah pernah dipakai, riwayat dan laporan lamanya tetap ada, dan bisa ditambahkan lagi dengan nama yang sama.', ['label' => __($label), 'nama' => $nama])) }}"
      data-konfirmasi-judul="{{ __('Hapus :nama?', ['nama' => $nama]) }}"
      data-konfirmasi-tombol="{{ __('Ya, Hapus') }}">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->class(['btn', 'btn-sm', 'tombol-ikon-aksi', 'tombol-ikon-hapus']) }} title="{{ __('Hapus') }}" aria-label="{{ __('Hapus :nama', ['nama' => $nama]) }}">
        <x-ikon nama="sampah" width="18" height="18" />
    </button>
</form>
