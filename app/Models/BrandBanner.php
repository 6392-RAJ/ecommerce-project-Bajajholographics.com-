<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandBanner extends Model
{
    use HasFactory;

    protected $table = 'brand_banners';

    protected $fillable = [
                'heading',
                'slug',
                'description',
                'banner',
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
}