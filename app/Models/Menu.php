<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    //
    protected $fillable = [
        'order',
        'status',
        'title',
        'short_description',
        'description',
        'image',
        'featured_image_1',
        'featured_image_2',
        'type',
        'views',
        'price',
        'field',
        'field1',
        'field2',
        'slug',
        'seo_title',
        'seo_schema',
        'meta_keywords',
        'meta_description',
    ];

}
