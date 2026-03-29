<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PerpanjanganRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id_peminjaman' => 'required|exists:peminjaman,id',
            'tgl_jatuh_tempo' => 'required|date',
        ];
    }
}
