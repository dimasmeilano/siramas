<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'vision' => $this->vision,
            'mission' => $this->mission,
            'about' => $this->about,
            'address_line' => $this->address_line,
            'district' => $this->district,
            'city' => $this->city,
            'province' => $this->province,
            'postal_code' => $this->postal_code,
            'contact_phone' => $this->contact_phone,
            'contact_email' => $this->contact_email,
            'whatsapp_link' => $this->whatsapp_link,
            'website_url' => $this->website_url,
            'logo_url' => $this->logo_path ? asset('storage/' . $this->logo_path) : null,
            'masjid_photo_url' => $this->masjid_photo_path ? asset('storage/' . $this->masjid_photo_path) : null,
            'social_links' => $this->social_links,
            'locale_default' => $this->locale_default,
            'meta' => $this->meta,
            'updated_by' => $this->updated_by,
            'updated_at' => optional($this->updated_at)?->toDateTimeString(),
        ];
    }
}
