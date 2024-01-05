<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class DiperintahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() : array
    {
        return [
            //
            'nama_diperintah' => [ 'required',
                    Rule::unique('diperintahs', 'nama_diperintah')->ignore($this->diperintah),
                ],
           'nip_diperintah' => 'required',
           'jabatan_diperintah' => 'required',
           'pangkat_gol_diperintah' => 'required',
        ];
    }
}
