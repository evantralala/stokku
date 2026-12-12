<?php

namespace App\Http\Requests\AdminUtama;

use App\Http\Requests\DataMasterRequest;

class KategoriMenuRequest extends DataMasterRequest
{
    public const MAKS_NAMA = 60;
    public const MAKS_URUTAN = 9999;

    public function rules(): array
    {
        return [
            'nama'   => ['required', 'string', 'max:'.self::MAKS_NAMA, $this->unik('kategori_menu')],
            'urutan' => ['required', 'integer', 'between:0,'.self::MAKS_URUTAN],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.unique'    => __('Kategori menu dengan nama ini sudah ada. Gunakan nama lain.'),
            'urutan.between' => __('Urutan harus angka 0 sampai :max.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'nama'   => __('nama kategori'),
            'urutan' => __('urutan'),
        ];
    }
}
