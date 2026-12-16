<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\QuotationMail;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Services\GstCalculator;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::latest('quotation_date')->latest('id')->paginate(15);

        return view('admin.quotations.index', compact('quotations'));
    }

    public function create()
    {
        return view('admin.quotations.create', [
            'quotation' => new Quotation(['quotation_date' => now()]),
        ]);
    }

    public function store(Request $request)
    {
        $quotation = new Quotation();
        $this->save($quotation, $this->validated($request));

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation '.$quotation->ref_no.' created.');
    }

    public function show(Quotation $quotation)
    {
        $quotation->load('items');

        return view('admin.quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation)
    {
        $quotation->load('items');

        return view('admin.quotations.edit', compact('quotation'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $this->save($quotation, $this->validated($request));

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation '.$quotation->ref_no.' updated.');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();

        return redirect()->route('admin.quotations.index')->with('success', 'Quotation deleted.');
    }

    public function template(Quotation $quotation)
    {
        $quotation->load('items');

        return view('admin.quotations.template', $this->documentData(
            $quotation,
            $this->logoPath(false),
            false
        ));
    }

    public function pdf(Quotation $quotation)
    {
        return $this->buildPdf($quotation)->download($this->pdfFilename($quotation));
    }

    public function sendEmail(Request $request, Quotation $quotation)
    {
        $data = $request->validate([
            'email'   => ['required', 'email'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $pdfContent = $this->buildPdf($quotation)->output();

            Mail::to($data['email'])->send(
                new QuotationMail($quotation, $data['message'] ?? null, $pdfContent)
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Email nahi gaya. Mail settings check karo.');
        }

        return back()->with('success', 'Quotation email par bhej diya gaya.');
    }

    public function sharePdf(Quotation $quotation)
    {
        return $this->buildPdf($quotation)->stream($this->pdfFilename($quotation));
    }

    private function buildPdf(Quotation $quotation)
    {
        $quotation->load('items');

        return Pdf::loadView('admin.quotations.template', $this->documentData(
                $quotation,
                $this->logoPath(true),
                true
            ))
            ->setPaper('a4', 'portrait');
    }

    private function pdfFilename(Quotation $quotation): string
    {
        return str_replace('/', '-', $quotation->ref_no).'.pdf';
    }

    private function logoPath(bool $forPdf): string
    {
        $path = config('quotation.company.logo', 'image/logo/lOGO_2.png');
    
        // Local path (URL nahi): purana behaviour
        if (! str_starts_with($path, 'http')) {
            return $forPdf ? public_path($path) : asset($path);
        }
    
        // Browser view: URL as-is
        if (! $forPdf) {
            return $path;
        }
    
        // PDF: pehle server ki local file try karo
        $local = public_path(ltrim((string) parse_url($path, PHP_URL_PATH), '/'));
        if (is_file($local)) {
            return $local;
        }
    
        // Fallback: URL se image download karke base64 data URI bana do
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)->get($path);
            if ($response->successful()) {
                $mime = $response->header('Content-Type') ?: 'image/png';
                return 'data:'.$mime.';base64,'.base64_encode($response->body());
            }
        } catch (\Throwable $e) {
            report($e);
        }
    
        return '';
    }

    private function documentData(Quotation $quotation, string $logo, bool $isPdf): array
    {
        $placeCode = $quotation->consignee_state_code ?: $quotation->buyer_state_code;
        $intra     = GstCalculator::isIntraState($placeCode);
    
        $buyer = [
            'name'       => $quotation->customer_name,
            'address'    => $quotation->customer_address,
            'contact'    => $quotation->customer_contact,
            'email'      => $quotation->customer_email,
            'gstin'      => $quotation->buyer_gstin,
            'state'      => $quotation->buyer_state,
            'state_code' => $quotation->buyer_state_code,
        ];
    
        // Consignee khali ho to buyer ki details
        $consignee = [
            'name'       => $quotation->consignee_name ?: $buyer['name'],
            'address'    => $quotation->consignee_address ?: $buyer['address'],
            'gstin'      => $quotation->consignee_gstin ?: $buyer['gstin'],
            'state'      => $quotation->consignee_state ?: $buyer['state'],
            'state_code' => $quotation->consignee_state_code ?: $buyer['state_code'],
        ];
    
        return [
            'quotation'  => $quotation,
            'company'    => config('quotation.company'),
            'bank'       => config('quotation.bank'),
            'title'      => config('quotation.document_title'),
            'logo'       => $logo,
            'isPdf'      => $isPdf,
            'terms'      => Quotation::parseLines($quotation->terms),
            'exclusions' => Quotation::lines($quotation->exclusions),
            'buyer'      => $buyer,
            'consignee'  => $consignee,
            'gst'        => GstCalculator::summarize($quotation->items->toArray(), $intra),
        ];
    }

    private function validated(Request $request): array
    {
        $gstin = 'regex:/^([0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z])?$/';
    
        return $request->validate([
            'quotation_date'          => ['required', 'date'],
    
            'customer_name'           => ['required', 'string', 'max:255'],
            'customer_address'        => ['nullable', 'string', 'max:500'],
            'customer_contact'        => ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'buyer_gstin'             => ['nullable', 'string', 'size:15', $gstin],
            'buyer_state_code'        => ['required', 'string', 'in:'.implode(',', array_keys(config('quotation.states')))],
    
            'consignee_name'          => ['nullable', 'string', 'max:255'],
            'consignee_address'       => ['nullable', 'string', 'max:500'],
            'consignee_gstin'         => ['nullable', 'string', 'size:15', $gstin],
            'consignee_state_code'    => ['nullable', 'string', 'in:'.implode(',', array_keys(config('quotation.states')))],
    
            'terms'                   => ['nullable', 'string'],
            'exclusions'              => ['nullable', 'string'],
    
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.machine_name'    => ['required', 'string', 'max:255'],
            'items.*.model'           => ['nullable', 'string', 'max:100'],
            'items.*.hsn_code'        => ['required', 'string', 'max:10'],
            'items.*.gst_rate'        => ['required', 'numeric', 'min:0', 'max:100'],
            'items.*.quantity'        => ['required', 'integer', 'min:1'],
            'items.*.unit_price'      => ['required', 'numeric', 'min:0'],
            'items.*.highlights'      => ['nullable', 'string'],
            'items.*.components'      => ['nullable', 'string'],
            'items.*.specifications'  => ['nullable', 'string'],
        ]);
    }

    private function save(Quotation $quotation, array $data): void
    {
        DB::transaction(function () use ($quotation, $data) {
            $states = config('quotation.states');
    
            // Form mein sirf code aata hai, naam yahan set karo
            $data['buyer_state'] = $states[$data['buyer_state_code']] ?? null;
    
            if (! empty($data['consignee_state_code'])) {
                $data['consignee_state'] = $states[$data['consignee_state_code']] ?? null;
            } else {
                $data['consignee_state_code'] = null;
                $data['consignee_state'] = null;
            }
    
            $items = collect($data['items'])->values()->map(function (array $item, int $i) {
                $item['sort_order'] = $i;
                $item['amount']     = round($item['quantity'] * $item['unit_price'], 2); // taxable value
                $item['gst_rate']   = round((float) $item['gst_rate'], 2);
                return $item;
            });
    
            // GST total: har item ka GST alag round karke jodo
            $grand = $items->sum(fn ($item) => $item['amount'] + round($item['amount'] * $item['gst_rate'] / 100, 2));
    
            $quotation->fill(Arr::except($data, 'items'));
            $quotation->grand_total = round($grand, 2);
            $quotation->save();
    
            QuotationItem::where('quotation_id', $quotation->id)->delete();
            $quotation->items()->createMany($items->all());
        });
    }
}