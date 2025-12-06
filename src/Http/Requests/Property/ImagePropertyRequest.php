<?php

namespace Jeffpereira\RealEstate\Http\Requests\Property;

use Illuminate\Foundation\Http\FormRequest;

class ImagePropertyRequest extends FormRequest
{
    public function rules()
    {
        return [
            'alt' => ['nullable', 'max:255'],
            'images' => ['required'],
            'images.*' => ['mimes:jpeg,jpg,png', 'max:' . config('realestatelaravel.filesystem.max_upload_size')],
            'property_id' => ['required', 'uuid', 'exists:properties,id'],
        ];
    }

    public function messages()
    {
        return [
            'images.required' => 'Forneça uma imagem.',
            'alt.max' => 'O alt da imagens deve ter menos de :max caracteres.',
            'images.*.max' => 'Escolha uma imagem com menos de :max kB.',
            'mimes' => 'Formatos de imagens aceitos: jpg, jpeg e png.',
            'property_id.required' => 'Forneça um id de um imóvel.',
            'property_id.uuid' => 'Forneça um id de um imóvel válido.',
            'property_id.exists' => 'Forneça um id de um imóvel válido.',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'use_watter_mark' => $this->use_watter_mark && $this->use_watter_mark != 'false' ? true : false,
            'watermark_position' => $this->watermark_position ?: 'center',
        ]);
    }
}
