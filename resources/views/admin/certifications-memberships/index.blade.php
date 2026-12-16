@extends('admin.layouts.app')
@section('content')

<style>

    .cm-page {
        background: #f4f6f9;
        min-height: calc(100vh - 57px);
        padding: 25px;
    }

    .cm-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
    }

    .cm-title {
        font-size: 27px;
        font-weight: 700;
        color: #1f2937;
    }

    .cm-subtitle {
        color: #6b7280;
        font-size: 14px;
    }

    .cm-table th {
        background: #212529;
        color: #fff;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .cm-table td,
    .cm-table th {
        padding: 13px 12px;
        vertical-align: middle;
    }

    .cm-image {
        width: 60px;
        height: 60px;
        object-fit: contain;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
    }

    .cm-no-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #9ca3af;
    }

    .type-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .type-certification {
        background: #fee2e2;
        color: #dc2626;
    }

    .type-membership {
        background: #e0e7ff;
        color: #4338ca;
    }

    .code-text {
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .name-text {
        color: #111827;
        font-size: 14px;
        font-weight: 600;
    }

    .label-text {
        color: #6b7280;
        font-size: 12px;
        margin-top: 3px;
    }


    .cm-switch {
        width: 45px;
        height: 24px;
        border: 0;
        border-radius: 20px;
        position: relative;
        cursor: pointer;
        padding: 0;
    }

    .cm-switch.active {
        background: #22c55e;
    }

    .cm-switch.inactive {
        background: #d1d5db;
    }

    .cm-switch span {
        width: 18px;
        height: 18px;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        top: 3px;
        transition: .2s;
        box-shadow: 0 1px 3px rgba(0,0,0,.25);
    }

    .cm-switch.active span {
        left: 24px;
    }

    .cm-switch.inactive span {
        left: 3px;
    }

    .cm-status-text {
        font-size: 11px;
        display: block;
        margin-top: 3px;
        font-weight: 600;
    }

    .cm-status-text.active {
        color: #16a34a;
    }

    .cm-status-text.inactive {
        color: #9ca3af;
    }

    .cm-tab {
        border: 1px solid #dee2e6;
        background: #fff;
        color: #495057;
        padding: 9px 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        margin-right: 5px;
    }

    .cm-tab.active {
        background: #212529;
        color: #fff;
        border-color: #212529;
    }
    .cm-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(0,0,0,.65);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .cm-modal.show {
        display: flex;
    }

    .cm-modal-box {
        background: #fff;
        width: 100%;
        max-width: 950px;
        max-height: 94vh;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,.3);
    }

    .cm-modal-header {
        background: #212529;
        color: #fff;
        padding: 17px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cm-modal-header h5 {
        margin: 0;
        font-size: 18px;
    }

    .cm-modal-header small {
        color: #adb5bd;
    }

    .cm-close {
        border: 0;
        width: 35px;
        height: 35px;
        border-radius: 7px;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: 24px;
        cursor: pointer;
    }

    .cm-modal-body {
        padding: 24px;
        overflow-y: auto;
        max-height: calc(94vh - 130px);
    }

    .cm-section {
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 23px;
        margin-bottom: 23px;
    }

    .cm-section:last-child {
        border-bottom: 0;
        margin-bottom: 0;
    }

    .cm-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 3px;
    }

    .cm-section-desc {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 18px;
    }

    .cm-modal .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .cm-modal .form-control,
    .cm-modal .form-select {
        font-size: 14px;
        border-radius: 7px;
        min-height: 42px;
    }

    .cm-modal .form-control:focus,
    .cm-modal .form-select:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 .2rem rgba(220,38,38,.12);
    }

    .cm-modal textarea {
        min-height: 100px;
    }

    .current-image {
        display: none;
        margin-top: 12px;
    }

    .current-image img {
        width: 100px;
        height: 100px;
        object-fit: contain;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    @media(max-width:767px) {

        .cm-page {
            padding: 15px;
        }

        .cm-title {
            font-size: 23px;
        }

        .cm-modal {
            padding: 8px;
        }

        .cm-modal-body {
            padding: 17px;
        }

    }

</style>


<div class="cm-page">

    <div class="cm-card mb-4">

        <div class="p-4">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <div class="cm-title">
                        Certifications & Memberships
                    </div>

                    <div class="cm-subtitle">
                        Manage certifications, accreditations and memberships.
                    </div>

                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <button
                        type="button"
                        class="btn btn-danger"
                        onclick="openAddModal()">

                        <i class="fas fa-plus mr-1"></i>

                        Add New

                    </button>

                </div>

            </div>

        </div>

    </div>

    <div class="cm-card mb-4">

        <div class="p-4">

            <div class="mb-3">

                <button
                    type="button"
                    id="tabAll"
                    class="cm-tab active"
                    onclick="filterType('all', this)">

                    All

                </button>

                <button
                    type="button"
                    class="cm-tab"
                    onclick="filterType('certification', this)">

                    Certifications & Accreditations

                </button>

                <button
                    type="button"
                    class="cm-tab"
                    onclick="filterType('membership', this)">

                    Memberships

                </button>

            </div>


            <div class="row g-3">

                <div class="col-md-8">

                    <label class="form-label">
                        Search
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>

                        <input
                            type="text"
                            id="searchCM"
                            class="form-control"
                            placeholder="Search code, name or label...">

                    </div>

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        id="filterStatus"
                        class="form-select">

                        <option value="">
                            All Status
                        </option>

                        <option value="1">
                            Active
                        </option>

                        <option value="0">
                            Inactive
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </div>

    <div class="cm-card">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between">

                <div>

                    <h5 class="mb-1 font-weight-bold">
                        All Records
                    </h5>

                    <small class="text-muted">
                        Certifications and memberships displayed on the website.
                    </small>

                </div>

                <span
                    id="totalCount"
                    class="badge badge-secondary align-self-center">

                    {{ $items->count() }} Records

                </span>

            </div>

        </div>


        <div class="table-responsive">

            <table class="table table-hover cm-table mb-0">

                <thead>

                    <tr>

                        <th width="50">
                            #
                        </th>

                        <th width="90">
                            Image
                        </th>

                        <th width="150">
                            Type
                        </th>

                        <th width="170">
                            Code
                        </th>

                        <th>
                            Name
                        </th>

                        <th width="100" class="text-center">
                            Status
                        </th>

                        <th width="160" class="text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody id="cmTableBody">

                @forelse($items as $index => $item)

                    <tr
                        class="cm-row"
                        id="cm-row-{{ $item->id }}"
                        data-type="{{ $item->type }}"
                        data-status="{{ $item->status }}"
                        data-search="{{ strtolower(
                            $item->code . ' ' .
                            $item->name . ' ' .
                            ($item->label ?? '')
                        ) }}">


                        <td>
                            {{ $index + 1 }}
                        </td>


                        <td>

                            @if($item->image)

                                <img
                                    src="{{ rtrim(env('FRONTEND_URL'), '/') }}/certifications-memberships/{{ $item->image }}"
                                    alt="{{ $item->image_alt ?? $item->name }}"
                                    class="cm-image">

                            @else

                                <div class="cm-no-image">
                                    No Image
                                </div>

                            @endif

                        </td>


                        <td>

                            <span
                                class="type-badge
                                {{ $item->type === 'certification'
                                    ? 'type-certification'
                                    : 'type-membership' }}">

                                {{ $item->type === 'certification'
                                    ? 'Certification'
                                    : 'Membership' }}

                            </span>

                        </td>


                        <td>

                            <div class="code-text">
                                {{ $item->code }}
                            </div>

                        </td>


                        <td>

                            <div class="name-text">
                                {{ $item->name }}
                            </div>

                            @if($item->label)

                                <div class="label-text">
                                    {{ $item->label }}
                                </div>

                            @endif

                        </td>


                        <td class="text-center">

                            <button
                                type="button"
                                id="cm-status-btn-{{ $item->id }}"
                                class="cm-switch
                                {{ $item->status == 1
                                    ? 'active'
                                    : 'inactive' }}"
                                onclick="changeStatus(
                                    {{ $item->id }},
                                    {{ $item->status }}
                                )">

                                <span></span>

                            </button>

                            <span
                                id="cm-status-text-{{ $item->id }}"
                                class="cm-status-text
                                {{ $item->status == 1
                                    ? 'active'
                                    : 'inactive' }}">

                                {{ $item->status == 1
                                    ? 'Active'
                                    : 'Inactive' }}

                            </span>

                        </td>


                        <td class="text-center">

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary"
                                onclick="openEditModal({{ $item->id }})">

                                <i class="fas fa-edit"></i>

                                Edit

                            </button>


                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="deleteCM({{ $item->id }})">

                                <i class="fas fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center py-5 text-muted">

                            No records found.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<div
    id="cmModal"
    class="cm-modal">

    <div class="cm-modal-box">

        <div class="cm-modal-header">

            <div>

                <h5 id="cmModalTitle">
                    Add New
                </h5>

                <small id="cmModalSubtitle">
                    Add certification or membership information.
                </small>

            </div>


            <button
                type="button"
                class="cm-close"
                onclick="closeCMModal()">

                &times;

            </button>

        </div>



        <form
            id="cmForm"
            enctype="multipart/form-data">


            <input
                type="hidden"
                name="id"
                id="cmId">


            <div class="cm-modal-body">

                <div class="cm-section">

                    <div class="cm-section-title">
                        Basic Information
                    </div>

                    <div class="cm-section-desc">
                        Enter certification or membership details.
                    </div>


                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Type <span class="text-danger">*</span>
                            </label>

                            <select
                                name="type"
                                id="cmType"
                                class="form-select"
                                required>

                                <option value="certification">
                                    Certification & Accreditation
                                </option>

                                <option value="membership">
                                    Membership
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Code / Standard
                            </label>

                            <input
                                type="text"
                                name="code"
                                id="cmCode"
                                class="form-control"
                                maxlength="100"
                                placeholder="ISO 9001 : 2015"
                                >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="cmName"
                                class="form-control"
                                maxlength="255"
                                placeholder="Quality Management System"
                                required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Label
                            </label>

                            <input
                                type="text"
                                name="label"
                                id="cmLabel"
                                class="form-control"
                                maxlength="255"
                                placeholder="Certified Standard">

                        </div>
                        
                        <div class="col-12">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="cmDescription"
                                class="form-control"
                                rows="4"
                                placeholder="Enter description..."></textarea>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Sort Order
                            </label>

                            <input
                                type="number"
                                name="sort_order"
                                id="cmSortOrder"
                                class="form-control"
                                min="0"
                                value="0">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                id="cmStatus"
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

                </div>


                <div class="cm-section">

                    <div class="cm-section-title">
                        Image
                    </div>

                    <div class="cm-section-desc">
                        Upload certification or membership image.
                    </div>


                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label">
                                Image
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="cmImage"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                JPG, JPEG, PNG or WEBP. Maximum 5MB.
                            </small>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Image Alt
                            </label>

                            <input
                                type="text"
                                name="image_alt"
                                id="cmImageAlt"
                                class="form-control"
                                maxlength="255"
                                placeholder="ISO 9001 2015 Certification">

                        </div>

                    </div>


                    <div
                        id="cmCurrentImage"
                        class="current-image">

                        <div class="small font-weight-bold mb-2">
                            Current Image
                        </div>

                        <img
                            id="cmCurrentImagePreview"
                            src=""
                            alt="">

                    </div>

                </div>

                <div class="cm-section">

                    <div class="cm-section-title">
                        SEO Settings
                    </div>

                    <div class="cm-section-desc">
                        Search engine and social media information.
                    </div>

                    <div class="row g-3">

                        <div class="col-12">

                            <label class="form-label">
                                Meta Title
                            </label>

                            <input
                                type="text"
                                name="meta_title"
                                id="cmMetaTitle"
                                class="form-control"
                                maxlength="255"
                                placeholder="ISO 9001 Certification | Bajaj Holographics">

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Meta Description
                            </label>

                            <textarea
                                name="meta_description"
                                id="cmMetaDescription"
                                class="form-control"
                                rows="3"
                                placeholder="Enter meta description..."></textarea>

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Meta Keywords
                            </label>

                            <textarea
                                name="meta_keywords"
                                id="cmMetaKeywords"
                                class="form-control"
                                rows="2"
                                placeholder="ISO 9001, certification, quality management"></textarea>

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Canonical URL
                            </label>

                            <input
                                type="text"
                                name="canonical_url"
                                id="cmCanonicalUrl"
                                class="form-control"
                                maxlength="500"
                                placeholder="https://example.com/certifications/iso-9001">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                OG Title
                            </label>

                            <input
                                type="text"
                                name="og_title"
                                id="cmOgTitle"
                                class="form-control"
                                maxlength="255"
                                placeholder="Social media title">

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                OG Type
                            </label>

                            <select
                                name="og_type"
                                id="cmOgType"
                                class="form-select">

                                <option value="website">
                                    website
                                </option>

                                <option value="article">
                                    article
                                </option>

                            </select>

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                OG Description
                            </label>

                            <textarea
                                name="og_description"
                                id="cmOgDescription"
                                class="form-control"
                                rows="3"
                                placeholder="Social media description"></textarea>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Robots
                            </label>

                            <select
                                name="robots"
                                id="cmRobots"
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

            <div
                class="border-top bg-light p-3 d-flex justify-content-end gap-2">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeCMModal()">

                    Cancel

                </button>


                <button
                    type="submit"
                    id="cmSubmit"
                    class="btn btn-danger px-4">

                    Save

                </button>

            </div>


        </form>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {


    const modal =
        document.getElementById('cmModal');


    const form =
        document.getElementById('cmForm');


    const csrf =
        document.querySelector(
            'meta[name="csrf-token"]'
        ).getAttribute('content');


    let editMode = false;

    let currentType = 'all';


    window.openAddModal = function () {

        editMode = false;

        form.reset();


        document.getElementById('cmId').value = '';

        document.getElementById('cmType').value =
            'certification';

        document.getElementById('cmStatus').value =
            '1';

        document.getElementById('cmSortOrder').value =
            '0';

        document.getElementById('cmOgType').value =
            'website';

        document.getElementById('cmRobots').value =
            'index, follow';


        document.getElementById('cmModalTitle').innerText =
            'Add New';

        document.getElementById('cmModalSubtitle').innerText =
            'Add certification or membership information.';

        document.getElementById('cmSubmit').innerText =
            'Save';


        document.getElementById('cmCurrentImage').style.display =
            'none';


        modal.classList.add('show');

        document.body.style.overflow =
            'hidden';

    };

    window.closeCMModal = function () {

        modal.classList.remove('show');

        document.body.style.overflow =
            '';

    };


    window.openEditModal = async function (id) {

        try {

            Swal.fire({

                title: 'Loading...',

                allowOutsideClick: false,

                didOpen: function () {

                    Swal.showLoading();

                }

            });


            const response =
                await fetch(
                    "{{ url('/certifications-memberships/edit') }}/" + id,
                    {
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
                    'Unable to load record.'
                );

            }


            editMode = true;


            const data =
                result.data;


            document.getElementById('cmId').value =
                data.id;

            document.getElementById('cmType').value =
                data.type;

            document.getElementById('cmCode').value =
                data.code ?? '';

            document.getElementById('cmName').value =
                data.name ?? '';

            document.getElementById('cmLabel').value =
                data.label ?? '';

            document.getElementById('cmDescription').value =
                data.description ?? '';

            document.getElementById('cmSortOrder').value =
                data.sort_order ?? 0;

            document.getElementById('cmStatus').value =
                data.status;

            document.getElementById('cmImageAlt').value =
                data.image_alt ?? '';

            document.getElementById('cmMetaTitle').value =
                data.meta_title ?? '';

            document.getElementById('cmMetaDescription').value =
                data.meta_description ?? '';

            document.getElementById('cmMetaKeywords').value =
                data.meta_keywords ?? '';

            document.getElementById('cmCanonicalUrl').value =
                data.canonical_url ?? '';

            document.getElementById('cmOgTitle').value =
                data.og_title ?? '';

            document.getElementById('cmOgDescription').value =
                data.og_description ?? '';

            document.getElementById('cmOgType').value =
                data.og_type ?? 'website';

            document.getElementById('cmRobots').value =
                data.robots ?? 'index, follow';

            const currentImage =
                document.getElementById(
                    'cmCurrentImage'
                );

            const preview =
                document.getElementById(
                    'cmCurrentImagePreview'
                );


            if (result.image_url) {

                preview.src =
                    result.image_url;

                preview.alt =
                    data.image_alt ||
                    data.name;

                currentImage.style.display =
                    'block';

            } else {

                preview.src = '';

                currentImage.style.display =
                    'none';

            }


            document.getElementById('cmModalTitle').innerText =
                'Edit Record';


            document.getElementById('cmModalSubtitle').innerText =
                'Update certification or membership information.';


            document.getElementById('cmSubmit').innerText =
                'Update';


            modal.classList.add('show');

            document.body.style.overflow =
                'hidden';


        } catch (error) {

            Swal.close();

            Swal.fire({

                icon: 'error',

                title: 'Error',

                text: error.message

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

                const id =
                    document.getElementById(
                        'cmId'
                    ).value;


                url =
                    "{{ url('/certifications-memberships/update') }}/"
                    + id;

            } else {

                url =
                    "{{ route('certification.membership.store') }}";

            }


            const button =
                document.getElementById(
                    'cmSubmit'
                );


            button.disabled =
                true;


            button.innerText =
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
                                    csrf,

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


                closeCMModal();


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

                button.disabled =
                    false;

                button.innerText =
                    editMode
                        ? 'Update'
                        : 'Save';

            }

        }
    );


    window.changeStatus =
        async function (
            id,
            oldStatus
        ) {


            const newStatus =
                Number(oldStatus) === 1
                    ? 0
                    : 1;


            try {


                const response =
                    await fetch(
                        "{{ url('/certifications-memberships/status') }}/"
                        + id,
                        {

                            method: 'POST',

                            headers: {

                                'X-CSRF-TOKEN':
                                    csrf,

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
                        'cm-status-btn-' + id
                    );


                const text =
                    document.getElementById(
                        'cm-status-text-' + id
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


                const row =
                    document.getElementById(
                        'cm-row-' + id
                    );


                if (row) {

                    row.dataset.status =
                        newStatus;

                }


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

                    text:
                        error.message

                });

            }

        };


    window.deleteCM =
        async function (id) {


            const confirm =
                await Swal.fire({

                    title:
                        'Delete Record?',

                    text:
                        'This record and its image will be permanently deleted.',

                    icon:
                        'warning',

                    showCancelButton:
                        true,

                    confirmButtonColor:
                        '#dc2626',

                    cancelButtonColor:
                        '#6c757d',

                    confirmButtonText:
                        'Yes, Delete',

                    cancelButtonText:
                        'Cancel'

                });


            if (!confirm.isConfirmed) {

                return;

            }


            try {


                Swal.fire({

                    title:
                        'Deleting...',

                    allowOutsideClick:
                        false,

                    didOpen: function () {

                        Swal.showLoading();

                    }

                });


                const response =
                    await fetch(
                        "{{ url('/certifications-memberships/delete') }}/"
                        + id,
                        {

                            method:
                                'DELETE',

                            headers: {

                                'X-CSRF-TOKEN':
                                    csrf,

                                'Accept':
                                    'application/json'

                            }

                        }
                    );


                const result = await response.json();


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Delete failed.'
                    );

                }


                const row =document.getElementById(
                        'cm-row-' + id
                    );


                if (row) {

                    row.remove();

                }


                Swal.fire({

                    icon:
                        'success',

                    title:
                        'Deleted',

                    text:
                        result.message,

                    confirmButtonColor:
                        '#dc2626'

                });


                updateCount();

            } catch (error) {


                Swal.fire({

                    icon:
                        'error',

                    title:
                        'Error',

                    text:
                        error.message

                });

            }

        };


    window.filterType =
        function (type,button) {


            currentType =type;
            document.querySelectorAll('.cm-tab')
                .forEach(function (tab) {

                    tab.classList.remove(
                        'active');

                });


            button.classList.add('active');
            applyFilters();

        };


    document.getElementById('searchCM').addEventListener('input',applyFilters);
    document.getElementById('filterStatus').addEventListener('change',applyFilters);


    function applyFilters()
    {

        const search =document.getElementById(
                'searchCM')
            .value
            .toLowerCase()
            .trim();


        const status =document.getElementById(
                'filterStatus').value;


        const rows =document.querySelectorAll(
                '.cm-row');


        let count = 0;


        rows.forEach(function (row) {

            const rowType =row.dataset.type;
            const rowStatus =row.dataset.status;
            const rowSearch =row.dataset.search;
            const typeMatch =currentType === 'all' ||
                rowType === currentType;


            const statusMatch =status === '' ||
                rowStatus === status;


            const searchMatch =search === '' ||
                rowSearch.includes(search);


            if (typeMatch &&
                statusMatch &&
                searchMatch) {

                row.style.display =
                    '';

                count++;

            } else {

                row.style.display =
                    'none';

            }

        });


        document.getElementById('totalCount').innerText =
            count + ' Records';

    }




    function updateCount()
    {

        const rows =document.querySelectorAll(
                '.cm-row');


        let count = 0;
        rows.forEach(function (row) {

            if (row.style.display !=='none') {

                count++;

            }

        });


        document.getElementById('totalCount').innerText =
            count + ' Records';

    }


    modal.addEventListener('click',function (e) {

            if (e.target === modal) {

                closeCMModal();

            }

        }
    );

    document.addEventListener(
        'keydown',
        function (e) {

            if (e.key === 'Escape' &&
                modal.classList.contains('show')) {

                closeCMModal();

            }

        }
    );

});

</script>

@endsection