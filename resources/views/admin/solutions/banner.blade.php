@extends('admin.layouts.app')

@section('content')

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">

                    <h1 class="m-0">
                        Solution Banners
                    </h1>

                </div>


                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">

                            <a href="{{ route('dashboard') }}">
                                Dashboard
                            </a>

                        </li>

                        <li class="breadcrumb-item">
                            Solutions
                        </li>

                        <li class="breadcrumb-item active">
                            Banner
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>


    <section class="content">

        <div class="container-fluid">

            <div class="card card-primary">

                <div class="card-header">

                    <h3 class="card-title">
                        All Solution Banners
                    </h3>

                </div>


                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h4 class="mb-0">
                            Banner List
                        </h4>


                        <button
                            type="button"
                            class="btn btn-primary"
                            id="addBannerBtn">

                            <i class="fas fa-plus"></i>
                            Add Banner

                        </button>

                    </div>


                    <div class="table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead>

                                <tr>

                                    <th width="60">
                                        #
                                    </th>

                                    <th>
                                        Solution
                                    </th>

                                    <th>
                                        Slug
                                    </th>

                                    <th>
                                        Banner Image
                                    </th>

                                    <th>
                                        Heading
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th width="190">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($banners as $banner)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>


                                        <td>

                                            <strong>
                                                {{ $banner->solution->name }}
                                            </strong>

                                        </td>


                                        <td>

                                            <code>
                                                {{ $banner->solution->slug }}
                                            </code>

                                        </td>


                                        <td>

                                            @if($banner->image_url)

                                                <img
                                                    src="{{ $banner->image_url }}"
                                                    style="width:120px;height:60px;object-fit:cover;border:1px solid #ddd;padding:3px;"
                                                >

                                            @else

                                                <span class="text-muted">
                                                    No Image
                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            {{ $banner->heading ?: '—' }}

                                        </td>


                                        <td>

                                            <button
                                                type="button"
                                                class="btn btn-sm statusBanner
                                                {{ $banner->status ? 'btn-success' : 'btn-danger' }}"
                                                data-id="{{ $banner->id }}"
                                                data-status="{{ $banner->status ? 1 : 0 }}">

                                                {{ $banner->status ? 'Active' : 'Inactive' }}

                                            </button>

                                        </td>


                                        <td>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary editBanner"
                                                data-id="{{ $banner->id }}">

                                                <i class="fas fa-edit"></i>
                                                Update

                                            </button>


                                            <button
                                                type="button"
                                                class="btn btn-sm btn-danger deleteBanner"
                                                data-id="{{ $banner->id }}">

                                                <i class="fas fa-trash"></i>
                                                Delete

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="7"
                                            class="text-center">

                                            No banners found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


