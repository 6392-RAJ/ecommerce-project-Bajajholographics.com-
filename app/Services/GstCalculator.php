<?php

namespace App\Services;

class GstCalculator
{
    /**
     * Intra-state = buyer/consignee ka state code company ke state code ke barabar.
     */
    public static function isIntraState(?string $placeOfSupplyCode): bool
    {
        return $placeOfSupplyCode === config('quotation.company.state_code');
    }

    /**
     * @param array<int, array> $items  quantity, unit_price, gst_rate, hsn_code, machine_name, model, specifications
     */
    public static function summarize(array $items, bool $intraState): array
    {
        $rows = [];
        $groups = [];
        $tot = ['taxable' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'igst' => 0.0];

        foreach ($items as $i => $item) {
            $qty     = (float) $item['quantity'];
            $rate    = (float) $item['unit_price'];
            $gstPct  = (float) ($item['gst_rate'] ?? 0);
            $taxable = round($qty * $rate, 2);

            if ($intraState) {
                $cgst = round($taxable * $gstPct / 200, 2);
                $sgst = $cgst;
                $igst = 0.0;
            } else {
                $cgst = 0.0;
                $sgst = 0.0;
                $igst = round($taxable * $gstPct / 100, 2);
            }

            $tax = $cgst + $sgst + $igst;

            $rows[] = [
                'sl'       => $i + 1,
                'name'     => $item['machine_name'] ?? '',
                'model'    => $item['model'] ?? '',
                'specs'    => $item['specifications'] ?? '',
                'hsn'      => $item['hsn_code'] ?? '',
                'gst_rate' => $gstPct,
                'qty'      => $qty,
                'rate'     => $rate,
                'taxable'  => $taxable,
                'cgst'     => $cgst,
                'sgst'     => $sgst,
                'igst'     => $igst,
                'tax'      => $tax,
                'total'    => round($taxable + $tax, 2),
            ];

            $key = ($item['hsn_code'] ?? '').'|'.$gstPct;
            $groups[$key] ??= [
                'hsn' => $item['hsn_code'] ?? '', 'rate' => $gstPct,
                'taxable' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'igst' => 0.0,
            ];
            $groups[$key]['taxable'] += $taxable;
            $groups[$key]['cgst']    += $cgst;
            $groups[$key]['sgst']    += $sgst;
            $groups[$key]['igst']    += $igst;

            $tot['taxable'] += $taxable;
            $tot['cgst']    += $cgst;
            $tot['sgst']    += $sgst;
            $tot['igst']    += $igst;
        }

        $taxTotal = round($tot['cgst'] + $tot['sgst'] + $tot['igst'], 2);
        $grand    = round($tot['taxable'] + $taxTotal, 2);

        return [
            'rows'        => $rows,
            'groups'      => array_values($groups),
            'taxable'     => round($tot['taxable'], 2),
            'cgst'        => round($tot['cgst'], 2),
            'sgst'        => round($tot['sgst'], 2),
            'igst'        => round($tot['igst'], 2),
            'tax'         => $taxTotal,
            'grand'       => $grand,
            'intra'       => $intraState,
            'grand_words' => self::inWords($grand),
            'tax_words'   => self::inWords($taxTotal),
        ];
    }

    /** Example: "INR Five Hundred Ninety Seven and Sixty paise Only" */
    public static function inWords(float $amount): string
    {
        $amount = round($amount, 2);
        $rupees = (int) floor($amount);
        $paise  = (int) round(($amount - $rupees) * 100);

        $text = 'INR '.self::words($rupees);
        if ($paise > 0) {
            $text .= ' and '.self::words($paise).' paise';
        }

        return $text.' Only';
    }

    private static function words(int $n): string
    {
        if ($n === 0) {
            return 'Zero';
        }

        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
                 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
                 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $two = fn (int $x) => $x < 20
            ? $ones[$x]
            : trim($tens[intdiv($x, 10)].' '.$ones[$x % 10]);

        $parts = [];

        $crore = intdiv($n, 10000000);
        $n %= 10000000;
        $lakh = intdiv($n, 100000);
        $n %= 100000;
        $thousand = intdiv($n, 1000);
        $n %= 1000;
        $hundred = intdiv($n, 100);
        $n %= 100;

        if ($crore)    $parts[] = self::words($crore).' Crore';
        if ($lakh)     $parts[] = $two($lakh).' Lakh';
        if ($thousand) $parts[] = $two($thousand).' Thousand';
        if ($hundred)  $parts[] = $ones[$hundred].' Hundred';
        if ($n)        $parts[] = $two($n);

        return implode(' ', $parts);
    }
}