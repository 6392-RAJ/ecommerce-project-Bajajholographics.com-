<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HologramProduct extends Model
{
    use HasFactory;

    protected $table = 'hologram_products';

    protected $fillable = [
        'solution_page_id',
        'name',
        'slug',
        'badge',
        'small_heading',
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
        'status' => 'boolean',
    ];

    public function solution()
    {
        return $this->belongsTo(
            SolutionPage::class,
            'solution_page_id'
        );
    }
}