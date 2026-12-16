<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionSection extends Model
{
    use HasFactory;

    protected $table = 'solution_sections';

    protected $fillable = [
        'solution_page_id',
        'section_type',
        'main_heading',
        'heading',
        'short_description',
        'content',
        'image',
        'image_alt',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function solutionPage()
    {
        return $this->belongsTo(
            SolutionPage::class,
            'solution_page_id'
        );
    }

    public function items()
    {
        return $this->hasMany(
            SolutionSectionItem::class,
            'solution_section_id'
        )->orderBy('sort_order');
    }
}