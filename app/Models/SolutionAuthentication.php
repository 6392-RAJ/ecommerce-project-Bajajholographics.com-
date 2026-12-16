<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionAuthentication extends Model
{
    use HasFactory;

    protected $table = 'solution_authentications';

    protected $fillable = [
        'category',
        'title',
        'slug',
        'short_description',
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
}