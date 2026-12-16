@extends('admin.layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1>Edit Sub Category</h1>

            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ route('subcategory.index') }}">
                            Sub Category
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Edit Sub Category
                    </li>

                </ol>

            </div>

        </div>

    </div>

</section>


<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-8">

                <div class="card card-primary">

                    <div class="card-header">

                        <h3 class="card-title">
                            Edit Sub Category
                        </h3>

                    </div>


                    <form
                        id="subCategoryEditForm"
                        action="{{ route('subcategory.update', $subCategory->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        @csrf


                        <div class="card-body">


                            <!-- CATEGORY -->

                            <div class="form-group">

                                <label for="category_id">
                                    Category
                                </label>

                                <select
                                    name="category_id"
                                    id="category_id"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        Select Category
                                    </option>

                                    @foreach($categories as $category)

                                        <option
                                            value="{{ $category->id }}"
                                            {{ $subCategory->category_id == $category->id ? 'selected' : '' }}
                                        >
                                            {{ $category->name }}
                                        </option>

                                    @endforeach

                                </select>

                                <span class="text-danger error-category_id"></span>

                            </div>


                            <!-- NAME -->

                            <div class="form-group">

                                <label for="name">
                                    Sub Category Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    value="{{ $subCategory->name }}"
                                    placeholder="Enter sub category name"
                                    required
                                >

                                <span class="text-danger error-name"></span>

                            </div>


                            <!-- SLUG -->

                            <div class="form-group">

                                <label for="slug">
                                    Slug
                                </label>

                                <input
                                    type="text"
                                    name="slug"
                                    id="slug"
                                    class="form-control"
                                    value="{{ $subCategory->slug }}"
                                    placeholder="Slug will be generated automatically"
                                    readonly
                                >

                                <small class="form-text text-muted">
                                    Slug is automatically generated from Sub Category Name.
                                </small>

                                <span class="text-danger error-slug"></span>

                            </div>


                            <!-- DESCRIPTION -->

                            <div class="form-group">

                                <label for="description">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Enter description"
                                >{{ $subCategory->description }}</textarea>

                                <span class="text-danger error-description"></span>

                            </div>


                            <!-- CURRENT MAIN IMAGE -->

                            <div class="form-group">

                                <label>
                                    Current Image
                                </label>

                                <div class="mt-2">

                                    @if(!empty($subCategory->image))

                                        <img
                                            src="{{ env('FRONTEND_URL') }}/sub_category/{{ $subCategory->image }}"
                                            width="120"
                                            height="120"
                                            style="
                                                object-fit:cover;
                                                border:1px solid #ddd;
                                                border-radius:5px;
                                                padding:3px;
                                            "
                                            alt="{{ $subCategory->image_alt ?: $subCategory->name }}"
                                        >

                                    @else

                                        <div class="text-muted">
                                            No Image Available
                                        </div>

                                    @endif

                                </div>

                            </div>


                            <!-- CHANGE MAIN IMAGE -->

                            <div class="form-group">

                                <label for="image">
                                    Change Image
                                </label>

                                <div class="custom-file">

                                    <input
                                        type="file"
                                        name="image"
                                        id="image"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg,.webp"
                                    >

                                    <label
                                        class="custom-file-label"
                                        for="image"
                                    >
                                        Choose new image
                                    </label>

                                </div>

                                <small class="form-text text-muted">
                                    Allowed: PNG, JPG, JPEG, WEBP | Maximum 5 MB
                                </small>

                                <span class="text-danger error-image"></span>

                            </div>


                            <!-- IMAGE ALT -->

                            <div class="form-group">

                                <label for="image_alt">
                                    Image Alt Text
                                </label>

                                <input
                                    type="text"
                                    name="image_alt"
                                    id="image_alt"
                                    class="form-control"
                                    value="{{ $subCategory->image_alt }}"
                                    placeholder="Enter image alt text"
                                >

                                <small class="form-text text-muted">
                                    Used for image SEO and accessibility.
                                </small>

                                <span class="text-danger error-image_alt"></span>

                            </div>


                            <hr>


                            <!-- SEO SECTION -->

                            <div class="card card-secondary">

                                <div class="card-header">

                                    <h3 class="card-title">
                                        <i class="fas fa-search"></i>
                                        SEO Settings
                                    </h3>

                                </div>


                                <div class="card-body">


                                    <!-- META TITLE -->

                                    <div class="form-group">

                                        <label for="meta_title">
                                            Meta Title
                                        </label>

                                        <input
                                            type="text"
                                            name="meta_title"
                                            id="meta_title"
                                            class="form-control"
                                            value="{{ $subCategory->meta_title }}"
                                            maxlength="255"
                                            placeholder="Enter meta title"
                                        >

                                        <small class="form-text text-muted">
                                            SEO title for search engines.
                                        </small>

                                        <span class="text-danger error-meta_title"></span>

                                    </div>


                                    <!-- META DESCRIPTION -->

                                    <div class="form-group">

                                        <label for="meta_description">
                                            Meta Description
                                        </label>

                                        <textarea
                                            name="meta_description"
                                            id="meta_description"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Enter meta description"
                                        >{{ $subCategory->meta_description }}</textarea>

                                        <small class="form-text text-muted">
                                            Description shown by search engines.
                                        </small>

                                        <span class="text-danger error-meta_description"></span>

                                    </div>


                                    <!-- META KEYWORDS -->

                                    <div class="form-group">

                                        <label for="meta_keywords">
                                            Meta Keywords
                                        </label>

                                        <input
                                            type="text"
                                            name="meta_keywords"
                                            id="meta_keywords"
                                            class="form-control"
                                            value="{{ $subCategory->meta_keywords }}"
                                            placeholder="keyword 1, keyword 2, keyword 3"
                                        >

                                        <span class="text-danger error-meta_keywords"></span>

                                    </div>


                                    <!-- CANONICAL URL -->

                                    <div class="form-group">

                                        <label for="canonical_url">
                                            Canonical URL
                                        </label>

                                        <input
                                            type="text"
                                            name="canonical_url"
                                            id="canonical_url"
                                            class="form-control"
                                            value="{{ $subCategory->canonical_url }}"
                                            placeholder="https://example.com/sub-category/example"
                                        >

                                        <span class="text-danger error-canonical_url"></span>

                                    </div>


                                    <hr>


                                    <h5 class="mb-3">

                                        <i class="fas fa-share-alt"></i>
                                        Open Graph / Social SEO

                                    </h5>


                                    <!-- OG TITLE -->

                                    <div class="form-group">

                                        <label for="og_title">
                                            OG Title
                                        </label>

                                        <input
                                            type="text"
                                            name="og_title"
                                            id="og_title"
                                            class="form-control"
                                            value="{{ $subCategory->og_title }}"
                                            placeholder="Enter Open Graph title"
                                        >

                                        <span class="text-danger error-og_title"></span>

                                    </div>


                                    <!-- OG DESCRIPTION -->

                                    <div class="form-group">

                                        <label for="og_description">
                                            OG Description
                                        </label>

                                        <textarea
                                            name="og_description"
                                            id="og_description"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Enter Open Graph description"
                                        >{{ $subCategory->og_description }}</textarea>

                                        <span class="text-danger error-og_description"></span>

                                    </div>


                                    <!-- CURRENT OG IMAGE -->

                                    <div class="form-group">

                                        <label>
                                            Current OG Image
                                        </label>

                                        <div class="mt-2">

                                            @if(!empty($subCategory->og_image))

                                                <img
                                                    src="{{ env('FRONTEND_URL') }}/sub_category/{{ $subCategory->og_image }}"
                                                    width="150"
                                                    height="90"
                                                    style="
                                                        object-fit:cover;
                                                        border:1px solid #ddd;
                                                        border-radius:5px;
                                                        padding:3px;
                                                    "
                                                    alt="{{ $subCategory->og_title ?: $subCategory->name }}"
                                                >

                                            @else

                                                <div class="text-muted">
                                                    No OG Image Available
                                                </div>

                                            @endif

                                        </div>

                                    </div>


                                    <!-- CHANGE OG IMAGE -->

                                    <div class="form-group">

                                        <label for="og_image">
                                            Change OG Image
                                        </label>

                                        <div class="custom-file">

                                            <input
                                                type="file"
                                                name="og_image"
                                                id="og_image"
                                                class="custom-file-input"
                                                accept=".png,.jpg,.jpeg,.webp"
                                            >

                                            <label
                                                class="custom-file-label"
                                                for="og_image"
                                            >
                                                Choose new OG image
                                            </label>

                                        </div>

                                        <small class="form-text text-muted">
                                            Allowed: PNG, JPG, JPEG, WEBP | Maximum 5 MB
                                        </small>

                                        <span class="text-danger error-og_image"></span>

                                    </div>


                                    <!-- OG TYPE -->

                                    <div class="form-group">

                                        <label for="og_type">
                                            OG Type
                                        </label>

                                        <select
                                            name="og_type"
                                            id="og_type"
                                            class="form-control"
                                        >

                                            <option
                                                value="website"
                                                {{ $subCategory->og_type == 'website' ? 'selected' : '' }}
                                            >
                                                website
                                            </option>

                                            <option
                                                value="article"
                                                {{ $subCategory->og_type == 'article' ? 'selected' : '' }}
                                            >
                                                article
                                            </option>

                                        </select>

                                        <span class="text-danger error-og_type"></span>

                                    </div>


                                    <!-- ROBOTS -->

                                    <div class="form-group">

                                        <label for="robots">
                                            Robots
                                        </label>

                                        <select
                                            name="robots"
                                            id="robots"
                                            class="form-control"
                                        >

                                            <option
                                                value="index, follow"
                                                {{ $subCategory->robots == 'index, follow' ? 'selected' : '' }}
                                            >
                                                index, follow
                                            </option>

                                            <option
                                                value="noindex, follow"
                                                {{ $subCategory->robots == 'noindex, follow' ? 'selected' : '' }}
                                            >
                                                noindex, follow
                                            </option>

                                            <option
                                                value="index, nofollow"
                                                {{ $subCategory->robots == 'index, nofollow' ? 'selected' : '' }}
                                            >
                                                index, nofollow
                                            </option>

                                            <option
                                                value="noindex, nofollow"
                                                {{ $subCategory->robots == 'noindex, nofollow' ? 'selected' : '' }}
                                            >
                                                noindex, nofollow
                                            </option>

                                        </select>

                                        <span class="text-danger error-robots"></span>

                                    </div>


                                </div>

                            </div>


                            <!-- STATUS -->

                            <div class="form-group">

                                <label for="status">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-control"
                                    required
                                >

                                    <option
                                        value="1"
                                        {{ $subCategory->status == 1 ? 'selected' : '' }}
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="0"
                                        {{ $subCategory->status == 0 ? 'selected' : '' }}
                                    >
                                        Inactive
                                    </option>

                                </select>

                                <span class="text-danger error-status"></span>

                            </div>


                        </div>


                        <div class="card-footer">

                            <button
                                type="submit"
                                class="btn btn-primary"
                                id="updateSubCategory"
                            >

                                <i class="fas fa-save"></i>
                                Update Sub Category

                            </button>


                            <a
                                href="{{ route('subcategory.index') }}"
                                class="btn btn-secondary"
                            >
                                Back
                            </a>

                        </div>


                    </form>

                </div>

            </div>

        </div>

    </div>

