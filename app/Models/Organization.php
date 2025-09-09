<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'vision',
        'mission',
        'about',
        'address_line',
        'district',
        'city',
        'province',
        'postal_code',
        'contact_phone',
        'contact_email',
        'whatsapp_link',
        'website_url',
        'logo_path',
        'masjid_photo_path',
        'social_links',
        'locale_default',
        'meta',
        'updated_by'
    ];
    protected $casts = [
        'social_links' => 'array',
        'meta' => 'array',
    ];
}
