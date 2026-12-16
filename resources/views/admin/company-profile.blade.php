@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h3>Company Profile</h3>

    @if(session('success'))
        <div class="alert alert-success" id="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.company-profile.update') }}">
        @csrf

        <div class="card">
            <div class="card-header">
                <h5>Business Details</h5>
            </div>

            <div class="card-body row">
                <div class="form-group col-md-6">
                    <label>Company Name <span style="color:red;">*</span></label>
                    <input name="company_name" required maxlength="255"
                        class="form-control"
                        value="{{ old('company_name', $company->company_name ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                    <label>Owner / Authorized Person</label>
                    <input name="owner_name" maxlength="255"
                        class="form-control"
                        value="{{ old('owner_name', $company->owner_name ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                    <label>Company Email<span style="color:red;">*</span></label>
                    <input type="email" name="company_email"
                        class="form-control"
                        value="{{ old('company_email', $company->company_email ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                    <label>Company Mobile<span style="color:red;">*</span></label>
                    <input name="company_mobile" maxlength="20"
                        class="form-control"
                        value="{{ old('company_mobile', $company->company_mobile ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                    <label>Website</label>
                    <input type="url" name="company_website"
                        class="form-control"
                        value="{{ old('company_website', $company->company_website ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                    <label>Business Type</label>
                    <select name="business_type" class="form-control">
                        <option value="">Select business type</option>
                        @foreach([
                           'Private Limited', 'Public Limited', 'Other'
                        ] as $type)
                            <option value="{{ $type }}"
                                @selected(old('business_type', $company->business_type ?? '') === $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-12">
                    <label>Company Address</label>
                    <textarea name="company_address" rows="3"
                        class="form-control">{{ old('company_address', $company->company_address ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Business Identity</h5>
            </div>

            <div class="card-body row">
                <div class="form-group col-md-4">
                    <label>PAN Number</label>
                    <input name="company_pan" maxlength="12"
                        pattern="[A-Za-z]{5}[0-9]{4}[A-Za-z]"
                        class="form-control text-uppercase"
                        value="{{ old('company_pan', $company->company_pan ?? '') }}">
                </div>

                <div class="form-group col-md-4">
                    <label>GSTIN</label>
                    <input name="company_gstin" maxlength="15"
                        class="form-control text-uppercase"
                        value="{{ old('company_gstin', $company->company_gstin ?? '') }}">
                </div>

                <div class="form-group col-md-4">
                    <label>Aadhaar Number<span style="color:red;">*</span></label>
                    <input type="text" name="company_aadhaar"
                        inputmode="numeric" maxlength="12"
                        pattern="[0-9]{12}" autocomplete="off"
                        class="form-control"
                        placeholder="Leave blank to keep existing value" value="{{ old('company_aadhaar', $company->company_aadhaar ?? '') }}">
                    <small class="text-red">
                        Note: Aadhaar number is mandatory.
                    </small>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Company Profile
        </button>
    </form>
</div>

<script>
setTimeout(function () {
    const message = document.getElementById('success-message');
    if (message) message.remove();
}, 5000);
</script>
@endsection