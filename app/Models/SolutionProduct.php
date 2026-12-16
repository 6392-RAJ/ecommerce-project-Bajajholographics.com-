<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionProduct extends Model
{
    use HasFactory;

    protected $table = 'solution_products';

    protected $fillable = [
        'solution_page_id',
        'name',
        'slug',
        'small_heading',
        'short_name',
        'type',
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