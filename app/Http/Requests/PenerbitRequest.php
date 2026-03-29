<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenerbitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        $id = optional($this->route('penerbit'))->id;

        return [
            'nama_penerbit' => 'required|string|max:255|unique:penerbit,nama_penerbit,' . $id,
            'alamat'       => 'nullable|string',
            'no_telp'      => 'nullable|string|max:15',
        ];
    }

}
