<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RincianRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'nama' => 'required',
            'no_rek' => 'nullable|string|max:25',
            'kode_rek_kegiatan' => 'required|string|max:255',
            'gol_perjalanan_dinas' => 'required|string|max:255',
            'uang_harian' => 'required',
            'selama_hari' => 'required|integer',
            'total_uang_harian' => 'required',
            'tingkat_jabatan' => 'required',
            'uang_malam' => 'required',
            'malam_inap' => 'required',
            'total_inap' => 'required',
            'tujuan' => 'required|string|max:255',
            'literasi' => 'required|string|max:255',
            'biaya_bbm' => 'required',
            'jumlah' => 'required',
        ];
    }
}
