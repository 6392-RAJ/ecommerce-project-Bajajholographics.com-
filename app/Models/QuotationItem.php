<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationItem extends Model
{
    protected $fillable = [
        'sort_order', 'machine_name', 'model', 'hsn_code', 'quantity',
        'unit_price', 'gst_rate', 'amount',
        'highlights', 'components', 'specifications',
    ];

    protected $casts = [
        'unit_price' => 'float',
        'amount'     => 'float',
        'gst_rate'   => 'float',
        'quantity'   => 'integer',
    ];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }
}