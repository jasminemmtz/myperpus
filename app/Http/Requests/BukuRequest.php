<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('buku')?->id;

        return [
            'judul' => [
                'required',
                'string',
                'max:255',
                Rule::unique('buku')
                    ->where(fn ($q) => $q->where('penulis', $this->penulis))
                    ->ignore($id),
            ],
            'penulis'      => 'required|string|max:255',
            'id_penerbit'  => 'required|exists:penerbit,id',
            'id_kategori'  => 'required|exists:kategori,id',
            'id_jenis'     => 'required|exists:jenis,id',
            'tahun_terbit' => 'required|digits:4',
            'stok'         => 'required|integer|min:0',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.unique' => 'Buku dengan judul dan penulis ini sudah ada.',
        ];
    }
}
