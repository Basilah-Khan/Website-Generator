<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWebsiteRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'business_name'  => ['sometimes', 'string', 'max:255'],
            'business_type'  => ['sometimes', 'string', 'max:255'],
            'description'    => ['sometimes', 'string', 'min:20', 'max:2000'],
            'website_title'  => ['sometimes', 'string', 'max:255'],
            'tagline'        => ['sometimes', 'string', 'max:255'],
            'about_section'  => ['sometimes', 'string'],
            'services'       => ['sometimes', 'array', 'min:1'],
            'services.*'     => ['string', 'max:255'],
        ];
    }
}
