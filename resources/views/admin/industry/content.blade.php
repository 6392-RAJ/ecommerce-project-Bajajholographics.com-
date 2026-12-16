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


    .content-preview {
        width: 120px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .table-content-image {
        width: 90px;
        height: 55px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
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
                Industry Contents
            </h1>

        </div>


        <div class="col-md-6 text-right">

            <button
                type="button"
                class="btn btn-danger"
                data-toggle="modal"
                data-target="#addIndustryContentModal">

                <i class="fas fa-plus"></i>

                Add Content

            </button>

        </div>

    </div>

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                All Industry Contents
            </h3>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-dark">

                        <tr>

                            <th width="60">
                                ID
                            </th>

                            <th>
                                Industry
                            </th>

                            <th width="110">
                                Image
                            </th>

                            <th>
                                Name
                            </th>

                            <th>
                                Heading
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

                        @forelse($contents as $key => $content)

                            <tr id="contentRow{{ $content->id }}">


                              

                                <td>
                                    {{ $content->id }}
                                </td>


                             
                                <td>

                                    <strong>
                                        {{ $content->industry_name ?? '-' }}
                                    </strong>

                                    <br>
                                </td>


                          
                                <td>

                                    @if(!empty($content->image))

                                        <img
                                            src="{{ rtrim(env('FRONTEND_URL'), '/') }}/industry/content/{{ $content->image }}"
                                            alt="{{ $content->image_alt ?? $content->name }}"
                                            class="table-content-image"
                                        >

                                    @else

                                        <span class="text-muted">
                                            No Image
                                        </span>

                                    @endif

                                </td>


                              

                                <td>

                                    <strong>
                                        {{ $content->name ?? '-' }}
                                    </strong>

                                </td>


                               

                                <td>

                                    {{ $content->heading ?? '-' }}

                                </td>


                               

                                <td>

                                    @if(!empty($content->description))

                                        {{ \Illuminate\Support\Str::limit(
                                            strip_tags($content->description),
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
                                            class="statusContent"
                                            data-id="{{ $content->id }}"
                                            {{ $content->status == 1 ? 'checked' : '' }}
                                        >

                                        <span class="status-slider"></span>

                                    </label>

                                </td>


                                {{-- ACTION --}}

                                <td>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary editContent"
                                        data-id="{{ $content->id }}"
                                        title="Edit">

                                        <i class="fas fa-edit"></i>

                                    </button>


                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger deleteContent"
                                        data-id="{{ $content->id }}"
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
                                        class="fas fa-file-alt fa-2x text-muted mb-2">
                                    </i>

                                    <br>

                                    <span class="text-muted">

                                        No industry contents found.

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
    id="addIndustryContentModal"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div
        class="modal-dialog modal-lg"
        role="document">

        <div class="modal-content">


            {{-- HEADER --}}

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fas fa-file-alt text-danger"></i>

                    Add Industry Content

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form
                id="addContentForm"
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

                                    <option
                                        value="{{ $industry->id }}">

                                        {{ $industry->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>
                       
                        <div class="col-md-6 mb-3">

                            <label>
                                Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter content name"
                                required>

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



                    
                        <div class="col-md-12 mb-3">

                            <label>
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                                placeholder="Enter description"></textarea>

                        </div>



                       

                        <div class="col-md-6 mb-3">

                            <label>
                                Content Image
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="addContentImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                                required>


                            <div class="mt-2">

                                <img
                                    id="addContentImagePreview"
                                    class="content-preview"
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
                                placeholder="Content image alt text">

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
                                id="addContentOgImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">


                            <div class="mt-2">

                                <img
                                    id="addContentOgImagePreview"
                                    class="content-preview"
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
                        id="saveContentBtn">

                        <i class="fas fa-save"></i>

                        Save Content

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="editIndustryContentModal"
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

                    Edit Industry Content

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form
                id="editContentForm"
                enctype="multipart/form-data">

                @csrf


                <input
                    type="hidden"
                    name="id"
                    id="edit_content_id">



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

                                    <option
                                        value="{{ $industry->id }}">

                                        {{ $industry->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="edit_name"
                                class="form-control"
                                required>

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


                        <div class="col-md-12 mb-3">

                            <label>
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="edit_description"
                                class="form-control"
                                rows="5"></textarea>

                        </div>



                        <div class="col-md-6 mb-3">

                            <label>
                                Current Content Image
                            </label>

                            <div class="mb-2">

                                <img
                                    id="editContentImagePreview"
                                    class="content-preview"
                                    src=""
                                    style="display:none;">

                            </div>


                            <label>
                                Change Content Image
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="editContentImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Status
                            </label>

                            <select
                                name="status"
                                id="edit_content_status"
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
                                    id="editContentOgImagePreview"
                                    class="content-preview"
                                    src=""
                                    style="display:none;">

                            </div>


                            <label>
                                Change OG Image
                            </label>

                            <input
                                type="file"
                                name="og_image"
                                id="editContentOgImage"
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
                        id="updateContentBtn">

                        <i class="fas fa-save"></i>

                        Update Content

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



{{-- =====================================================
     JAVASCRIPT
====================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    function previewImage(input, preview)
    {

        if (
            input &&
            input.files &&
            input.files[0]
        ) {

            preview.src =
                URL.createObjectURL(
                    input.files[0]
                );

            preview.style.display =
                'block';

        }

    }


    const addImage =
        document.getElementById(
            'addContentImage'
        );

    const addImagePreview =
        document.getElementById(
            'addContentImagePreview'
        );


    if (addImage) {

        addImage.addEventListener(
            'change',
            function () {

                previewImage(
                    addImage,
                    addImagePreview
                );

            }
        );

    }

    const addOgImage =
        document.getElementById(
            'addContentOgImage'
        );

    const addOgImagePreview =
        document.getElementById(
            'addContentOgImagePreview'
        );


    if (addOgImage) {

        addOgImage.addEventListener(
            'change',
            function () {

                previewImage(
                    addOgImage,
                    addOgImagePreview
                );

            }
        );

    }


    const editImage =
        document.getElementById(
            'editContentImage'
        );

    const editImagePreview =
        document.getElementById(
            'editContentImagePreview'
        );


    if (editImage) {

        editImage.addEventListener(
            'change',
            function () {

                previewImage(
                    editImage,
                    editImagePreview
                );

            }
        );

    }


    const editOgImage =
        document.getElementById(
            'editContentOgImage'
        );

    const editOgImagePreview =
        document.getElementById(
            'editContentOgImagePreview'
        );


    if (editOgImage) {

        editOgImage.addEventListener(
            'change',
            function () {

                previewImage(
                    editOgImage,
                    editOgImagePreview
                );

            }
        );

    }

    const addForm =
        document.getElementById(
            'addContentForm'
        );


    if (addForm) {

        addForm.addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const button =
                    document.getElementById(
                        'saveContentBtn'
                    );


                const formData =
                    new FormData(this);


                button.disabled =
                    true;


                button.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> Saving...';


                fetch(
                    "{{ route('industry.content.store') }}",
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

                            status:
                                response.status,

                            data:
                                data

                        };

                    }


                    return data;

                })

                .then(data => {


                    $('#addIndustryContentModal')
                        .modal('hide');


                    Swal.fire({

                        icon: 'success',

                        title: 'Success',

                        text:
                            data.message ||
                            'Industry content added successfully.',

                        confirmButtonColor:
                            '#dc3545'

                    }).then(() => {

                        location.reload();

                    });

                })

                .catch(error => {

                    console.error(
                        'ADD CONTENT ERROR:',
                        error
                    );


                    if (
                        error.status ===
                        409
                    ) {

                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'Already Exists',

                            text:
                                error.data?.message ||
                                'This content already exists.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    }

                    else if (
                        error.status ===
                        422
                    ) {

                        let message =
                            '';


                        if (
                            error.data &&
                            error.data.errors
                        ) {

                            Object.values(
                                error.data.errors
                            ).forEach(
                                errors => {

                                    errors.forEach(
                                        msg => {

                                            message +=
                                                msg +
                                                '<br>';

                                        }
                                    );

                                }
                            );

                        }

                        else {

                            message =
                                error.data?.message ||
                                'Validation failed.';

                        }


                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'Validation Error',

                            html:
                                message,

                            confirmButtonColor:
                                '#dc3545'

                        });

                    }

                    else {

                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Error',

                            text:
                                error.data?.message ||
                                'Something went wrong.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    }

                })

                .finally(() => {

                    button.disabled =
                        false;

                    button.innerHTML =
                        '<i class="fas fa-save"></i> Save Content';

                });

            }
        );

    }


    document
        .querySelectorAll('.editContent')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    fetch(
                        "{{ url('/industry/content/edit') }}/" +
                        id,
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
                            'EDIT CONTENT DATA:',
                            data
                        );

                        document.getElementById(
                            'edit_content_id'
                        ).value =
                            data.id ?? '';


                        document.getElementById(
                            'edit_industry_id'
                        ).value =
                            data.industry_id ?? '';


                        document.getElementById(
                            'edit_name'
                        ).value =
                            data.name ?? '';


                        document.getElementById(
                            'edit_heading'
                        ).value =
                            data.heading ?? '';


                        document.getElementById(
                            'edit_description'
                        ).value =
                            data.description ?? '';


                        document.getElementById(
                            'edit_content_status'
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
                                'editContentImagePreview'
                            );


                        if (
                            data.image_url
                        ) {

                            imagePreview.src =
                                data.image_url;

                            imagePreview.style.display =
                                'block';

                        }

                        else {

                            imagePreview.src =
                                '';

                            imagePreview.style.display =
                                'none';

                        }


                        const ogImagePreview =
                            document.getElementById(
                                'editContentOgImagePreview'
                            );


                        if (
                            data.og_image_url
                        ) {

                            ogImagePreview.src =
                                data.og_image_url;

                            ogImagePreview.style.display =
                                'block';

                        }

                        else {

                            ogImagePreview.src =
                                '';

                            ogImagePreview.style.display =
                                'none';

                        }



                        $('#editIndustryContentModal')
                            .modal('show');

                    })

                    .catch(error => {

                        console.error(
                            'EDIT CONTENT ERROR:',
                            error
                        );


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Error',

                            text:
                                error.message ||
                                'Unable to load content.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    });

                }
            );

        });


    const editForm =
        document.getElementById(
            'editContentForm'
        );


    if (editForm) {

        editForm.addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const id =
                    document.getElementById(
                        'edit_content_id'
                    ).value;


                const button =
                    document.getElementById(
                        'updateContentBtn'
                    );


                const formData =
                    new FormData(this);


                button.disabled =
                    true;


                button.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> Updating...';


                fetch(
                    "{{ url('/industry/content/update') }}/" +
                    id,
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

                            status:
                                response.status,

                            data:
                                data

                        };

                    }


                    return data;

                })

                .then(data => {


                    $('#editIndustryContentModal')
                        .modal('hide');


                    Swal.fire({

                        icon:
                            'success',

                        title:
                            'Updated',

                        text:
                            data.message ||
                            'Industry content updated successfully.',

                        confirmButtonColor:
                            '#dc3545'

                    }).then(() => {

                        location.reload();

                    });

                })

                .catch(error => {

                    console.error(
                        'UPDATE CONTENT ERROR:',
                        error
                    );


                    if (
                        error.status ===
                        409
                    ) {

                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'Already Exists',

                            text:
                                error.data?.message ||
                                'This content already exists.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    }

                    else if (
                        error.status ===
                        422
                    ) {

                        let message =
                            '';


                        if (
                            error.data &&
                            error.data.errors
                        ) {

                            Object.values(
                                error.data.errors
                            ).forEach(
                                errors => {

                                    errors.forEach(
                                        msg => {

                                            message +=
                                                msg +
                                                '<br>';

                                        }
                                    );

                                }
                            );

                        }

                        else {

                            message =
                                error.data?.message ||
                                'Validation failed.';

                        }


                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'Validation Error',

                            html:
                                message,

                            confirmButtonColor:
                                '#dc3545'

                        });

                    }

                    else {

                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Error',

                            text:
                                error.data?.message ||
                                'Something went wrong.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    }

                })

                .finally(() => {

                    button.disabled =
                        false;

                    button.innerHTML =
                        '<i class="fas fa-save"></i> Update Content';

                });

            }
        );

    }


    document
        .querySelectorAll('.statusContent')
        .forEach(toggle => {

            toggle.addEventListener(
                'change',
                function () {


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
                                ? 'Do you want to activate this content?'
                                : 'Do you want to deactivate this content?',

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


                        if (
                            !result.isConfirmed
                        ) {

                            checkbox.checked =
                                !checkbox.checked;

                            return;

                        }


                        fetch(
                            "{{ url('/industry/content/status') }}/" +
                            id,
                            {

                                method:
                                    'POST',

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

                                body:
                                    JSON.stringify({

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

                            console.error(
                                'STATUS ERROR:',
                                error
                            );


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

                }
            );

        });


    document
        .querySelectorAll('.deleteContent')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    Swal.fire({

                        title:
                            'Delete Content?',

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


                        if (
                            !result.isConfirmed
                        ) {

                            return;

                        }


                        fetch(
                            "{{ url('/industry/content/delete') }}/" +
                            id,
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


                            const row =
                                document.getElementById(
                                    'contentRow' +
                                    id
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
                                    data.message ||
                                    'Industry content deleted successfully.',

                                timer:
                                    1200,

                                showConfirmButton:
                                    false

                            });

                        })

                        .catch(error => {

                            console.error(
                                'DELETE ERROR:',
                                error
                            );


                            Swal.fire({

                                icon:
                                    'error',

                                title:
                                    'Error',

                                text:
                                    error.message ||
                                    'Unable to delete content.',

                                confirmButtonColor:
                                    '#dc3545'

                            });

                        });

                    });

                }
            );

        });


    $('#addIndustryContentModal')
        .on(
            'hidden.bs.modal',
            function () {


                const form =
                    document.getElementById(
                        'addContentForm'
                    );


                if (form) {

                    form.reset();

                }


                if (
                    addImagePreview
                ) {

                    addImagePreview.src =
                        '';

                    addImagePreview.style.display =
                        'none';

                }


                if (
                    addOgImagePreview
                ) {

                    addOgImagePreview.src =
                        '';

                    addOgImagePreview.style.display =
                        'none';

                }

            }
        );


});

</script>

@endsection