<div class="modal fade" id="bannerModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h4
                    class="modal-title"
                    id="bannerModalTitle">

                    Add Banner

                </h4>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>
                        &times;
                    </span>

                </button>

            </div>


            <form id="bannerForm" enctype="multipart/form-data">

                @csrf

                <input type="hidden" id="bannerId">


                <div class="modal-body">

                    <div class="form-group">

                        <label>
                            Solution
                        </label>

                        <select
                            name="solution_page_id"
                            id="solutionPageId"
                            class="form-control"
                            required>

                            <option value="">
                                -- Select Solution --
                            </option>

                            @foreach($solutions as $solution)

                                <option value="{{ $solution->id }}">

                                    {{ $solution->name }}

                                    —
                                    {{ $solution->slug }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <hr>


                    <h5>
                        Banner Content
                    </h5>


                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Small Heading
                                </label>

                                <input
                                    type="text"
                                    name="small_heading"
                                    id="smallHeading"
                                    class="form-control">

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Heading
                                </label>

                                <input
                                    type="text"
                                    name="heading"
                                    id="heading"
                                    class="form-control">

                            </div>

                        </div>

                    </div>


                    <div class="form-group">

                        <label>
                            Highlight
                        </label>

                        <input
                            type="text"
                            name="highlight"
                            id="highlight"
                            class="form-control">

                    </div>


                    <div class="form-group">

                        <label>
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="5"
                            class="form-control"></textarea>

                    </div>


                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Banner Image
                                </label>

                                <input
                                    type="file"
                                    name="image"
                                    id="bannerImage"
                                    class="form-control-file"
                                    accept="image/*">

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Image ALT
                                </label>

                                <input
                                    type="text"
                                    name="image_alt"
                                    id="imageAlt"
                                    class="form-control">

                            </div>

                        </div>

                    </div>


                    <div id="currentBannerImage"></div>


                    <hr>


                    <h5>
                        SEO Settings
                    </h5>


                    <div class="form-group">

                        <label>
                            Meta Title
                        </label>

                        <input
                            type="text"
                            name="meta_title"
                            id="metaTitle"
                            class="form-control">

                    </div>


                    <div class="form-group">

                        <label>
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            id="metaDescription"
                            rows="4"
                            class="form-control"></textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Meta Keywords
                        </label>

                        <textarea
                            name="meta_keywords"
                            id="metaKeywords"
                            rows="3"
                            class="form-control"></textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Canonical URL
                        </label>

                        <input
                            type="text"
                            name="canonical_url"
                            id="canonicalUrl"
                            class="form-control">

                    </div>


                    <hr>


                    <h5>
                        Open Graph
                    </h5>


                    <div class="form-group">

                        <label>
                            OG Title
                        </label>

                        <input
                            type="text"
                            name="og_title"
                            id="ogTitle"
                            class="form-control">

                    </div>


                    <div class="form-group">

                        <label>
                            OG Description
                        </label>

                        <textarea
                            name="og_description"
                            id="ogDescription"
                            rows="4"
                            class="form-control"></textarea>

                    </div>


                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    OG Image
                                </label>

                                <input
                                    type="file"
                                    name="og_image"
                                    id="ogImage"
                                    class="form-control-file"
                                    accept="image/*">

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    OG Type
                                </label>

                                <input
                                    type="text"
                                    name="og_type"
                                    id="ogType"
                                    class="form-control"
                                    value="website">

                            </div>

                        </div>

                    </div>


                    <div id="currentOgImage"></div>


                    <div class="form-group">

                        <label>
                            Robots
                        </label>

                        <select
                            name="robots"
                            id="robots"
                            class="form-control">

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


                    <div class="form-group">

                        <label>
                            Status
                        </label>

                        <select
                            name="status"
                            id="bannerStatus"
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


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Close

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>

                        <span id="saveButtonText">
                            Add Banner
                        </span>

                    </button>

                </div>

            </form>

        </div>

    </div>



<script>

const bannerShowUrl = "{{ route('solutions.banners.show', ['id' => '__ID__']) }}";
const bannerUpdateUrl = "{{ route('solutions.banners.update', ['id' => '__ID__']) }}";
const bannerDeleteUrl = "{{ route('solutions.banners.destroy', ['id' => '__ID__']) }}";
const bannerStatusUrl = "{{ route('solutions.banners.status', ['id' => '__ID__']) }}";
const bannerStoreUrl = "{{ route('solutions.banners.store') }}";


document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('bannerForm');

    const addBannerBtn = document.getElementById('addBannerBtn');

    if (!form) {
        console.error('Banner form not found');
        return;
    }


    if (addBannerBtn) {

        addBannerBtn.addEventListener('click', function () {

            form.reset();

            document.getElementById('bannerId').value = '';

            document.getElementById('solutionPageId').disabled = false;

            document.getElementById('bannerStatus').value = '1';

            document.getElementById('ogType').value = 'website';

            document.getElementById('robots').value = 'index, follow';

            document.getElementById('currentBannerImage').innerHTML = '';

            document.getElementById('currentOgImage').innerHTML = '';

            document.getElementById('bannerModalTitle').innerText =
                'Add Banner';

            document.getElementById('saveButtonText').innerText =
                'Add Banner';

            $('#bannerModal').modal('show');

        });

    }


    document.querySelectorAll('.editBanner')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const id = this.dataset.id;

                editBanner(id);

            });

        });


    document.querySelectorAll('.statusBanner')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const id = this.dataset.id;

                const status = this.dataset.status;

                changeStatus(id, status);

            });

        });


    document.querySelectorAll('.deleteBanner')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const id = this.dataset.id;

                deleteBanner(id);

            });

        });


    function editBanner(id) {

        if (!id) {

            Swal.fire(
                'Error',
                'Banner ID not found.',
                'error'
            );

            return;
        }


        const url =
            bannerShowUrl.replace('__ID__', id);


        fetch(url, {

            method: 'GET',

            headers: {

                'X-Requested-With':
                    'XMLHttpRequest',

                'Accept':
                    'application/json'

            }

        })

        .then(async response => {

            const text =
                await response.text();

            let data;

            try {

                data =
                    JSON.parse(text);

            } catch (error) {

                console.error(
                    'Server Response:',
                    text
                );

                throw new Error(
                    'Server returned an invalid response.'
                );

            }


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Unable to load banner.'
                );

            }


            return data;

        })

        .then(data => {

            if (!data.success) {

                Swal.fire(
                    'Error',
                    data.message ||
                    'Unable to load banner.',
                    'error'
                );

                return;

            }


            const banner =
                data.banner;


            form.reset();


            document.getElementById('bannerId').value =
                banner.id;


            document.getElementById('solutionPageId').value =
                banner.solution_page_id;


            document.getElementById('solutionPageId').disabled =
                true;


            document.getElementById('smallHeading').value =
                banner.small_heading ?? '';


            document.getElementById('heading').value =
                banner.heading ?? '';


            document.getElementById('highlight').value =
                banner.highlight ?? '';


            document.getElementById('description').value =
                banner.description ?? '';


            document.getElementById('imageAlt').value =
                banner.image_alt ?? '';


            document.getElementById('metaTitle').value =
                banner.meta_title ?? '';


            document.getElementById('metaDescription').value =
                banner.meta_description ?? '';


            document.getElementById('metaKeywords').value =
                banner.meta_keywords ?? '';


            document.getElementById('canonicalUrl').value =
                banner.canonical_url ?? '';


            document.getElementById('ogTitle').value =
                banner.og_title ?? '';


            document.getElementById('ogDescription').value =
                banner.og_description ?? '';


            document.getElementById('ogType').value =
                banner.og_type ?? 'website';


            document.getElementById('robots').value =
                banner.robots ?? 'index, follow';


            document.getElementById('bannerStatus').value =
                banner.status ? '1' : '0';


            if (banner.image_url) {

                document.getElementById(
                    'currentBannerImage'
                ).innerHTML = `

                    <div class="mb-3">

                        <label>
                            Current Banner Image
                        </label>

                        <br>

                        <img
                            src="${banner.image_url}"
                            style="
                                max-width:300px;
                                max-height:160px;
                                border:1px solid #ddd;
                                padding:5px;
                            "
                        >

                    </div>

                `;

            } else {

                document.getElementById(
                    'currentBannerImage'
                ).innerHTML = '';

            }


            if (banner.og_image_url) {

                document.getElementById(
                    'currentOgImage'
                ).innerHTML = `

                    <div class="mb-3">

                        <label>
                            Current OG Image
                        </label>

                        <br>

                        <img
                            src="${banner.og_image_url}"
                            style="
                                max-width:200px;
                                max-height:120px;
                                border:1px solid #ddd;
                                padding:5px;
                            "
                        >

                    </div>

                `;

            } else {

                document.getElementById(
                    'currentOgImage'
                ).innerHTML = '';

            }


            document.getElementById(
                'bannerModalTitle'
            ).innerText =
                'Update Banner';


            document.getElementById(
                'saveButtonText'
            ).innerText =
                'Update Banner';


            $('#bannerModal').modal('show');

        })

        .catch(error => {

            console.error(
                'Edit Banner Error:',
                error
            );

            Swal.fire(
                'Error',
                error.message ||
                'Unable to load banner.',
                'error'
            );

        });

    }


    form.addEventListener('submit', function (e) {

        e.preventDefault();


        const bannerId =
            document.getElementById('bannerId').value;


        const formData =
            new FormData(form);


        let url;


        if (bannerId) {

            url =
                bannerUpdateUrl.replace(
                    '__ID__',
                    bannerId
                );

        } else {

            url =
                bannerStoreUrl;

        }


        fetch(url, {

            method: 'POST',

            body: formData,

            headers: {

                'X-Requested-With':
                    'XMLHttpRequest',

                'Accept':
                    'application/json'

            }

        })

        .then(async response => {

            const text =
                await response.text();

            let data;


            try {

                data =
                    JSON.parse(text);

            } catch (error) {

                console.error(
                    'Server Response:',
                    text
                );

                throw new Error(
                    'Server returned an invalid response.'
                );

            }


            if (!response.ok) {

                if (response.status === 422) {

                    let message =
                        data.message ||
                        'Validation failed.';


                    if (data.errors) {

                        const errors =
                            Object.values(
                                data.errors
                            ).flat();


                        if (errors.length) {

                            message =
                                errors.join('<br>');

                        }

                    }


                    throw new Error(message);

                }


                throw new Error(
                    data.message ||
                    'Unable to save banner.'
                );

            }


            return data;

        })

        .then(data => {

            if (data.success) {

                $('#bannerModal').modal('hide');


                Swal.fire({

                    icon: 'success',

                    title: 'Success',

                    text:
                        data.message ||
                        'Banner saved successfully.',

                    timer: 1500,

                    showConfirmButton: false

                })

                .then(() => {

                    location.reload();

                });

            } else {

                Swal.fire(
                    'Error',
                    data.message ||
                    'Unable to save banner.',
                    'error'
                );

            }

        })

        .catch(error => {

            console.error(
                'Save Banner Error:',
                error
            );


            Swal.fire({

                icon: 'error',

                title: 'Error',

                html:
                    error.message ||
                    'Something went wrong.'

            });

        });

    });


    function changeStatus(id, currentStatus) {

        if (!id) {

            Swal.fire(
                'Error',
                'Banner ID not found.',
                'error'
            );

            return;

        }


        const newStatus =
            currentStatus == 1
                ? 0
                : 1;


        const url =
            bannerStatusUrl.replace(
                '__ID__',
                id
            );


        fetch(url, {

            method: 'POST',

            headers: {

                'Content-Type':
                    'application/json',

                'X-CSRF-TOKEN':
                    document.querySelector(
                        'meta[name="csrf-token"]'
                    ).getAttribute(
                        'content'
                    ),

                'X-Requested-With':
                    'XMLHttpRequest',

                'Accept':
                    'application/json'

            },

            body: JSON.stringify({

                status:
                    newStatus

            })

        })

        .then(async response => {

            const text =
                await response.text();

            let data;


            try {

                data =
                    JSON.parse(text);

            } catch (error) {

                console.error(
                    'Server Response:',
                    text
                );

                throw new Error(
                    'Server returned an invalid response.'
                );

            }


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Unable to update status.'
                );

            }


            return data;

        })

        .then(data => {

            if (data.success) {

                Swal.fire({

                    icon: 'success',

                    title: 'Updated',

                    text:
                        data.message ||
                        'Banner status updated.',

                    timer: 1200,

                    showConfirmButton: false

                })

                .then(() => {

                    location.reload();

                });

            } else {

                Swal.fire(
                    'Error',
                    data.message ||
                    'Unable to update status.',
                    'error'
                );

            }

        })

        .catch(error => {

            console.error(
                'Status Error:',
                error
            );


            Swal.fire(
                'Error',
                error.message ||
                'Something went wrong.',
                'error'
            );

        });

    }


    function deleteBanner(id) {

        if (!id) {

            Swal.fire(
                'Error',
                'Banner ID not found.',
                'error'
            );

            return;

        }


        Swal.fire({

            title:
                'Delete Banner?',

            text:
                'This banner and its images will be permanently deleted.',

            icon:
                'warning',

            showCancelButton:
                true,

            confirmButtonText:
                'Yes, Delete',

            cancelButtonText:
                'Cancel',

            reverseButtons:
                true

        })

        .then(result => {

            if (!result.isConfirmed) {

                return;

            }


            const url =
                bannerDeleteUrl.replace(
                    '__ID__',
                    id
                );


            fetch(url, {

                method: 'DELETE',

                headers: {

                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).getAttribute(
                            'content'
                        ),

                    'X-Requested-With':
                        'XMLHttpRequest',

                    'Accept':
                        'application/json'

                }

            })

            .then(async response => {

                const text =
                    await response.text();

                let data;


                try {

                    data =
                        JSON.parse(text);

                } catch (error) {

                    console.error(
                        'Server Response:',
                        text
                    );

                    throw new Error(
                        'Server returned an invalid response.'
                    );

                }


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'Unable to delete banner.'
                    );

                }


                return data;

            })

            .then(data => {

                if (data.success) {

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

                    })

                    .then(() => {

                        location.reload();

                    });

                } else {

                    Swal.fire(
                        'Error',
                        data.message ||
                        'Unable to delete banner.',
                        'error'
                    );

                }

            })

            .catch(error => {

                console.error(
                    'Delete Banner Error:',
                    error
                );


                Swal.fire({

                    icon:
                        'error',

                    title:
                        'Error',

                    text:
                        error.message ||
                        'Something went wrong.'

                });

            });

        });

    }

});

</script>
@endsection