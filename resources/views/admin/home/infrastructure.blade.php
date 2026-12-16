@extends('admin.layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Infrastructure Slider</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Infrastructure
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>


<section class="content">

<div class="container-fluid">

<div class="row">

{{-- ========================================================= --}}
{{-- ADD FORM --}}
{{-- ========================================================= --}}

<div class="col-md-5">

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">
            Add Infrastructure Slider
        </h3>
    </div>


    <form
        id="infrastructureForm"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="card-body">

            {{-- Main Heading --}}

            <div class="form-group">

                <label>
                    Main Heading <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="main_heading"
                    class="form-control"
                    placeholder="INFRASTRUCTURE"
                    required
                >

            </div>


            {{-- Heading --}}

            <div class="form-group">

                <label>
                    Heading <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="heading"
                    class="form-control"
                    placeholder="Advanced Manufacturing Technology"
                    required
                >

            </div>


            {{-- Short Description --}}

            <div class="form-group">

                <label>
                    Short Description
                </label>

                <textarea
                    name="short_description"
                    class="form-control"
                    rows="4"
                    placeholder="Modern production systems designed to deliver consistent quality and precision."
                ></textarea>

            </div>


            {{-- Image --}}

            <div class="form-group">

                <label>
                    Slider Image <span class="text-danger">*</span>
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <small class="text-muted">
                    JPG, JPEG, PNG or WEBP. Maximum 5 MB.
                </small>

            </div>


            {{-- Image ALT --}}

            <div class="form-group">

                <label>
                    Image ALT Text
                </label>

                <input
                    type="text"
                    name="image_alt"
                    class="form-control"
                    placeholder="Advanced manufacturing technology infrastructure"
                >

            </div>


            <hr>

            <h5 class="mb-3">
                <i class="fas fa-search"></i>
                SEO Settings
            </h5>


            {{-- Meta Title --}}

            <div class="form-group">

                <label>
                    Meta Title
                </label>

                <input
                    type="text"
                    name="meta_title"
                    class="form-control"
                    maxlength="255"
                    placeholder="Advanced Manufacturing Technology | Bajaj Holographics"
                >

                <small class="text-muted">
                    Recommended: 50–60 characters.
                </small>

            </div>


            {{-- Meta Description --}}

            <div class="form-group">

                <label>
                    Meta Description
                </label>

                <textarea
                    name="meta_description"
                    class="form-control"
                    rows="4"
                    placeholder="Explore advanced manufacturing technology and production infrastructure at Bajaj Holographics."
                ></textarea>

                <small class="text-muted">
                    Recommended: around 150–160 characters.
                </small>

            </div>


            {{-- Keywords --}}

            <div class="form-group">

                <label>
                    SEO Keywords
                </label>

                <textarea
                    name="meta_keywords"
                    class="form-control"
                    rows="5"
                    placeholder="advanced manufacturing technology, hologram manufacturing, holographic label manufacturing, security label manufacturing, hologram manufacturer India"
                ></textarea>

                <small class="text-muted">
                    Separate keywords with commas.
                </small>

            </div>


            {{-- Canonical --}}

            <div class="form-group">

                <label>
                    Canonical URL
                </label>

                <input
                    type="url"
                    name="canonical_url"
                    class="form-control"
                    placeholder="https://bajajholographics.in/test_holographic/"
                >

            </div>


            <hr>

            <h5 class="mb-3">
                <i class="fas fa-share-alt"></i>
                Open Graph
            </h5>


            {{-- OG Title --}}

            <div class="form-group">

                <label>
                    OG Title
                </label>

                <input
                    type="text"
                    name="og_title"
                    class="form-control"
                    maxlength="255"
                    placeholder="Advanced Manufacturing Technology"
                >

            </div>


            {{-- OG Description --}}

            <div class="form-group">

                <label>
                    OG Description
                </label>

                <textarea
                    name="og_description"
                    class="form-control"
                    rows="4"
                    placeholder="Modern manufacturing infrastructure designed for quality, precision and reliable holographic production."
                ></textarea>

            </div>


            {{-- Robots --}}

            <div class="form-group">

                <label>
                    Robots
                </label>

                <select
                    name="robots"
                    class="form-control"
                >

                    <option value="index, follow">
                        Index, Follow
                    </option>

                    <option value="noindex, follow">
                        No Index, Follow
                    </option>

                    <option value="index, nofollow">
                        Index, No Follow
                    </option>

                    <option value="noindex, nofollow">
                        No Index, No Follow
                    </option>

                </select>

            </div>


            {{-- Status --}}

            <div class="form-group">

                <label>
                    Status
                </label>

                <select
                    name="status"
                    class="form-control"
                >

                    <option value="1">
                        Active
                    </option>

                    <option value="0">
                        Inactive
                    </option>

                </select>

            </div>

        </div>


        <div class="card-footer">

            <button
                type="submit"
                class="btn btn-primary"
                id="saveInfrastructureBtn"
            >

                <i class="fas fa-save"></i>

                Save Slider

            </button>

        </div>

    </form>

</div>

</div>



{{-- ========================================================= --}}
{{-- LIST --}}
{{-- ========================================================= --}}

<div class="col-md-7">

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Infrastructure Slider List
        </h3>

    </div>


    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-bordered table-hover mb-0">

                <thead>

                    <tr>

                        <th width="50">
                            #
                        </th>

                        <th width="170">
                            Image
                        </th>

                        <th>
                            Content
                        </th>

                        <th width="80">
                            Status
                        </th>

                        <th width="110">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody id="infrastructureTableBody">

                @forelse($sliders as $slider)

                    <tr
                        id="infrastructureRow{{ $slider->id }}"
                    >

                        <td>
                            {{ $slider->id }}
                        </td>


                        <td>

                            @if($slider->image)

                                <img
                                    src="{{ rtrim(env('FRONTEND_URL'), '/') }}/infrastructure/{{ $slider->image }}"
                                    alt="{{ $slider->image_alt ?: $slider->heading }}"
                                    width="50"
                                    height="80"
                                    style="
                                        object-fit:cover;
                                        border-radius:6px;
                                        border:1px solid #ddd;
                                    "
                                >

                            @else

                                <span class="text-muted">
                                    No Image
                                </span>

                            @endif

                        </td>


                        <td>

                            <div>
                                <strong>
                                    {{ $slider->heading }}
                                </strong>
                            </div>

                            <div>
                                <small class="text-danger">
                                    {{ $slider->main_heading }}
                                </small>
                            </div>

                            <div>
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($slider->short_description, 100) }}
                                </small>
                            </div>

                        </td>


                        <td class="text-center">

                            <div class="custom-control custom-switch">

                                <input
                                    type="checkbox"
                                    class="custom-control-input infrastructureStatus"
                                    id="infrastructureStatus{{ $slider->id }}"
                                    data-id="{{ $slider->id }}"
                                    {{ $slider->status == 1 ? 'checked' : '' }}
                                >

                                <label
                                    class="custom-control-label"
                                    for="infrastructureStatus{{ $slider->id }}"
                                ></label>

                            </div>

                        </td>


                        <td class="text-center">

                            <button
                                type="button"
                                class="btn btn-info btn-sm editInfrastructure"
                                data-id="{{ $slider->id }}"
                                title="Edit"
                            >

                                <i class="fas fa-edit"></i>

                            </button>


                            <button
                                type="button"
                                class="btn btn-danger btn-sm deleteInfrastructure"
                                data-id="{{ $slider->id }}"
                                data-name="{{ $slider->heading }}"
                                title="Delete"
                            >

                                <i class="fas fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                @empty

                    <tr id="noInfrastructureRow">

                        <td
                            colspan="5"
                            class="text-center text-muted py-4"
                        >

                            No Infrastructure Slider Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</div>

