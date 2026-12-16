<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntiBanner extends Model
{
    use HasFactory;

    protected $table = 'anti_banners';

    protected $fillable = [

        'heading',
        'description',
        'banner',

        // SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',

        // Open Graph
        'og_title',
        'og_description',
        'og_image',
        'og_type',

        // Robots
        'robots',

    ];
}