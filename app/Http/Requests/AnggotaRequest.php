<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnggotaRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        
        $anggotaId = $this->route('anggotum')?->id;

        return [
            'nama'   => 'required|string|min:3|max:255',
            'nim'    => 'required|string|unique:anggotas,nim,' . $anggotaId,
            'email'  => 'nullable|email|unique:anggotas,email,' . $anggotaId,
            'no_hp'  => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }

}