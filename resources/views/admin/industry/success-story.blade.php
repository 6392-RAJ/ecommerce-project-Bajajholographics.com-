@extends('admin.layouts.app')

@section('content')

<style>

    .status-switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 24px;
    }

    .status-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .status-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #dc3545;
        transition: .3s;
        border-radius: 30px;
    }

    .status-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }

    .status-switch input:checked + .status-slider {
        background-color: #28a745;
    }

    .status-switch input:checked + .status-slider:before {
        transform: translateX(22px);
    }

    .story-image {
        width: 90px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .image-preview {
        width: 150px;
        height: 90px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .stat-box {
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 10px;
        background: #f8f9fa;
    }

</style>


<div class="container-fluid">

    <div class="row mb-3">

        <div class="col-md-6">

            <h1 class="h3 mb-0">
                Success Client Stories
            </h1>

            <p class="text-muted mb-0">
                Manage success stories displayed on industry pages.
            </p>

        </div>


        <div class="col-md-6 text-right">

            <button
                type="button"
                class="btn btn-danger"
                data-toggle="modal"
                data-target="#addSuccessStoryModal">

                <i class="fas fa-plus"></i>

                Add Success Story

            </button>

        </div>

    </div>

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                All Success Client Stories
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

                            <th width="150">
                                Industry
                            </th>

                            <th width="110">
                                Image
                            </th>

                            <th>
                                Small Heading
                            </th>

                            <th>
                                Heading
                            </th>

                            <th>
                                Description
                            </th>

                            <th>
                                Stats
                            </th>

                            <th>
                                Client
                            </th>

                            <th width="90">
                                Order
                            </th>

                            <th width="80">
                                Status
                            </th>

                            <th width="120">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($stories as $story)

                            <tr id="storyRow{{ $story->id }}">

                                <td>
                                    {{ $story->id }}
                                </td>

                                <td>

                                    <strong>
                                        {{ $story->industry_name ?? '-' }}
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        ID:
                                        {{ $story->industry_id }}
                                    </small>

                                </td>


                                <td>

                                    @if(!empty($story->image))

                                        <img
                                            src="{{ rtrim(env('FRONTEND_URL'), '/') }}/industry/success-stories/{{ $story->image }}"
                                            alt="{{ $story->heading }}"
                                            class="story-image">

                                    @else

                                        <span class="text-muted">
                                            No Image
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{ $story->small_heading ?? '-' }}

                                </td>


                                <td>

                                    <strong>
                                        {{ $story->heading }}
                                    </strong>

                                </td>


                                <td>

                                    @if(!empty($story->description))

                                        {{ \Illuminate\Support\Str::limit(
                                            strip_tags($story->description),
                                            100
                                        ) }}

                                    @else

                                        <span class="text-muted">
                                            -
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if(
                                        !empty($story->stat1_value) ||
                                        !empty($story->stat1_label)
                                    )

                                        <span class="badge badge-light">

                                            {{ $story->stat1_value }}

                                            {{ $story->stat1_label }}

                                        </span>

                                    @endif


                                    @if(!empty($story->stat2_value) ||
                                        !empty($story->stat2_label))

                                        <br>

                                        <span class="badge badge-light mt-1">

                                            {{ $story->stat2_value }}

                                            {{ $story->stat2_label }}

                                        </span>

                                    @endif

                                </td>


                                <td>

                                    @if(!empty($story->client_name))

                                        <strong>
                                            {{ $story->client_name }}
                                        </strong>

                                    @endif

                                    @if(!empty($story->client_designation))

                                        <br>

                                        <small class="text-muted">

                                            {{ $story->client_designation }}

                                        </small>

                                    @endif

                                </td>


                                <td>

                                    {{ $story->sort_order }}

                                </td>


                                <td class="text-center">

                                    <label class="status-switch">

                                        <input
                                            type="checkbox"
                                            class="statusSuccessStory"
                                            data-id="{{ $story->id }}"
                                            {{ $story->status == 1 ? 'checked' : '' }}
                                        >

                                        <span class="status-slider"></span>

                                    </label>

                                </td>


                                <td>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary editSuccessStory"
                                        data-id="{{ $story->id }}"
                                        title="Edit">

                                        <i class="fas fa-edit"></i>

                                    </button>


                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger deleteSuccessStory"
                                        data-id="{{ $story->id }}"
                                        title="Delete">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="11"
                                    class="text-center py-5">

                                    <i class="fas fa-comments fa-2x text-muted mb-2"></i>

                                    <br>

                                    <span class="text-muted">

                                        No success client stories found.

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
    id="addSuccessStoryModal"
    tabindex="-1"
    role="dialog">

    <div
        class="modal-dialog modal-lg"
        role="document">

        <div class="modal-content">


            {{-- HEADER --}}

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fas fa-plus-circle text-danger"></i>

                    Add Success Client Story

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <form
                id="addSuccessStoryForm"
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
                                Small Heading
                            </label>

                            <input
                                type="text"
                                name="small_heading"
                                class="form-control"
                                placeholder="Example: SECURE PACKAGING">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Heading
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="heading"
                                class="form-control"
                                placeholder="Example: Making every product easier to trust"
                                required>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label>
                                Description / Client Story
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                                placeholder="Enter client story or description"></textarea>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Story Image
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="addStoryImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">


                            <div class="mt-2">

                                <img
                                    id="addStoryImagePreview"
                                    src=""
                                    class="image-preview"
                                    style="display:none;">

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Sort Order
                            </label>

                            <input
                                type="number"
                                name="sort_order"
                                class="form-control"
                                value="0"
                                min="0">

                            <small class="text-muted">
                                Lower number appears first.
                            </small>

                        </div>


                        <div class="col-md-12">

                            <hr>

                            <h5 class="text-danger">

                                <i class="fas fa-chart-line"></i>

                                Statistics

                            </h5>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="stat-box">

                                <label>
                                    Stat 1 Value
                                </label>

                                <input
                                    type="text"
                                    name="stat1_value"
                                    class="form-control mb-2"
                                    placeholder="Example: 60%">


                                <label>
                                    Stat 1 Label
                                </label>

                                <input
                                    type="text"
                                    name="stat1_label"
                                    class="form-control"
                                    placeholder="Example: Security">

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="stat-box">

                                <label>
                                    Stat 2 Value
                                </label>

                                <input
                                    type="text"
                                    name="stat2_value"
                                    class="form-control mb-2"
                                    placeholder="Example: 35%">


                                <label>
                                    Stat 2 Label
                                </label>

                                <input
                                    type="text"
                                    name="stat2_label"
                                    class="form-control"
                                    placeholder="Example: Faster">

                            </div>

                        </div>

                        <div class="col-md-12">

                            <hr>

                            <h5 class="text-danger">

                                <i class="fas fa-user"></i>

                                Client Information

                            </h5>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Client Name
                            </label>

                            <input
                                type="text"
                                name="client_name"
                                class="form-control"
                                placeholder="Example: Rahul Sharma">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Client Designation
                            </label>

                            <input
                                type="text"
                                name="client_designation"
                                class="form-control"
                                placeholder="Example: Head of Operations">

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
                        id="saveSuccessStoryBtn">

                        <i class="fas fa-save"></i>

                        Save Story

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<div
    class="modal fade"
    id="editSuccessStoryModal"
    tabindex="-1"
    role="dialog">

    <div
        class="modal-dialog modal-lg"
        role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fas fa-edit text-primary"></i>

                    Edit Success Client Story

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form
                id="editSuccessStoryForm"
                enctype="multipart/form-data">

                @csrf


                <input
                    type="hidden"
                    name="id"
                    id="edit_story_id">


                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-12 mb-3">

                            <label>
                                Industry
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="industry_id"
                                id="edit_story_industry_id"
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
                                Small Heading
                            </label>

                            <input
                                type="text"
                                name="small_heading"
                                id="edit_small_heading"
                                class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Heading
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="heading"
                                id="edit_story_heading"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label>
                                Description / Client Story
                            </label>

                            <textarea
                                name="description"
                                id="edit_story_description"
                                class="form-control"
                                rows="5"></textarea>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Current Image
                            </label>

                            <div class="mb-2">

                                <img
                                    id="editStoryImagePreview"
                                    src=""
                                    class="image-preview"
                                    style="display:none;">

                            </div>


                            <label>
                                Change Image
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="editStoryImage"
                                class="form-control-file"
                                accept="image/png,image/jpeg,image/jpg,image/webp">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Sort Order
                            </label>

                            <input
                                type="number"
                                name="sort_order"
                                id="edit_sort_order"
                                class="form-control"
                                min="0">

                        </div>


                        <div class="col-md-12">

                            <hr>

                            <h5 class="text-danger">

                                <i class="fas fa-chart-line"></i>

                                Statistics

                            </h5>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="stat-box">

                                <label>
                                    Stat 1 Value
                                </label>

                                <input
                                    type="text"
                                    name="stat1_value"
                                    id="edit_stat1_value"
                                    class="form-control mb-2">


                                <label>
                                    Stat 1 Label
                                </label>

                                <input
                                    type="text"
                                    name="stat1_label"
                                    id="edit_stat1_label"
                                    class="form-control">

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="stat-box">

                                <label>
                                    Stat 2 Value
                                </label>

                                <input
                                    type="text"
                                    name="stat2_value"
                                    id="edit_stat2_value"
                                    class="form-control mb-2">


                                <label>
                                    Stat 2 Label
                                </label>

                                <input
                                    type="text"
                                    name="stat2_label"
                                    id="edit_stat2_label"
                                    class="form-control">

                            </div>

                        </div>

                        <div class="col-md-12">

                            <hr>

                            <h5 class="text-danger">

                                <i class="fas fa-user"></i>

                                Client Information

                            </h5>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Client Name
                            </label>

                            <input
                                type="text"
                                name="client_name"
                                id="edit_client_name"
                                class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Client Designation
                            </label>

                            <input
                                type="text"
                                name="client_designation"
                                id="edit_client_designation"
                                class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>
                                Status
                            </label>

                            <select
                                name="status"
                                id="edit_story_status"
                                class="form-control">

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
                        id="updateSuccessStoryBtn">

                        <i class="fas fa-save"></i>

                        Update Story

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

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
            'addStoryImage'
        );

    const addImagePreview =
        document.getElementById(
            'addStoryImagePreview'
        );


    if (addImage) {

        addImage.addEventListener(
            'change',
            function () {

                previewImage(
                    this,
                    addImagePreview
                );

            }
        );

    }


    const editImage =
        document.getElementById(
            'editStoryImage'
        );

    const editImagePreview =
        document.getElementById(
            'editStoryImagePreview'
        );


    if (editImage) {

        editImage.addEventListener(
            'change',
            function () {

                previewImage(
                    this,
                    editImagePreview
                );

            }
        );

    }


    const addForm =
        document.getElementById(
            'addSuccessStoryForm'
        );


    if (addForm) {

        addForm.addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const button =
                    document.getElementById(
                        'saveSuccessStoryBtn'
                    );


                const formData =
                    new FormData(this);


                button.disabled =
                    true;


                button.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> Saving...';


                fetch(
                    "{{ route('industry.success.store') }}",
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

                    $('#addSuccessStoryModal')
                        .modal('hide');


                    Swal.fire({

                        icon:
                            'success',

                        title:
                            'Success',

                        text:
                            data.message ||
                            'Success story added successfully.',

                        confirmButtonColor:
                            '#dc3545'

                    }).then(() => {

                        location.reload();

                    });

                })

                .catch(error => {

                    console.error(
                        'ADD ERROR:',
                        error
                    );


                    showError(error);

                })

                .finally(() => {

                    button.disabled =
                        false;

                    button.innerHTML =
                        '<i class="fas fa-save"></i> Save Story';

                });

            }
        );

    }


    function showError(error)
    {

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
                    'This success story already exists.',

                confirmButtonColor:
                    '#dc3545'

            });

            return;

        }


        if (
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

            return;

        }


        Swal.fire({

            icon:
                'error',

            title:
                'Error',

            text:
                error.data?.message ||
                error.message ||
                'Something went wrong.',

            confirmButtonColor:
                '#dc3545'

        });

    }

    document
        .querySelectorAll('.editSuccessStory')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    fetch(
                        "{{ url('/industry/success-story/edit') }}/" +
                        id,
                        {

                            method:
                                'GET',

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
                            'EDIT STORY:',
                            data
                        );


                        /* BASIC */

                        document.getElementById(
                            'edit_story_id'
                        ).value =
                            data.id ?? '';


                        document.getElementById(
                            'edit_story_industry_id'
                        ).value =
                            data.industry_id ?? '';


                        document.getElementById(
                            'edit_small_heading'
                        ).value =
                            data.small_heading ?? '';


                        document.getElementById(
                            'edit_story_heading'
                        ).value =
                            data.heading ?? '';


                        document.getElementById(
                            'edit_story_description'
                        ).value =
                            data.description ?? '';


                        document.getElementById(
                            'edit_story_status'
                        ).value =
                            data.status ?? 1;


                        document.getElementById(
                            'edit_sort_order'
                        ).value =
                            data.sort_order ?? 0;



                        /* STAT 1 */

                        document.getElementById(
                            'edit_stat1_value'
                        ).value =
                            data.stat1_value ?? '';


                        document.getElementById(
                            'edit_stat1_label'
                        ).value =
                            data.stat1_label ?? '';



                        /* STAT 2 */

                        document.getElementById(
                            'edit_stat2_value'
                        ).value =
                            data.stat2_value ?? '';


                        document.getElementById(
                            'edit_stat2_label'
                        ).value =
                            data.stat2_label ?? '';



                        /* CLIENT */

                        document.getElementById(
                            'edit_client_name'
                        ).value =
                            data.client_name ?? '';


                        document.getElementById(
                            'edit_client_designation'
                        ).value =
                            data.client_designation ?? '';



                        /* IMAGE */

                        const imagePreview =
                            document.getElementById(
                                'editStoryImagePreview'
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


                        $('#editSuccessStoryModal')
                            .modal('show');

                    })

                    .catch(error => {

                        console.error(
                            'EDIT ERROR:',
                            error
                        );


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Error',

                            text:
                                error.message ||
                                'Unable to load story.',

                            confirmButtonColor:
                                '#dc3545'

                        });

                    });

                }
            );

        });


    const editForm =
        document.getElementById(
            'editSuccessStoryForm'
        );


    if (editForm) {

        editForm.addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const id =
                    document.getElementById(
                        'edit_story_id'
                    ).value;


                const button =
                    document.getElementById(
                        'updateSuccessStoryBtn'
                    );


                const formData =
                    new FormData(this);


                button.disabled =
                    true;


                button.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> Updating...';


                fetch(
                    "{{ url('/industry/success-story/update') }}/" +
                    id,
                    {

                        method:
                            'POST',

                        headers: {

                            'X-CSRF-TOKEN':
                                document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).getAttribute('content'),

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


                    $('#editSuccessStoryModal')
                        .modal('hide');


                    Swal.fire({

                        icon:
                            'success',

                        title:
                            'Updated',

                        text:
                            data.message ||
                            'Success story updated successfully.',

                        confirmButtonColor:
                            '#dc3545'

                    }).then(() => {

                        location.reload();

                    });

                })

                .catch(error => {

                    console.error(
                        'UPDATE ERROR:',
                        error
                    );


                    showError(error);

                })

                .finally(() => {

                    button.disabled =
                        false;

                    button.innerHTML =
                        '<i class="fas fa-save"></i> Update Story';

                });

            }
        );

    }


    document
        .querySelectorAll('.statusSuccessStory')
        .forEach(toggle => {

            toggle.addEventListener(
                'change',
                function () {


                    const checkbox =
                        this;


                    const id =
                        checkbox.dataset.id;


                    const status =
                        checkbox.checked
                            ? 1
                            : 0;


                    Swal.fire({

                        title:
                            'Change Status?',

                        text:
                            status === 1
                                ? 'Activate this success story?'
                                : 'Deactivate this success story?',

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
                            "{{ url('/industry/success-story/status') }}/" +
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


                            checkbox.checked =
                                !checkbox.checked;


                            console.error(
                                'STATUS ERROR:',
                                error
                            );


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
        .querySelectorAll('.deleteSuccessStory')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    Swal.fire({

                        title:
                            'Delete Success Story?',

                        text:
                            'This story and its image will be permanently deleted.',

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
                            "{{ url('/industry/success-story/delete') }}/" +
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
                                    'storyRow' +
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
                                    'Success story deleted successfully.',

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
                                    'Unable to delete story.',

                                confirmButtonColor:
                                    '#dc3545'

                            });

                        });

                    });

                }
            );

        });


    $('#addSuccessStoryModal').on(
        'hidden.bs.modal',
        function () {


            const form =
                document.getElementById(
                    'addSuccessStoryForm'
                );


            if (form) {

                form.reset();

            }


            if (addImagePreview) {

                addImagePreview.src =
                    '';

                addImagePreview.style.display =
                    'none';

            }

        }
    );

});

</script>

@endsection