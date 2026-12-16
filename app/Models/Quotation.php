<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    protected $fillable = [
        'ref_no', 'quotation_date',
        'customer_name', 'customer_address', 'customer_contact', 'customer_email',
        'buyer_gstin', 'buyer_state', 'buyer_state_code',
        'consignee_name', 'consignee_address', 'consignee_gstin',
        'consignee_state', 'consignee_state_code',
        'terms', 'exclusions', 'grand_total',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'grand_total'    => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (Quotation $quotation) {
            if (! $quotation->ref_no) {
                $quotation->ref_no = static::nextRefNo($quotation->quotation_date ?? now());
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    /** Indian financial year (April to March), e.g. 2026-27. */
    public static function financialYear(Carbon $date): string
    {
        $startYear = $date->month >= 4 ? $date->year : $date->year - 1;

        return $startYear.'-'.str_pad((string) (($startYear + 1) % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function nextRefNo($date): string
    {
        $date = Carbon::parse($date);
        $fy = static::financialYear($date);
        $count = static::where('ref_no', 'like', '%/'.$fy)->count();

        return sprintf('%s-%d/%s', config('quotation.ref_prefix'), config('quotation.ref_start') + $count, $fy);
    }

    /**
     * Parses "# Section", "Label: value" and plain text lines.
     * Used for terms, machine details and technical specifications.
     */
    public static function parseLines(?string $text): array
    {
        $rows = [];

        foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            if (str_starts_with($line, '#')) {
                $rows[] = ['type' => 'section', 'title' => trim(substr($line, 1))];
            } elseif (str_contains($line, ':')) {
                [$label, $value] = array_map('trim', explode(':', $line, 2));
                $rows[] = ['type' => 'pair', 'label' => $label, 'value' => $value];
            } else {
                $rows[] = ['type' => 'text', 'text' => $line];
            }
        }

        return $rows;
    }

    /** Plain list of non-empty lines. */
    public static function lines(?string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)),
            fn ($line) => $line !== ''));
    }

    /** Indian grouping: 4650000 becomes 46,50,000. */
    public static function inr(float $amount): string
    {
        $negative = $amount < 0;
        $amount = abs($amount);
        $whole = (int) floor($amount);
        $paise = (int) round(($amount - $whole) * 100);

        $digits = (string) $whole;
        if (strlen($digits) > 3) {
            $head = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($digits, 0, -3));
            $digits = $head.','.substr($digits, -3);
        }

        if ($paise > 0) {
            $digits .= '.'.str_pad((string) $paise, 2, '0', STR_PAD_LEFT);
        }

        return ($negative ? '-' : '').$digits;
    }
    public function isInterState(): bool
    {
        return $this->buyer_state_code !== config('quotation.seller_state_code');
    }
    
    public function getGstTotalAttribute(): float
    {
        return $this->items->sum(fn ($i) => $i->amount * $i->gst_rate / 100);
    }
}