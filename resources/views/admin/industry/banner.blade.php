@extends('admin.layouts.app')

@section('content')

<style>
    .status-switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 24px;
        margin: 0;
    }

    .status-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .status-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #dc3545;
        border-radius: 30px;
        transition: 0.3s;
    }

    .status-slider:before {
        content: "";
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background-color: #fff;
        border-radius: 50%;
        transition: 0.3s;
    }

    .status-switch input:checked + .status-slider {
        background-color: #28a745;
    }

    .status-switch input:checked + .status-slider:before {
        transform: translateX(22px);
    }

    .banner-preview {
        width: 120px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }


    .table-banner-image {
        width: 90px;
        height: 55px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }


    .modal-header {
        background: #f8f9fa;
    }

    .seo-heading {
        border-left: 4px solid #dc3545;
        padding-left: 10px;
        margin-top: 10px;
    }

</style>


<div class="container-fluid">

    <div class="row mb-3">

        <div class="col-md-6">

            <h1 class="h3 mb-0">
                Industry Banners
            </h1>

        </div>


        <div class="col-md-6 text-right">

            <button
                type="button"
                class="btn btn-danger"
                data-toggle="modal"
                data-target="#addIndustryBannerModal">

                <i class="fas fa-plus"></i>
                Add Banner

            </button>

        </div>

    </div>

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                All Industry Banners
            </h3>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-dark">

                        <tr>

                            <th width="60">
                                #
                            </th>

                            <th>
                                Industry
                            </th>

                            <th width="110">
                                Image
                            </th>

                            <th>
                                Heading
                            </th>

                            <th>
                                Small Heading
                            </th>

                            <th>
                                Description
                            </th>

                            <th width="80">
                                Status
                            </th>

                            <th width="130">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($banners as $key => $banner)

                        <tr id="bannerRow{{ $banner->id }}">

                            
                            <td>
                                {{ $key + 1 }}
                            </td>


                           

                            <td>

                                <strong>
                                    {{ $banner->industry_name ?? '-' }}
                                </strong>

                                <br>

                            </td>


                        

                            <td>

                                @if(!empty($banner->image))

                                    <img
                                        src="{{ rtrim(env('FRONTEND_URL'), '/') }}/industry/banner/{{ $banner->image }}"
                                        alt="{{ $banner->image_alt ?? $banner->heading }}"
                                        class="table-banner-image"
                                    >

                                @else

                                    <span class="text-muted">
                                        No Image
                                    </span>

                                @endif

                            </td>


                            

                            <td>

                                <strong>
                                    {{ $banner->heading ?? '-' }}
                                </strong>

                            </td>


                         
                            <td>
                                {{ $banner->small_heading ?? '-' }}
                            </td>


                        

                            <td>

                                @if(!empty($banner->description))

                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags($banner->description),
                                        80
                                    ) }}

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>


                          

                            <td class="text-center">

                                <label class="status-switch">

                                    <input
                                        type="checkbox"
                                        class="statusBanner"
                                        data-id="{{ $banner->id }}"
                                        {{ $banner->status == 1 ? 'checked' : '' }}
                                    >

                                    <span class="status-slider"></span>

                                </label>

                            </td>


                           

                            <td>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary editBanner"
                                    data-id="{{ $banner->id }}"
                                    title="Edit">

                                    <i class="fas fa-edit"></i>

                                </button>


                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger deleteBanner"
                                    data-id="{{ $banner->id }}"
                                    title="Delete">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center py-5">

                                <i
                                    class="fas fa-image fa-2x text-muted mb-2">
                                </i>

                                <br>

                                <span class="text-muted">
                                    No industry banners found.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<div
    class="modal fade"
    id="addIndustryBannerModal"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div
        class="modal-dialog modal-lg"
        role="document">

        <div class="modal-content">


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fas fa-image text-danger"></i>

                    Add Industry Banner

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form
                id="addBannerForm"
                enctype="multipart/form-data">

                @csrf


                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-12 mb-3">

                            <label>
                                Industry
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="industry_id"
                                class="form-control"
                                required>

                                <option value="">
                                    Select Industry
                                </option>

                                @foreach($industries as $industry)

                                    <option value="{{ $industry->id }}">

                                        {{ $industry->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Heading
                            </label>

                            <input
                                type="text"
                                name="heading"
                                class="form-control"
                                placeholder="Enter heading">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Small Heading
                            </label>

                            <input
                                type="text"
                                name="small_heading"
                                class="form-control"
                                placeholder="Enter small heading">

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="4"
                                placeholder="Enter description"></textarea>

                        </div>



                        <div class="col-md-6 mb-3">

                            <label>
                                Banner Image
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="addBannerImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                                required>


                            <div class="mt-2">

                                <img
                                    id="addBannerImagePreview"
                                    class="banner-preview"
                                    src=""
                                    style="display:none;">

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-control">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>


                        <div class="col-md-12">

                            <hr>

                            <h5 class="seo-heading">

                                <i class="fas fa-search text-danger"></i>

                                SEO / Meta Information

                            </h5>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Image Alt
                            </label>

                            <input
                                type="text"
                                name="image_alt"
                                class="form-control"
                                placeholder="Banner image alt text">

                        </div>

         
                        <div class="col-md-6 mb-3">

                            <label>
                                Meta Title
                            </label>

                            <input
                                type="text"
                                name="meta_title"
                                class="form-control"
                                placeholder="Meta title">

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                Meta Description
                            </label>

                            <textarea
                                name="meta_description"
                                class="form-control"
                                rows="3"
                                placeholder="Meta description"></textarea>

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                Meta Keywords
                            </label>

                            <textarea
                                name="meta_keywords"
                                class="form-control"
                                rows="2"
                                placeholder="keyword1, keyword2, keyword3"></textarea>

                        </div>



                        <div class="col-md-12 mb-3">

                            <label>
                                Canonical URL
                            </label>

                            <input
                                type="text"
                                name="canonical_url"
                                class="form-control"
                                placeholder="https://example.com/...">

                        </div>



                        <div class="col-md-6 mb-3">

                            <label>
                                OG Title
                            </label>

                            <input
                                type="text"
                                name="og_title"
                                class="form-control"
                                placeholder="OG title">

                        </div>



                        <div class="col-md-6 mb-3">

                            <label>
                                OG Type
                            </label>

                            <select
                                name="og_type"
                                class="form-control">

                                <option value="website">
                                    website
                                </option>

                                <option value="article">
                                    article
                                </option>

                            </select>

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                OG Description
                            </label>

                            <textarea
                                name="og_description"
                                class="form-control"
                                rows="3"
                                placeholder="OG description"></textarea>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                OG Image
                            </label>

                            <input
                                type="file"
                                name="og_image"
                                id="addOgImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">


                            <div class="mt-2">

                                <img
                                    id="addOgImagePreview"
                                    class="banner-preview"
                                    src=""
                                    style="display:none;">

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Robots
                            </label>

                            <select
                                name="robots"
                                class="form-control">

                                <option value="index, follow">
                                    index, follow
                                </option>

                                <option value="noindex, nofollow">
                                    noindex, nofollow
                                </option>

                                <option value="index, nofollow">
                                    index, nofollow
                                </option>

                                <option value="noindex, follow">
                                    noindex, follow
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Close

                    </button>


                    <button
                        type="submit"
                        class="btn btn-danger"
                        id="saveBannerBtn">

                        <i class="fas fa-save"></i>

                        Save Banner

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<div
    class="modal fade"
    id="editIndustryBannerModal"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div
        class="modal-dialog modal-lg"
        role="document">

        <div class="modal-content">


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fas fa-edit text-primary"></i>

                    Edit Industry Banner

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form
                id="editBannerForm"
                enctype="multipart/form-data">

                @csrf


                <input
                    type="hidden"
                    name="id"
                    id="edit_banner_id">


                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-12 mb-3">

                            <label>
                                Industry
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="industry_id"
                                id="edit_industry_id"
                                class="form-control"
                                required>

                                <option value="">
                                    Select Industry
                                </option>

                                @foreach($industries as $industry)

                                    <option value="{{ $industry->id }}">

                                        {{ $industry->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Heading
                            </label>

                            <input
                                type="text"
                                name="heading"
                                id="edit_heading"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Small Heading
                            </label>

                            <input
                                type="text"
                                name="small_heading"
                                id="edit_small_heading"
                                class="form-control">

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="edit_description"
                                class="form-control"
                                rows="4"></textarea>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Current Banner Image
                            </label>

                            <div class="mb-2">

                                <img
                                    id="editBannerImagePreview"
                                    class="banner-preview"
                                    src=""
                                    style="display:none;">

                            </div>


                            <label>
                                Change Banner Image
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="editBannerImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Status
                            </label>

                            <select
                                name="status"
                                id="edit_status"
                                class="form-control">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>



                        <div class="col-md-12">

                            <hr>

                            <h5 class="seo-heading">

                                <i class="fas fa-search text-danger"></i>

                                SEO / Meta Information

                            </h5>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Image Alt
                            </label>

                            <input
                                type="text"
                                name="image_alt"
                                id="edit_image_alt"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Meta Title
                            </label>

                            <input
                                type="text"
                                name="meta_title"
                                id="edit_meta_title"
                                class="form-control">

                        </div>

                        <div class="col-md-12 mb-3">

                            <label>
                                Meta Description
                            </label>

                            <textarea
                                name="meta_description"
                                id="edit_meta_description"
                                class="form-control"
                                rows="3"></textarea>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label>
                                Meta Keywords
                            </label>

                            <textarea
                                name="meta_keywords"
                                id="edit_meta_keywords"
                                class="form-control"
                                rows="2"></textarea>

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                Canonical URL
                            </label>

                            <input
                                type="text"
                                name="canonical_url"
                                id="edit_canonical_url"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                OG Title
                            </label>

                            <input
                                type="text"
                                name="og_title"
                                id="edit_og_title"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                OG Type
                            </label>

                            <select
                                name="og_type"
                                id="edit_og_type"
                                class="form-control">

                                <option value="website">
                                    website
                                </option>

                                <option value="article">
                                    article
                                </option>

                            </select>

                        </div>


                        <div class="col-md-12 mb-3">

                            <label>
                                OG Description
                            </label>

                            <textarea
                                name="og_description"
                                id="edit_og_description"
                                class="form-control"
                                rows="3"></textarea>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Current OG Image
                            </label>

                            <div class="mb-2">

                                <img
                                    id="editOgImagePreview"
                                    class="banner-preview"
                                    src=""
                                    style="display:none;">

                            </div>


                            <label>
                                Change OG Image
                            </label>

                            <input
                                type="file"
                                name="og_image"
                                id="editOgImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Robots
                            </label>

                            <select
                                name="robots"
                                id="edit_robots"
                                class="form-control">

                                <option value="index, follow">
                                    index, follow
                                </option>

                                <option value="noindex, nofollow">
                                    noindex, nofollow
                                </option>

                                <option value="index, nofollow">
                                    index, nofollow
                                </option>

                                <option value="noindex, follow">
                                    noindex, follow
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Close

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="updateBannerBtn">

                        <i class="fas fa-save"></i>

                        Update Banner

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    function previewImage(input, preview) {

        if (
            input &&
            input.files &&
            input.files[0]
        ) {

            preview.src =
                URL.createObjectURL(input.files[0]);

            preview.style.display = 'block';

        }

    }

    const addImage =
        document.getElementById('addBannerImage');

    const addImagePreview =
        document.getElementById('addBannerImagePreview');


    if (addImage) {

        addImage.addEventListener('change', function () {

            previewImage(
                addImage,
                addImagePreview
            );

        });

    }

    const addOgImage =
        document.getElementById('addOgImage');

    const addOgImagePreview =
        document.getElementById('addOgImagePreview');


    if (addOgImage) {

        addOgImage.addEventListener('change', function () {

            previewImage(
                addOgImage,
                addOgImagePreview
            );

        });

    }
    const editImage =
        document.getElementById('editBannerImage');

    const editImagePreview =
        document.getElementById('editBannerImagePreview');


    if (editImage) {

        editImage.addEventListener('change', function () {

            previewImage(
                editImage,
                editImagePreview
            );

        });

    }


    const editOgImage =
        document.getElementById('editOgImage');

    const editOgImagePreview =
        document.getElementById('editOgImagePreview');


    if (editOgImage) {

        editOgImage.addEventListener('change', function () {

            previewImage(
                editOgImage,
                editOgImagePreview
            );

        });

    }


    const addForm =
        document.getElementById('addBannerForm');


    if (addForm) {

        addForm.addEventListener('submit', function (e) {

            e.preventDefault();


            const button =
                document.getElementById('saveBannerBtn');


            const formData =
                new FormData(this);


            button.disabled = true;

            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Saving...';


            fetch(
                "{{ route('industry.banner.store') }}",
                {
                    method: 'POST',

                    headers: {

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).getAttribute('content'),

                        'Accept':
                            'application/json'

                    },

                    body: formData

                }
            )

            .then(async response => {

                const data =
                    await response.json();

                if (!response.ok) {

                    throw {
                        status: response.status,
                        data: data
                    };

                }

                return data;

            })

            .then(data => {

                $('#addIndustryBannerModal').modal('hide');

                Swal.fire({

                    icon: 'success',

                    title: 'Success',

                    text:
                        data.message ||
                        'Banner added successfully.',

                    confirmButtonColor: '#dc3545'

                }).then(() => {

                    location.reload();

                });

            })

            .catch(error => {

                console.error(error);


                if (error.status === 409) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Already Exists',

                        text:
                            error.data.message,

                        confirmButtonColor: '#dc3545'

                    });

                }
                else if (error.status === 422) {

                    let message = '';


                    if (error.data.errors) {

                        Object.values(
                            error.data.errors
                        ).forEach(errors => {

                            errors.forEach(msg => {

                                message +=
                                    msg + '<br>';

                            });

                        });

                    }
                    else {

                        message =
                            error.data.message ||
                            'Validation failed.';

                    }


                    Swal.fire({

                        icon: 'warning',

                        title: 'Validation Error',

                        html: message,

                        confirmButtonColor: '#dc3545'

                    });

                }
                else {

                    Swal.fire({

                        icon: 'error',

                        title: 'Error',

                        text:
                            error.data?.message ||
                            'Something went wrong.',

                        confirmButtonColor: '#dc3545'

                    });

                }

            })

            .finally(() => {

                button.disabled = false;

                button.innerHTML =
                    '<i class="fas fa-save"></i> Save Banner';

            });

        });

    }


    document
        .querySelectorAll('.editBanner')
        .forEach(button => {


            button.addEventListener('click', function () {


                const id =
                    this.dataset.id;


                fetch(
                    "{{ url('/industry/banner/edit') }}/" + id,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json'
                        }

                    }
                )

                .then(async response => {

                    const data =
                        await response.json();


                    if (!response.ok) {

                        throw data;

                    }


                    return data;

                })

                .then(data => {


                    console.log(
                        'EDIT BANNER DATA:',
                        data
                    );


                    document.getElementById(
                        'edit_banner_id'
                    ).value =
                        data.id ?? '';


                    document.getElementById(
                        'edit_industry_id'
                    ).value =
                        data.industry_id ?? '';


                    document.getElementById(
                        'edit_heading'
                    ).value =
                        data.heading ?? '';


                    document.getElementById(
                        'edit_small_heading'
                    ).value =
                        data.small_heading ?? '';


                    document.getElementById(
                        'edit_description'
                    ).value =
                        data.description ?? '';


                    document.getElementById(
                        'edit_status'
                    ).value =
                        data.status ?? 1;


                    document.getElementById(
                        'edit_image_alt'
                    ).value =
                        data.image_alt ?? '';


                    document.getElementById(
                        'edit_meta_title'
                    ).value =
                        data.meta_title ?? '';


                    document.getElementById(
                        'edit_meta_description'
                    ).value =
                        data.meta_description ?? '';


                    document.getElementById(
                        'edit_meta_keywords'
                    ).value =
                        data.meta_keywords ?? '';


                    document.getElementById(
                        'edit_canonical_url'
                    ).value =
                        data.canonical_url ?? '';


                    document.getElementById(
                        'edit_og_title'
                    ).value =
                        data.og_title ?? '';


                    document.getElementById(
                        'edit_og_description'
                    ).value =
                        data.og_description ?? '';


                    document.getElementById(
                        'edit_og_type'
                    ).value =
                        data.og_type ||
                        'website';


                    document.getElementById(
                        'edit_robots'
                    ).value =
                        data.robots ||
                        'index, follow';

                    const imagePreview =
                        document.getElementById(
                            'editBannerImagePreview'
                        );


                    if (data.image_url) {

                        imagePreview.src =
                            data.image_url;

                        imagePreview.style.display =
                            'block';

                    }
                    else {

                        imagePreview.src = '';

                        imagePreview.style.display =
                            'none';

                    }


                    const ogImagePreview =
                        document.getElementById(
                            'editOgImagePreview'
                        );


                    if (data.og_image_url) {

                        ogImagePreview.src =
                            data.og_image_url;

                        ogImagePreview.style.display =
                            'block';

                    }
                    else {

                        ogImagePreview.src = '';

                        ogImagePreview.style.display =
                            'none';

                    }



                    $('#editIndustryBannerModal')
                        .modal('show');

                })

                .catch(error => {

                    console.error(
                        'EDIT ERROR:',
                        error
                    );


                    Swal.fire({

                        icon: 'error',

                        title: 'Error',

                        text:
                            error.message ||
                            'Unable to load banner.',

                        confirmButtonColor:
                            '#dc3545'

                    });

                });

            });

        });


    const editForm =
        document.getElementById('editBannerForm');


    if (editForm) {

        editForm.addEventListener('submit', function (e) {

            e.preventDefault();


            const id =
                document.getElementById(
                    'edit_banner_id'
                ).value;


            const button =
                document.getElementById(
                    'updateBannerBtn'
                );


            const formData =
                new FormData(this);


            button.disabled = true;


            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Updating...';


            fetch(
                "{{ url('/industry/banner/update') }}/" + id,
                {
                    method: 'POST',

                    headers: {

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).getAttribute('content'),

                        'Accept':
                            'application/json'

                    },

                    body: formData

                }
            )

            .then(async response => {

                const data =
                    await response.json();


                if (!response.ok) {

                    throw {
                        status: response.status,
                        data: data
                    };

                }


                return data;

            })

            .then(data => {

                $('#editIndustryBannerModal')
                    .modal('hide');


                Swal.fire({

                    icon: 'success',

                    title: 'Updated',

                    text:
                        data.message ||
                        'Banner updated successfully.',

                    confirmButtonColor:
                        '#dc3545'

                }).then(() => {

                    location.reload();

                });

            })

            .catch(error => {

                console.error(error);


                if (error.status === 409) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Already Exists',

                        text:
                            error.data.message,

                        confirmButtonColor:
                            '#dc3545'

                    });

                }
                else if (error.status === 422) {

                    let message = '';


                    if (error.data.errors) {

                        Object.values(
                            error.data.errors
                        ).forEach(errors => {

                            errors.forEach(msg => {

                                message +=
                                    msg + '<br>';

                            });

                        });

                    }
                    else {

                        message =
                            error.data.message ||
                            'Validation failed.';

                    }


                    Swal.fire({

                        icon: 'warning',

                        title: 'Validation Error',

                        html: message,

                        confirmButtonColor:
                            '#dc3545'

                    });

                }
                else {

                    Swal.fire({

                        icon: 'error',

                        title: 'Error',

                        text:
                            error.data?.message ||
                            'Something went wrong.',

                        confirmButtonColor:
                            '#dc3545'

                    });

                }

            })

            .finally(() => {

                button.disabled = false;

                button.innerHTML =
                    '<i class="fas fa-save"></i> Update Banner';

            });

        });

    }

    document
        .querySelectorAll('.statusBanner')
        .forEach(toggle => {


            toggle.addEventListener('change', function () {


                const checkbox =
                    this;


                const id =
                    checkbox.dataset.id;


                const newStatus =
                    checkbox.checked
                        ? 1
                        : 0;


                Swal.fire({

                    title:
                        'Change Status?',

                    text:
                        newStatus === 1
                            ? 'Do you want to activate this banner?'
                            : 'Do you want to deactivate this banner?',

                    icon:
                        'question',

                    showCancelButton:
                        true,

                    confirmButtonColor:
                        '#dc3545',

                    cancelButtonColor:
                        '#6c757d',

                    confirmButtonText:
                        'Yes, change it!',

                    cancelButtonText:
                        'Cancel'

                })

                .then(result => {


                    if (!result.isConfirmed) {

                        checkbox.checked =
                            !checkbox.checked;

                        return;

                    }


                    fetch(
                        "{{ url('/industry/banner/status') }}/" + id,
                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).getAttribute('content'),

                                'Accept':
                                    'application/json'

                            },

                            body: JSON.stringify({

                                status:
                                    newStatus

                            })

                        }

                    )

                    .then(async response => {

                        const data =
                            await response.json();


                        if (!response.ok) {

                            throw data;

                        }


                        return data;

                    })

                    .then(data => {

                        Swal.fire({

                            icon:
                                'success',

                            title:
                                'Updated',

                            text:
                                data.message ||
                                'Status updated successfully.',

                            timer:
                                1200,

                            showConfirmButton:
                                false

                        });

                    })

                    .catch(error => {

                        console.error(error);

                        checkbox.checked =
                            !checkbox.checked;


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Error',

                            text:
                                error.message ||
                                'Unable to update status.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    });

                });

            });

        });


    document .querySelectorAll('.deleteBanner') .forEach(button => {

            button.addEventListener('click', function () {
                const id =this.dataset.id;


                Swal.fire({

                    title:
                        'Delete Banner?',

                    text:
                        'This action cannot be undone.',

                    icon:
                        'warning',

                    showCancelButton:
                        true,

                    confirmButtonColor:
                        '#dc3545',

                    cancelButtonColor:
                        '#6c757d',

                    confirmButtonText:
                        'Yes, delete it!',

                    cancelButtonText:
                        'Cancel'

                })

                .then(result => {


                    if (!result.isConfirmed) {
                        return;
                    }


                    fetch(
                        "{{ url('/industry/banner/delete') }}/" + id,
                        {

                            method:
                                'DELETE',

                            headers: {

                                'X-CSRF-TOKEN':
                                    document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).getAttribute('content'),

                                'Accept':
                                    'application/json'

                            }

                        }
                    )

                    .then(async response => {

                        const data =
                            await response.json();


                        if (!response.ok) {

                            throw data;

                        }


                        return data;

                    })

                    .then(data => {


                        Swal.fire({

                            icon:
                                'success',

                            title:
                                'Deleted',

                            text:
                                data.message ||
                                'Banner deleted successfully.',

                            timer:
                                1200,

                            showConfirmButton:
                                false

                        });

                        const row =
                            document.getElementById(
                                'bannerRow' + id
                            );


                        if (row) {

                            row.remove();

                        }

                    })

                    .catch(error => {

                        console.error(error);


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Error',

                            text:
                                error.message ||
                                'Unable to delete banner.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    });

                });

            });

        });

    $('#addIndustryBannerModal') .on('hidden.bs.modal', function () {

    const form =document.getElementById('addBannerForm');


            if (form) {
                form.reset();
            }


            if (addImagePreview) {

                addImagePreview.src = '';

                addImagePreview.style.display =
                    'none';

            }


            if (addOgImagePreview) {

                addOgImagePreview.src = '';

                addOgImagePreview.style.display =
                    'none';

            }

        });


});

</script>

@endsection