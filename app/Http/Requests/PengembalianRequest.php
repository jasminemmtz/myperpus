<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengembalianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_detail_peminjaman' => 'required|exists:detail_peminjaman,id',
            'tgl_kembali' => 'required|date',
        ];
    }
}
