<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionPage extends Model
{
    use HasFactory;

    protected $table = 'solution_pages';

    protected $fillable = [
        'name',
        'status',
        'icon',
        'slug',
        'heading',
        'image'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function banner()
    {
        return $this->hasOne(
            SolutionBanner::class,
            'solution_page_id'
        );
    }

    public function products()
    {
        return $this->hasMany(
            SolutionProduct::class,
            'solution_page_id'
        );
    }
    public function hologramProducts()
    {
        return $this->hasMany(
            HologramProduct::class,
            'solution_page_id'
        );
    }
}