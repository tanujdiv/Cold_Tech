<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'footer_text',
        'cod_enabled',
        'phone',
        'email',
        'whatsapp',
    ];
}