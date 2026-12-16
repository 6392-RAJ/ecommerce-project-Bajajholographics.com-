<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionHologram extends Model
{
    use HasFactory;

    protected $table = 'solution_holograms';

    protected $fillable = [
        'solution_page_id',
        'title',
        'short_description',
        'description',
        'image',
        'image_alt',
        'sort_order',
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