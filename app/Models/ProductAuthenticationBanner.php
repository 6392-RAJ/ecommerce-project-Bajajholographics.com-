<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAuthenticationBanner extends Model
{
    use HasFactory;

    protected $table = 'product_authentication_banners';

    protected $fillable = [

        'small_heading',
        'heading',
        'highlight_text',
        'description',
        'banner',
        'image_alt',
        'cta_text',
        'cta_subtext',
        'cta_url',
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