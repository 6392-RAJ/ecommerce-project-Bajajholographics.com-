<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificationMembership extends Model
{
    protected $table = 'certifications_memberships';

    protected $fillable = [
        'type',
        'code',
        'name',
        'label',
        'description',
        'image',
        'image_alt',
        'slug',
        'sort_order',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'og_type',
        'robots',
    ];

    protected $casts = [
        'status' => 'integer',
        'sort_order' => 'integer',
    ];
}