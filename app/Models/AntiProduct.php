<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntiProduct extends Model
{
    use HasFactory;

    protected $table = 'anti_products';

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'image',
        'meta_title',
        'meta_description',
        'meta_og',
        'meta_keywords',
        'canonical_url',
        'status',
    ];
}