<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ads extends Model
{
    protected $fillable = [
        'advert_uuid',
        'title',
        'mileage', 
        'price',
        'region',
        'city',
        'description',
        'images',
        'is_published',
        'published_at',
        'url',
        'parsed_at',
    ];

    protected $casts = [
        'images' => 'array',
        'parsed_at' => 'datetime',
        'published_at' => 'datetime',
    ];
}
