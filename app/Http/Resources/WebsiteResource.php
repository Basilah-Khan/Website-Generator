<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WebsiteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'business_name'  => $this->business_name,
            'business_type'  => $this->business_type,
            'description'    => $this->description,
            'website_title'  => $this->website_title,
            'tagline'        => $this->tagline,
            'about_section'  => $this->about_section,
            'services'       => $this->services,
            'preview_url'    => route('websites.preview', $this->id),
            'download_url'   => route('websites.download', $this->id),
            'created_at'     => $this->created_at->toISOString(),
            'updated_at'     => $this->updated_at->toISOString(),
        ];
    }
}
