<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
              'nis' => 'required|string|max:20|unique:siswa,nis',
        'nama' => 'required|string|max:255',
        'nama_panggilan' => 'required|string|max:255',
        'kelas_id' => 'required|exists:kelas,id',
        'tempat_lahir' => 'required|string|max:255',
        'tanggal_lahir' => 'required|date',
        'umur' => 'required|integer|min:1',
        'sekolah' => 'required|string|max:255',
        'alamat' => 'required|string|max:1000',
        'nohp' => 'required|string|max:15',
        'hobi' => 'required|string|max:255',
        'nama_ayah' => 'required|string|max:255',
        'umur_ayah' => 'required|integer|min:1',
        'no_hp_ayah' => 'required|string|max:15',
        'nama_ibu' => 'required|string|max:255',
        'umur_ibu' => 'required|integer|min:1',
        'no_hp_ibu' => 'required|string|max:15',
    
        ];
    }
}
