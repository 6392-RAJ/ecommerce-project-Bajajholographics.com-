<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureSlider extends Model
{
    use HasFactory;

    protected $table = 'infrastructure_sliders';

    protected $fillable = [
        'main_heading',
        'heading',
        'short_description',
        'image',
        'image_alt',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'status',
    ];
}