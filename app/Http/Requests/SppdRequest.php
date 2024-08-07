<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SppdRequest extends FormRequest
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
    public function rules()
    {
        return [
            'memerintah_pegawai_nama' => 'required',
            'tingkat_perjalanan_dinas' => 'required',
            'maksud' => 'required|max:255',
            'tempat_berangkat' => 'required',
            'tempat_tujuan' => 'required',
            'lama_perjalanan' => 'required',
            'kendaraan' => 'required',
            'tgl_berangkat' => 'required',
            'tgl_kembali' => 'required',
            'kegiatan_kode_rek' => 'required',
            'tgl_surat' => 'required',
            'ket' => 'required',
            'divisi_id' => 'nullable',
            'biaya_bbm_id' => 'required'
        ];
    }
}
