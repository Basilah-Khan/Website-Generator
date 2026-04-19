<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

class GenerateWebsiteRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string', 'min:20', 'max:2000'],
        ];
    }
}
