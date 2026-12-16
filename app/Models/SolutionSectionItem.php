<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionSectionItem extends Model
{
    use HasFactory;

    protected $table = 'solution_section_items';

    protected $fillable = [
        'solution_section_id',
        'label',
        'title',
        'description',
        'image',
        'image_alt',
        'button_text',
        'button_url',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(SolutionSection::class,'solution_section_id');
    }
}