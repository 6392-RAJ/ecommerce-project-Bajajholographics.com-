@extends('admin.layouts.app')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>
    .industry-offerings-page {
        background: #f5f6f8;
        min-height: calc(100vh - 57px);
        padding: 25px;
    }

    .industry-offerings-page .card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }

    .industry-offerings-page .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 4px;
    }

    .industry-offerings-page .page-subtitle {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 0;
    }

    .industry-offerings-page .btn-danger {
        background: #dc2626;
        border-color: #dc2626;
    }

    .industry-offerings-page .btn-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .industry-offerings-page .table > :not(caption) > * > * {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .industry-offerings-page .table thead th {
        background: #212529;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .offering-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    .no-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        background: #f1f3f5;
        border: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 11px;
    }

    .industry-badge {
        background: #f1f3f5;
        color: #495057;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .category-badge {
        background: #fff1f2;
        color: #dc2626;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .offering-name {
        font-weight: 600;
        color: #212529;
        font-size: 14px;
    }

    .offering-slug {
        color: #adb5bd;
        font-size: 11px;
        margin-top: 3px;
    }

    .status-switch {
        width: 46px;
        height: 24px;
        border-radius: 30px;
        border: 0;
        position: relative;
        cursor: pointer;
        padding: 0;
        transition: .2s;
    }

    .status-switch.active {
        background: #22c55e;
    }

    .status-switch.inactive {
        background: #ced4da;
    }

    .status-knob {
        width: 18px;
        height: 18px;
        background: white;
        border-radius: 50%;
        position: absolute;
        top: 3px;
        transition: .2s;
        box-shadow: 0 1px 3px rgba(0,0,0,.25);
    }

    .status-switch.active .status-knob {
        left: 25px;
    }

    .status-switch.inactive .status-knob {
        left: 3px;
    }

    .status-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        margin-top: 4px;
    }

    .status-label.active {
        color: #16a34a;
    }

    .status-label.inactive {
        color: #9ca3af;
    }

    .offering-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(0,0,0,.65);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
    }

    .offering-modal.show {
        display: flex;
    }

    .offering-modal-dialog {
        width: 100%;
        max-width: 950px;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
        margin: auto;
    }

    .offering-modal-header {
        background: #212529;
        color: #fff;
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .offering-modal-header h5 {
        margin: 0;
        font-weight: 600;
    }

    .offering-modal-header small {
        color: #adb5bd;
    }

    .modal-close-btn {
        width: 35px;
        height: 35px;
        border: 0;
        background: rgba(255,255,255,.1);
        color: #fff;
        border-radius: 8px;
        font-size: 23px;
        line-height: 1;
        cursor: pointer;
    }

    .modal-close-btn:hover {
        background: rgba(255,255,255,.2);
    }

    .offering-modal-body {
        padding: 25px;
        max-height: calc(100vh - 180px);
        overflow-y: auto;
    }

    .form-section-title {
        font-size: 17px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 4px;
    }

    .form-section-description {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 20px;
    }

    .section-divider {
        border-top: 1px solid #e9ecef;
        margin: 25px 0;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #343a40;
    }

    .form-control,
    .form-select {
        border-radius: 7px;
        font-size: 14px;
        min-height: 42px;
    }

    textarea.form-control {
        min-height: 100px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 .2rem rgba(220,38,38,.12);
    }

    .current-image-box {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 12px;
        margin-top: 15px;
        display: none;
    }

    .current-image-box img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
    }

    .offering-modal-footer {
        border-top: 1px solid #dee2e6;
        background: #f8f9fa;
        padding: 15px 22px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    @media(max-width: 767px) {

        .industry-offerings-page {
            padding: 15px;
        }

        .page-title {
            font-size: 23px !important;
        }

        .offering-modal {
            padding: 10px;
        }

        .offering-modal-body {
            padding: 18px;
        }

    }

</style>



<div class="industry-offerings-page">
    <div class="card">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h3 class="page-title">
                        Industry Product and Solution
                    </h3>

                    <p class="page-subtitle">
                        Manage industry products, solutions and SEO information.
                    </p>

                </div>


                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <button
                        type="button"
                        class="btn btn-danger px-4 py-2"
                        onclick="openAddModal()">

                        <i class="fas fa-plus me-1"></i>

                        Add 

                    </button>

                </div>

            </div>

        </div>

    </div>




    <div class="card">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1 fw-bold">
                        All Industry Product and Solution
                    </h5>

                </div>


                <span
                    id="totalCount"
                    class="badge text-bg-secondary">

                    {{ $offerings->count() }} Records

                </span>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Image</th>

                            <th>Industry</th>

                            <th>Product / Solution</th>

                            <th>Category</th>

                            <th class="text-center">
                                Sort
                            </th>

                            <th class="text-center">
                                Status
                            </th>

                            <th class="text-center">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody id="offeringsTableBody">

                    @forelse($offerings as $index => $offering)

                        <tr class="offering-row"
                            id="offering-row-{{ $offering->id }}"
                            data-industry="{{ $offering->industry_id }}"
                            data-search="{{ strtolower(
                                $offering->name . ' ' .
                                ($offering->category ?? '') . ' ' .
                                ($offering->industry_name ?? '')
                            ) }}">

                            <td>
                                <strong>
                                    {{ $index + 1 }}
                                </strong>
                            </td>

                            <td>

                                @if($offering->image)

                                    <img
                                        src="{{ rtrim(env('FRONTEND_URL'), '/') }}/industry/product-solutions/{{ $offering->image }}"
                                        alt="{{ $offering->image_alt ?? $offering->name }}"
                                        class="offering-image">

                                @else

                                    <div class="no-image">
                                        No Image
                                    </div>

                                @endif

                            </td>

                            <td>

                                <span class="industry-badge">

                                    {{ $offering->industry_name ?? 'N/A' }}

                                </span>

                            </td>


                            <td>

                                <div class="offering-name">

                                    {{ $offering->name }}

                                </div>

                                <div class="offering-slug">

                                    /{{ $offering->slug }}

                                </div>

                            </td>

                            <td>

                                @if($offering->category)

                                    <span class="category-badge">

                                        {{ $offering->category }}

                                    </span>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                <strong>
                                    {{ $offering->sort_order }}
                                </strong>

                            </td>

                            <td class="text-center">

                                <button
                                    type="button"
                                    id="status-btn-{{ $offering->id }}"
                                    onclick="changeStatus(
                                        {{ $offering->id }},
                                        {{ $offering->status }}
                                    )"
                                    class="status-switch
                                    {{ $offering->status == 1
                                        ? 'active'
                                        : 'inactive' }}">

                                    <span class="status-knob"></span>

                                </button>


                                <span
                                    id="status-text-{{ $offering->id }}"
                                    class="status-label
                                    {{ $offering->status == 1
                                        ? 'active'
                                        : 'inactive' }}">

                                    {{ $offering->status == 1
                                        ? 'Active'
                                        : 'Inactive' }}

                                </span>

                            </td>

                            <td class="text-center">

                            <div class="d-flex justify-content-center gap-2">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="openEditModal({{ $offering->id }})">

                                        <i class="fas fa-edit"></i>
                                        Edit

                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="deleteOffering({{ $offering->id }})">

                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </button>
                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr id="emptyRow">
                            <td
                                colspan="8"
                                class="text-center py-5">

                                <div class="text-muted">
                                    No Industry product and solution Found
                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<div id="offeringModal" class="offering-modal">

    <div class="offering-modal-dialog">

        <div class="offering-modal-header">

            <div>

                <h5 id="modalTitle">
                    Add Industry Product and Solution
                </h5>

                <small id="modalSubtitle">
                    Add product or solution information.
                </small>

            </div>


            <button type="button"
                class="modal-close-btn"
                onclick="closeOfferingModal()">

                &times;

            </button>

        </div>



        <form id="offeringForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="offeringId">
            <div class="offering-modal-body">

                <div>

                    <div class="form-section-title">
                        Basic Information
                    </div>

                    <div class="form-section-description">
                        Enter product or solution information.
                    </div>


                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">

                                Industry
                                <span class="text-danger">*</span>

                            </label>


                            <select name="industry_id" id="industry_id"
                                class="form-select" required>

                                <option value="">Select Industry</option>

                                @foreach($industries as $industry)

                                    <option value="{{ $industry->id }}">

                                        {{ $industry->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Product / Solution Name
                                <span class="text-danger">*</span>

                            </label>


                            <input type="text" name="name" id="name"
                                class="form-control" maxlength="255"
                                placeholder="Example: Shrink Sleeves"
                                required>

                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Category / Heading
                            </label>


                            <input type="text" name="category" id="category"
                                class="form-control" maxlength="255"
                                placeholder="Example: PACKAGING SECURITY">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Sort Order
                            </label>


                            <input type="number" name="sort_order"
                                id="sort_order" class="form-control"
                                value="0" min="0">

                        </div>

                        <div class="col-12">

                            <label class="form-label">

                                Description
                                <span class="text-danger">*</span>

                            </label>


                            <textarea name="description" id="description"
                                class="form-control"
                                rows="5" placeholder="Enter product or solution description..." required></textarea>

                        </div>

                    </div>

                </div>



                <div class="section-divider"></div>

                <div>

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label">
                                Image
                            </label>


                            <input type="file"
                                name="image"
                                id="image"
                                class="form-control" 
                                accept=".jpg,.jpeg,.png,.webp" required>


                            <small class="text-muted">
                                JPG, JPEG, PNG or WEBP. Maximum 5MB.
                            </small>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Image Alt Text
                            </label>


                            <input type="text"
                                name="image_alt"
                                id="image_alt"
                                class="form-control"
                                maxlength="255"
                                placeholder="Example: Shrink Sleeves">

                        </div>

                    </div>

                    <div id="existingImageBox"
                        class="current-image-box">


                        <div class="small fw-bold mb-2">
                            Current Image
                        </div>


                        <img id="existingImagePreview"
                            src=""
                            alt="">

                    </div>

                </div>



                <div class="section-divider"></div>
                <div>

                    <div class="form-section-title">
                        Status
                    </div>


                    <div class="mt-3">

                        <select
                            name="status"
                            id="status"
                            class="form-select">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>



                <div class="section-divider"></div>

                <div>

                    <div class="form-section-title">
                        SEO Settings
                    </div>

                    <div class="form-section-description">
                        Search engine and social media information.
                    </div>


                    <div class="row g-3">


                        <div class="col-12">

                            <label class="form-label">
                                Meta Title
                            </label>


                            <input type="text"
                                name="meta_title"
                                id="meta_title"
                                class="form-control"
                                maxlength="255"
                                placeholder="Example: Shrink Sleeves | Bajaj Holographics">

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                Meta Description
                            </label>


                            <textarea name="meta_description"
                                id="meta_description"
                                class="form-control"
                                rows="3"
                                placeholder="Enter meta description..."></textarea>

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                Meta Keywords
                            </label>


                            <textarea name="meta_keywords"
                                id="meta_keywords"
                                class="form-control"
                                rows="2"
                                placeholder="security labels, hologram labels, FMCG labels"></textarea>

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Canonical URL
                            </label>


                            <input type="text"
                                name="canonical_url"
                                id="canonical_url"
                                class="form-control"
                                maxlength="500"
                                placeholder="https://example.com/industry/shrink-sleeves">

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Open Graph Title
                            </label>


                            <input type="text"
                                name="og_title"
                                id="og_title"
                                class="form-control"
                                maxlength="255"
                                placeholder="Social media title">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                OG Type
                            </label>


                            <select name="og_type" id="og_type" class="form-select">
                                <option value="website"> website </option>
                                <option value="article"> article </option>
                            </select>

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                Open Graph Description
                            </label>


                            <textarea name="og_description"
                                id="og_description"
                                class="form-control"
                                rows="3"
                                placeholder="Description for social media sharing"></textarea>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Robots
                            </label>


                            <select
                                name="robots"
                                id="robots"
                                class="form-select">

                                <option value="index, follow">
                                    index, follow
                                </option>

                                <option value="noindex, follow">
                                    noindex, follow
                                </option>

                                <option value="index, nofollow">
                                    index, nofollow
                                </option>

                                <option value="noindex, nofollow">
                                    noindex, nofollow
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>

            <div class="offering-modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeOfferingModal()">

                    Cancel

                </button>


                <button
                    type="submit"
                    id="submitButton"
                    class="btn btn-danger px-4">

                    Save

                </button>

            </div>


        </form>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const modal =document.getElementById('offeringModal');
    const form =document.getElementById('offeringForm');
    
    const csrfToken =document.querySelector(
            'meta[name="csrf-token"]')?.getAttribute('content');

    let editMode = false;
    window.openAddModal = function () {
        editMode = false;
        form.reset();
        document.getElementById('offeringId').value = '';
        document.getElementById('modalTitle').innerText =
            'Add Industry Product and Solution';
        document.getElementById('modalSubtitle').innerText =
            'Add product or solution information.';
        document.getElementById('submitButton').innerText ='Save Offering';
        document.getElementById('status').value ='1';
        document.getElementById('sort_order').value ='0';
        document.getElementById('og_type').value ='website';
        document.getElementById('robots').value ='index, follow';
        document.getElementById('existingImageBox').style.display ='none';
        modal.classList.add('show');
        document.body.style.overflow ='hidden';

    };
    window.closeOfferingModal = function () {
        modal.classList.remove('show');
        document.body.style.overflow ='';
    };

    window.openEditModal = async function (id) {

        try {
            Swal.fire({
                title: 'Loading...',
                text: 'Please wait.',
                allowOutsideClick: false,
                didOpen: function () {
                    Swal.showLoading();
                }

            });


            const response =
                await fetch(
                    "{{ url('/industry/offerings/edit') }}/" + id,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json'
                        }
                    }
                );


            const result =
                await response.json();


            Swal.close();


            if (
                !response.ok ||
                !result.success
            ) {

                throw new Error(
                    result.message ||
                    'Unable to load offering.'
                );

            }


            editMode = true;


            const data =
                result.data;

            document.getElementById(
                'offeringId'
            ).value =
                data.id;


            document.getElementById(
                'industry_id'
            ).value =
                data.industry_id;


            document.getElementById(
                'name'
            ).value =
                data.name ?? '';


            document.getElementById(
                'category'
            ).value =
                data.category ?? '';


            document.getElementById(
                'description'
            ).value =
                data.description ?? '';


            document.getElementById(
                'sort_order'
            ).value =
                data.sort_order ?? 0;


            document.getElementById(
                'status'
            ).value =
                data.status;

            document.getElementById(
                'image_alt'
            ).value =
                data.image_alt ?? '';


            document.getElementById(
                'meta_title'
            ).value =
                data.meta_title ?? '';


            document.getElementById(
                'meta_description'
            ).value =
                data.meta_description ?? '';


            document.getElementById(
                'meta_keywords'
            ).value =
                data.meta_keywords ?? '';


            document.getElementById(
                'canonical_url'
            ).value =
                data.canonical_url ?? '';


            document.getElementById(
                'og_title'
            ).value =
                data.og_title ?? '';


            document.getElementById(
                'og_description'
            ).value =
                data.og_description ?? '';


            document.getElementById(
                'og_type'
            ).value =
                data.og_type ?? 'website';


            document.getElementById(
                'robots'
            ).value =
                data.robots ??
                'index, follow';

            const imageBox =
                document.getElementById(
                    'existingImageBox'
                );

            const imagePreview =
                document.getElementById(
                    'existingImagePreview'
                );


            if (result.image_url) {

                imagePreview.src =
                    result.image_url;

                imagePreview.alt =
                    data.image_alt ||
                    data.name;

                imageBox.style.display =
                    'block';

            } else {

                imagePreview.src = '';

                imageBox.style.display =
                    'none';

            }

            document.getElementById(
                'modalTitle'
            ).innerText =
                'Edit Industry Product and Solution';


            document.getElementById(
                'modalSubtitle'
            ).innerText =
                'Update product, solution and SEO information.';


            document.getElementById(
                'submitButton'
            ).innerText =
                'Update  Product and Solution';


            modal.classList.add('show');

            document.body.style.overflow =
                'hidden';


        } catch (error) {


            Swal.close();


            Swal.fire({

                icon: 'error',

                title: 'Error',

                text: error.message,

                confirmButtonColor:
                    '#dc2626'

            });

        }

    };


    form.addEventListener(
        'submit',
        async function (e) {

            e.preventDefault();


            const formData =
                new FormData(form);


            let url;


            if (editMode) {

                const id =document.getElementById(
                        'offeringId').value;


                url ="{{ url('/industry/offerings/update') }}/"
                    + id;

            } else {

                url = "{{ route('industry.offering.store') }}";

            }


            const submitButton =
                document.getElementById(
                    'submitButton'
                );


            submitButton.disabled =
                true;


            submitButton.innerText =
                editMode
                    ? 'Updating...'
                    : 'Saving...';


            try {


                const response =
                    await fetch(
                        url,
                        {

                            method: 'POST',

                            headers: {

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'Accept':
                                    'application/json'

                            },

                            body:
                                formData

                        }
                    );


                const result =
                    await response.json();


                if (!response.ok) {


                    let message =
                        result.message ||
                        'Something went wrong.';


                    if (result.errors) {

                        message =
                            Object.values(
                                result.errors
                            )
                            .flat()
                            .join('<br>');

                    }


                    throw new Error(
                        message
                    );

                }


                closeOfferingModal();


                await Swal.fire({

                    icon: 'success',

                    title: 'Success',

                    text: result.message,

                    confirmButtonColor:
                        '#dc2626'

                });


                location.reload();


            } catch (error) {


                Swal.fire({

                    icon: 'error',

                    title: 'Error',

                    html:
                        error.message,

                    confirmButtonColor:
                        '#dc2626'

                });


            } finally {

                submitButton.disabled =
                    false;

                submitButton.innerText =
                    editMode
                        ? 'Update Product and Solution'
                        : 'Save Product and Solution';

            }

        }
    );


    window.changeStatus =
        async function (
            id,
            currentStatus
        ) {


            const newStatus =
                Number(currentStatus) === 1
                    ? 0
                    : 1;


            try {


                const response =
                    await fetch(
                        "{{ url('/industry/offerings/status') }}/"
                        + id,
                        {

                            method: 'POST',

                            headers: {

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json'

                            },

                            body:
                                JSON.stringify({
                                    status:
                                        newStatus
                                })

                        }
                    );


                const result =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Status update failed.'
                    );

                }


                const button =
                    document.getElementById(
                        'status-btn-' + id
                    );


                const text =
                    document.getElementById(
                        'status-text-' + id
                    );


                if (newStatus === 1) {


                    button.classList.remove(
                        'inactive'
                    );

                    button.classList.add(
                        'active'
                    );


                    text.classList.remove(
                        'inactive'
                    );

                    text.classList.add(
                        'active'
                    );

                    text.innerText =
                        'Active';


                } else {


                    button.classList.remove(
                        'active'
                    );

                    button.classList.add(
                        'inactive'
                    );


                    text.classList.remove(
                        'active'
                    );

                    text.classList.add(
                        'inactive'
                    );

                    text.innerText =
                        'Inactive';

                }


                button.setAttribute(
                    'onclick',
                    `changeStatus(${id}, ${newStatus})`
                );


                Swal.fire({

                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title:
                        result.message,
                    showConfirmButton:
                        false,
                    timer: 1800

                });


            } catch (error) {


                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text:error.message,
                    confirmButtonColor:
                        '#dc2626'

                });

            }

        };


    window.deleteOffering =
        async function (id) {

            const confirmation =
                await Swal.fire({

                    title: 'Delete Product and Solution?',
                    text: 'This offering and its image will be permanently deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor:'#dc2626',
                    cancelButtonColor:'#6c757d',
                    confirmButtonText:'Yes, Delete',
                    cancelButtonText:'Cancel'
                });


            if (!confirmation.isConfirmed) {
                return;
            }

            try {
                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });


                const response =
                    await fetch(
                        "{{ url('/industry/offerings/delete') }}/"
                        + id,
                        {
                            method:'DELETE',
                            headers: {
                                'X-CSRF-TOKEN':csrfToken,
                                'Accept':'application/json'
                            }
                        }
                    );


                const result =await response.json();
                if (!response.ok) {
                    throw new Error(
                        result.message ||
                        'Delete failed.'
                    );

                }


                const row = document.getElementById(
                        'offering-row-' + id);


                if (row) {
                    row.remove();
                }


                Swal.fire({
                    icon:'success',
                    title:'Deleted',
                    text:result.message,
                    confirmButtonColor:
                        '#dc2626'
                });

                updateTotalCount();

            } catch (error) {

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:error.message,
                    confirmButtonColor:'#dc2626'

                });

            }

        };

    const searchInput =document.getElementById('searchOffering');
    const filterIndustry =document.getElementById('filterIndustry');

    function filterOfferings()
    {
        const search =searchInput.value .toLowerCase() .trim();


        const industry =filterIndustry.value;
        const rows =document.querySelectorAll(
                '.offering-row');
        let count = 0;


        rows.forEach(function (row) {

            const searchData =row.dataset.search ||'';
            const industryData =row.dataset.industry ||'';
            const matchesSearch =!search ||searchData.includes(
                    search);

            const matchesIndustry =
                !industry ||
                industryData === industry;


            if (matchesSearch &&
                matchesIndustry) {
                row.style.display ='';
                count++;
            } else {
                row.style.display ='none';
            }
        });


        document.getElementById('totalCount').innerText =
            count + ' Records';
    }
    searchInput.addEventListener('input',filterOfferings);
    filterIndustry.addEventListener('change',filterOfferings);
    function updateTotalCount()
    {

        const rows =document.querySelectorAll(
                '.offering-row');
        let count = 0;
        rows.forEach(function (row) {

            if (row.style.display !==
                'none') {

                count++;

            }

        });


        document.getElementById('totalCount').innerText =
            count + ' Records';
    }


    modal.addEventListener('click',
        function (e) {
            if (e.target === modal) {
                closeOfferingModal();
            }

        }
    );


    document.addEventListener(
        'keydown',
        function (e) {

            if (e.key === 'Escape' &&
                modal.classList.contains('show')) {
                closeOfferingModal();
            }
        }
    );

});

</script>

@endsection