</div>

</div>

</section>



{{-- ========================================================= --}}
{{-- EDIT MODAL --}}
{{-- ========================================================= --}}

<div
    class="modal fade"
    id="editInfrastructureModal"
    tabindex="-1"
    role="dialog"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">


            <div class="modal-header bg-primary">

                <h4 class="modal-title">
                    Edit Infrastructure Slider
                </h4>

                <button
                    type="button"
                    class="close text-white"
                    data-dismiss="modal"
                >

                    <span>
                        &times;
                    </span>

                </button>

            </div>


            <form
                id="editInfrastructureForm"
                enctype="multipart/form-data"
            >

                @csrf

                <input
                    type="hidden"
                    id="edit_id"
                >


                <div class="modal-body">


                    {{-- Main Heading --}}

                    <div class="form-group">

                        <label>
                            Main Heading *
                        </label>

                        <input
                            type="text"
                            name="main_heading"
                            id="edit_main_heading"
                            class="form-control"
                            required
                        >

                    </div>


                    {{-- Heading --}}

                    <div class="form-group">

                        <label>
                            Heading *
                        </label>

                        <input
                            type="text"
                            name="heading"
                            id="edit_heading"
                            class="form-control"
                            required
                        >

                    </div>


                    {{-- Description --}}

                    <div class="form-group">

                        <label>
                            Short Description
                        </label>

                        <textarea
                            name="short_description"
                            id="edit_short_description"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>


                    {{-- Current Image --}}

                    <div class="form-group">

                        <label>
                            Current Image
                        </label>

                        <div>

                            <img
                                id="edit_current_image"
                                src=""
                                alt="Current Infrastructure Image"
                                width="100%"
                                height="200"
                                style="
                                    object-fit:cover;
                                    border-radius:6px;
                                    border:1px solid #ddd;
                                "
                            >

                        </div>

                    </div>


                    {{-- New Image --}}

                    <div class="form-group">

                        <label>
                            Change Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            Leave blank to keep the current image.
                        </small>

                    </div>


                    {{-- ALT --}}

                    <div class="form-group">

                        <label>
                            Image ALT Text
                        </label>

                        <input
                            type="text"
                            name="image_alt"
                            id="edit_image_alt"
                            class="form-control"
                        >

                    </div>


                    <hr>

                    <h5 class="mb-3">
                        <i class="fas fa-search"></i>
                        SEO Settings
                    </h5>


                    {{-- Meta Title --}}

                    <div class="form-group">

                        <label>
                            Meta Title
                        </label>

                        <input
                            type="text"
                            name="meta_title"
                            id="edit_meta_title"
                            class="form-control"
                            maxlength="255"
                        >

                    </div>


                    {{-- Meta Description --}}

                    <div class="form-group">

                        <label>
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            id="edit_meta_description"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>


                    {{-- Keywords --}}

                    <div class="form-group">

                        <label>
                            SEO Keywords
                        </label>

                        <textarea
                            name="meta_keywords"
                            id="edit_meta_keywords"
                            class="form-control"
                            rows="5"
                        ></textarea>

                    </div>


                    {{-- Canonical --}}

                    <div class="form-group">

                        <label>
                            Canonical URL
                        </label>

                        <input
                            type="url"
                            name="canonical_url"
                            id="edit_canonical_url"
                            class="form-control"
                        >

                    </div>


                    <hr>

                    <h5 class="mb-3">
                        <i class="fas fa-share-alt"></i>
                        Open Graph
                    </h5>


                    {{-- OG Title --}}

                    <div class="form-group">

                        <label>
                            OG Title
                        </label>

                        <input
                            type="text"
                            name="og_title"
                            id="edit_og_title"
                            class="form-control"
                            maxlength="255"
                        >

                    </div>


                    {{-- OG Description --}}

                    <div class="form-group">

                        <label>
                            OG Description
                        </label>

                        <textarea
                            name="og_description"
                            id="edit_og_description"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>


                    {{-- Robots --}}

                    <div class="form-group">

                        <label>
                            Robots
                        </label>

                        <select
                            name="robots"
                            id="edit_robots"
                            class="form-control"
                        >

                            <option value="index, follow">
                                Index, Follow
                            </option>

                            <option value="noindex, follow">
                                No Index, Follow
                            </option>

                            <option value="index, nofollow">
                                Index, No Follow
                            </option>

                            <option value="noindex, nofollow">
                                No Index, No Follow
                            </option>

                        </select>

                    </div>


                    {{-- Status --}}

                    <div class="form-group">

                        <label>
                            Status
                        </label>

                        <select
                            name="status"
                            id="edit_status"
                            class="form-control"
                        >

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal"
                    >

                        Close

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="fas fa-save"></i>

                        Update Slider

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | CSRF TOKEN
    |--------------------------------------------------------------------------
    */

    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content');


    /*
    |--------------------------------------------------------------------------
    | SHOW ERROR
    |--------------------------------------------------------------------------
    */

    function showError(error)
    {

        console.error(error);


        let message =
            'Something went wrong.';


        if (error.message) {

            message =
                error.message;

        }


        if (error.errors) {

            message =
                Object
                    .values(error.errors)
                    .flat()
                    .join('<br>');
        }


        Swal.fire({

            icon: 'error',

            title: 'Error',

            html: message

        });

    }


    /*
    |--------------------------------------------------------------------------
    | ADD
    |--------------------------------------------------------------------------
    */

    const addForm =
        document.getElementById(
            'infrastructureForm'
        );


    addForm.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();


            const formData =
                new FormData(this);


            Swal.fire({

                title: 'Saving...',

                text: 'Please wait.',

                allowOutsideClick: false,

                didOpen: function () {

                    Swal.showLoading();

                }

            });


            fetch(
                "{{ route('infrastructure.store') }}",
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

                Swal.close();


                Swal.fire({

                    icon: 'success',

                    title: 'Added!',

                    text:
                        data.message,

                    timer: 1500,

                    showConfirmButton: false

                }).then(function () {

                    location.reload();

                });

            })

            .catch(function (error) {

                Swal.close();

                showError(error);

            });

        }
    );


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '.editInfrastructure'
        )
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    Swal.fire({

                        title:
                            'Loading...',

                        allowOutsideClick:
                            false,

                        didOpen: function () {

                            Swal.showLoading();

                        }

                    });


                    fetch(
                        "{{ url('/admin/infrastructure') }}/"
                        + id,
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

                    .then(function (data) {

                        Swal.close();


                        if (!data.status) {

                            Swal.fire(
                                'Error',
                                data.message,
                                'error'
                            );

                            return;

                        }


                        const slider =
                            data.data;


                        /*
                        |--------------------------------------------------------------------------
                        | BASIC DATA
                        |--------------------------------------------------------------------------
                        */

                        document.getElementById(
                            'edit_id'
                        ).value =
                            slider.id;


                        document.getElementById(
                            'edit_main_heading'
                        ).value =
                            slider.main_heading || '';


                        document.getElementById(
                            'edit_heading'
                        ).value =
                            slider.heading || '';


                        document.getElementById(
                            'edit_short_description'
                        ).value =
                            slider.short_description || '';


                        document.getElementById(
                            'edit_image_alt'
                        ).value =
                            slider.image_alt || '';


                        /*
                        |--------------------------------------------------------------------------
                        | SEO
                        |--------------------------------------------------------------------------
                        */

                        document.getElementById(
                            'edit_meta_title'
                        ).value =
                            slider.meta_title || '';


                        document.getElementById(
                            'edit_meta_description'
                        ).value =
                            slider.meta_description || '';


                        document.getElementById(
                            'edit_meta_keywords'
                        ).value =
                            slider.meta_keywords || '';


                        document.getElementById(
                            'edit_canonical_url'
                        ).value =
                            slider.canonical_url || '';


                        /*
                        |--------------------------------------------------------------------------
                        | OPEN GRAPH
                        |--------------------------------------------------------------------------
                        */

                        document.getElementById(
                            'edit_og_title'
                        ).value =
                            slider.og_title || '';


                        document.getElementById(
                            'edit_og_description'
                        ).value =
                            slider.og_description || '';


                        /*
                        |--------------------------------------------------------------------------
                        | ROBOTS
                        |--------------------------------------------------------------------------
                        */

                        document.getElementById(
                            'edit_robots'
                        ).value =
                            slider.robots ||
                            'index, follow';


                        /*
                        |--------------------------------------------------------------------------
                        | STATUS
                        |--------------------------------------------------------------------------
                        */

                        document.getElementById(
                            'edit_status'
                        ).value =
                            slider.status;


                        /*
                        |--------------------------------------------------------------------------
                        | CURRENT IMAGE
                        |--------------------------------------------------------------------------
                        */

                        const image =
                            document.getElementById(
                                'edit_current_image'
                            );


                        if (slider.image_url) {

                            image.src =
                                slider.image_url;

                            image.style.display =
                                'block';

                        } else {

                            image.style.display =
                                'none';

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | SHOW MODAL
                        |--------------------------------------------------------------------------
                        */

                        $('#editInfrastructureModal')
                            .modal('show');

                    })

                    .catch(function (error) {

                        Swal.close();

                        showError(error);

                    });

                }

            );

        });


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'editInfrastructureForm'
        )
        .addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const id =
                    document.getElementById(
                        'edit_id'
                    ).value;


                const formData =
                    new FormData(this);


                Swal.fire({

                    title:
                        'Updating...',

                    text:
                        'Please wait.',

                    allowOutsideClick:
                        false,

                    didOpen: function () {

                        Swal.showLoading();

                    }

                });


                fetch(
                    "{{ url('/admin/infrastructure') }}/"
                    + id +
                    "/update",
                    {

                        method:
                            'POST',

                        headers: {

                            'X-CSRF-TOKEN':
                                csrfToken,

                            'Accept':
                                'application/json'

                        },

                        body:
                            formData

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

                .then(function (data) {

                    Swal.close();


                    $('#editInfrastructureModal')
                        .modal('hide');


                    Swal.fire({

                        icon:
                            'success',

                        title:
                            'Updated!',

                        text:
                            data.message,

                        timer:
                            1500,

                        showConfirmButton:
                            false

                    }).then(function () {

                        location.reload();

                    });

                })

                .catch(function (error) {

                    Swal.close();

                    showError(error);

                });

            }
        );


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '.infrastructureStatus'
        )
        .forEach(function (checkbox) {

            checkbox.addEventListener(
                'change',
                function () {


                    const element =
                        this;


                    const id =
                        element.dataset.id;


                    const status =
                        element.checked
                            ? 1
                            : 0;


                    fetch(
                        "{{ url('/admin/infrastructure') }}/"
                        + id +
                        "/status",
                        {

                            method:
                                'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'Accept':
                                    'application/json'

                            },

                            body:
                                JSON.stringify({

                                    status:
                                        status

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

                    .then(function (data) {

                        Swal.fire({

                            icon:
                                'success',

                            title:
                                'Success',

                            text:
                                data.message,

                            timer:
                                1000,

                            showConfirmButton:
                                false

                        });

                    })

                    .catch(function (error) {

                        /*
                        | Revert switch if error
                        */

                        element.checked =
                            !element.checked;

                        showError(error);

                    });

                }

            );

        });


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '.deleteInfrastructure'
        )
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    const name =
                        this.dataset.name;


                    Swal.fire({

                        title:
                            'Are you sure?',

                        html:
                            'Delete <strong>'
                            + name
                            + '</strong>?',

                        icon:
                            'warning',

                        showCancelButton:
                            true,

                        confirmButtonText:
                            'Yes, Delete',

                        cancelButtonText:
                            'Cancel',

                        confirmButtonColor:
                            '#d33'

                    }).then(function (result) {


                        if (!result.isConfirmed) {

                            return;

                        }


                        Swal.fire({

                            title:
                                'Deleting...',

                            allowOutsideClick:
                                false,

                            didOpen: function () {

                                Swal.showLoading();

                            }

                        });


                        fetch(
                            "{{ url('/admin/infrastructure') }}/"
                            + id,
                            {

                                method:
                                    'DELETE',

                                headers: {

                                    'X-CSRF-TOKEN':
                                        csrfToken,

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

                        .then(function (data) {

                            Swal.close();


                            const row =
                                document.getElementById(
                                    'infrastructureRow'
                                    + id
                                );


                            if (row) {

                                row.remove();

                            }


                            Swal.fire({

                                icon:
                                    'success',

                                title:
                                    'Deleted!',

                                text:
                                    data.message,

                                timer:
                                    1200,

                                showConfirmButton:
                                    false

                            });

                        })

                        .catch(function (error) {

                            Swal.close();

                            showError(error);

                        });

                    });

                }

            );

        });


});

</script>

@endsection