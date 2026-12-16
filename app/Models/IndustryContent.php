<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustryContent extends Model
{
    protected $table = 'industry_contents';

    protected $fillable = [

        'industry_id',
        'name',
        'heading',
        'description',
        'image',
        'image_alt',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'og_type',
        'robots',
        'status',
    ];


    protected $casts = [
        'status' => 'integer',
        'industry_id' => 'integer',
    ];
}