</section>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const form =
        document.getElementById('subCategoryEditForm');

    const button =
        document.getElementById('updateSubCategory');


    if (!form) {

        console.error('FORM NOT FOUND');

        return;
    }



    form.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();


            const formData =
                new FormData(form);


            button.disabled =
                true;


            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Updating...';


            fetch(
                form.action,
                {
                    method: 'POST',

                    body: formData,

                    headers: {

                        'X-Requested-With':
                            'XMLHttpRequest',

                        'Accept':
                            'application/json'

                    }

                }
            )


            .then(
                async function (response) {

                    const data =
                        await response.json();


                    console.log(
                        'Update Response:',
                        data
                    );


                    if (!response.ok) {

                        throw {

                            status:
                                response.status,

                            data:
                                data

                        };

                    }


                    return data;

                }
            )


            .then(
                function (data) {

                    if (
                        data.status === true
                    ) {

                        Swal.fire({

                            icon:
                                'success',

                            title:
                                'Updated Successfully!',

                            text:
                                data.message ||
                                'Sub Category updated successfully.',

                            confirmButtonText:
                                'OK'

                        }).then(
                            function (result) {

                                if (
                                    result.isConfirmed
                                ) {

                                    window.location.href =
                                        "{{ route('subcategory.index') }}";

                                }

                            }
                        );

                    }


                    else {

                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Update Failed',

                            text:
                                data.message ||
                                'Sub Category could not be updated.'

                        });

                    }

                }
            )

            .catch(
                function (error) {

                    console.error(
                        'Update Error:',
                        error
                    );


                    if (
                        error.status === 409 &&
                        error.data &&
                        error.data.message
                    ) {

                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'Already Saved',

                            text:
                                error.data.message,

                            confirmButtonText:
                                'OK'

                        });

                        return;
                    }



                    if (
                        error.status === 422 &&
                        error.data &&
                        error.data.errors
                    ) {

                        let html =
                            '';


                        Object.values(
                            error.data.errors
                        ).forEach(
                            function (errors) {

                                errors.forEach(
                                    function (message) {

                                        html +=
                                            '<div>' +
                                            message +
                                            '</div>';

                                    }
                                );

                            }
                        );


                        Swal.fire({

                            icon:
                                'error',

                            title:
                                'Validation Error',

                            html:
                                html

                        });


                        return;
                    }

                    Swal.fire({

                        icon:
                            'error',

                        title:
                            'Error',

                        text:
                            error.data &&
                            error.data.message

                                ? error.data.message

                                : 'Unable to update sub category.'

                    });

                }
            )


            .finally(
                function () {

                    button.disabled =
                        false;


                    button.innerHTML =
                        '<i class="fas fa-save"></i> Update Sub Category';

                }
            );

        }
    );


    const imageInput =
        document.getElementById('image');


    if (imageInput) {

        imageInput.addEventListener(
            'change',
            function () {

                const label =
                    this.nextElementSibling;


                if (
                    this.files.length > 0
                ) {

                    label.textContent =
                        this.files[0].name;

                }

                else {

                    label.textContent =
                        'Choose new image';

                }

            }
        );

    }


    const ogImageInput =
        document.getElementById('og_image');


    if (ogImageInput) {

        ogImageInput.addEventListener(
            'change',
            function () {

                const label =
                    this.nextElementSibling;


                if (
                    this.files.length > 0
                ) {

                    label.textContent =
                        this.files[0].name;

                }

                else {

                    label.textContent =
                        'Choose new OG image';

                }

            }
        );

    }

});

</script>


@endsection