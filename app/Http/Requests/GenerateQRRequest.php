<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateQRRequest extends FormRequest
{
    public function rules()
    {
        return [
            'device_id' => 'required|exists:devices,id'
        ];
    }
}