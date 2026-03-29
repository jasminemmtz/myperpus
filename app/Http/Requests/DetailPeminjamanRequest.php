<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DetailPeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_peminjaman' => 'required|exists:peminjaman,id',
            'id_buku' => 'required|exists:buku,id',
            'jumlah' => 'required|integer|min:1',
        ];
    }
}
