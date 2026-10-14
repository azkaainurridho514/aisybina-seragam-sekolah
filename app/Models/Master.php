<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
    protected $table = 'master';
    protected $fillable = [
        'name',
        'header_slug',
        'footer_slug',
        'description',
        'image_header',
        'about_us',
        'whatsapp',
        'shopee',
        'tiktok',
        'facebook',
        'address',
    ];
}
