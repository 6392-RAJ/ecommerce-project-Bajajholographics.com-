<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller
{
    private function getCompany()
    {
        return DB::table('company_detail')->orderBy('id')->first();
    }

    public function index()
    {
        return view('admin.company-profile', [
            'company' => $this->getCompany(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_mobile' => [
                'nullable', 'regex:/^[0-9+\-\s()]{7,20}$/'
            ],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_pan' => [
                'nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'
            ],
            'company_gstin' => [
                'nullable',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/'
            ],
            'business_type' => [
                'nullable',
                Rule::in([
                    'Proprietorship',
                    'Partnership',
                    'LLP',
                    'Private Limited',
                    'Public Limited',
                    'Other',
                ]),
            ],
            'company_aadhaar' => [
                'nullable', 'regex:/^[0-9]{12}$/'
            ],
        ]);

        $company = $this->getCompany();

        $data['company_pan'] = isset($data['company_pan'])
            ? strtoupper($data['company_pan']) : null;

        $data['company_gstin'] = isset($data['company_gstin'])
            ? strtoupper($data['company_gstin']) : null;

        // Encrypt Aadhaar before storing it.
        unset($data['company_aadhaar']);

        if ($request->filled('company_aadhaar')) {
            $data['company_aadhaar'] =$request->input('company_aadhaar');
        }

        if ($company) {
            // Keep existing Aadhaar if the field was left blank.
            DB::table('company_detail')
                ->where('id', $company->id)
                ->update($data);
        } else {
            DB::table('company_detail')->insert($data);
        }

        return redirect()
            ->route('admin.company-profile')
            ->with('success', 'Company profile updated successfully.');
    }
}