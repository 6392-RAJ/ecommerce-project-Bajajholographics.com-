@extends('admin.layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>Add Sub Category</h1>
            </div>


            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">

                        <a href="{{ route('subcategory.index') }}">
                            Sub Category
                        </a>

                    </li>

                    <li class="breadcrumb-item active">
                        Add Sub Category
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
                            Add Sub Category
                        </h3>
                    </div>
              
                    <form id="subCategoryForm"
                        action="{{ route('subcategory.store') }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="card-body">

                            <div class="form-group">

                                <label for="category_id">
                                    Category
                                </label>


                                <select name="category_id"
                                    id="category_id"
                                    class="form-control" required>

                                    <option value="">
                                        Select Category
                                    </option>


                                    @foreach($categories as $category)

                                        <option
                                            value="{{ $category->id }}"
                                        >

                                            {{ $category->name }}

                                        </option>

                                    @endforeach

                                </select>


                                <span
                                    class="text-danger error-category_id"
                                ></span>

                            </div>

                            <div class="form-group">

                                <label for="name">Sub Category Name</label>
                                <input type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    placeholder="Enter sub category name"
                                    required>

                                <span class="text-danger error-name"></span>

                            </div>

                            <div class="form-group">

                                <label for="slug">Slug</label>
                                <input
                                    type="text"
                                    name="slug"
                                    id="slug"
                                    class="form-control"
                                    placeholder="Slug will be generated automatically"
                                    required readonly>
                                <span
                                    class="text-danger error-slug"
                                ></span>

                            </div>

                            <div class="form-group">

                                <label for="description">Description</label>

                                <textarea
                                    name="description"
                                    id="description"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Enter description"
                                ></textarea>


                                <span
                                    class="text-danger error-description"
                                ></span>

                            </div>
                            <div class="form-group">

                                <label for="image">
                                    Image
                                </label>


                                <div class="custom-file">

                                    <input
                                        type="file"
                                        name="image"
                                        id="image"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg">

                                    <label
                                        class="custom-file-label"
                                        for="image">
                                        Choose image
                                    </label>

                                </div>


                                <small class="form-text text-danger">
                                    Allowed: PNG, JPG, JPEG |
                                    Maximum 5 MB
                                </small>

                                <span
                                    class="text-danger error-image"
                                ></span>

                            </div>

                            


                        </div>
                        <!-- SEO SECTION -->
                        <div class="card card-secondary">
                        
                            <div class="card-header">
                                <h3 class="card-title">
                                    SEO Settings
                                </h3>
                            </div>
                        
                            <div class="card-body">
                        
                                <!-- Image Alt -->
                                <div class="form-group">
                                    <label for="image_alt">
                                        Image Alt Text
                                    </label>
                        
                                    <input
                                        type="text"
                                        name="image_alt"
                                        id="image_alt"
                                        class="form-control"
                                        placeholder="Enter image alt text"
                                    >
                        
                                    <small class="text-muted">
                                        Describe the image for SEO and accessibility.
                                    </small>
                        
                                    <span class="text-danger error-image_alt"></span>
                                </div>
                        
                        
                                <!-- Meta Title -->
                                <div class="form-group">
                                    <label for="meta_title">
                                        Meta Title
                                    </label>
                        
                                    <input
                                        type="text"
                                        name="meta_title"
                                        id="meta_title"
                                        class="form-control"
                                        maxlength="255"
                                        placeholder="Enter meta title"
                                    >
                        
                                    <span class="text-danger error-meta_title"></span>
                                </div>
                        
                        
                                <!-- Meta Description -->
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
                                    ></textarea>
                        
                                    <span class="text-danger error-meta_description"></span>
                                </div>
                        
                        
                                <!-- Meta Keywords -->
                                <div class="form-group">
                                    <label for="meta_keywords">
                                        Meta Keywords
                                    </label>
                        
                                    <input
                                        type="text"
                                        name="meta_keywords"
                                        id="meta_keywords"
                                        class="form-control"
                                        placeholder="keyword 1, keyword 2, keyword 3"
                                    >
                        
                                    <span class="text-danger error-meta_keywords"></span>
                                </div>
                        
                        
                                <!-- Canonical URL -->
                                <div class="form-group">
                                    <label for="canonical_url">
                                        Canonical URL
                                    </label>
                        
                                    <input
                                        type="text"
                                        name="canonical_url"
                                        id="canonical_url"
                                        class="form-control"
                                        placeholder="https://example.com/sub-category/example"
                                    >
                        
                                    <span class="text-danger error-canonical_url"></span>
                                </div>
                        
                        
                                <hr>
                        
                        
                                <h5>
                                    <i class="fas fa-share-alt"></i>
                                    Open Graph / Social SEO
                                </h5>
                        
                        
                                <!-- OG Title -->
                                <div class="form-group">
                                    <label for="og_title">
                                        OG Title
                                    </label>
                        
                                    <input
                                        type="text"
                                        name="og_title"
                                        id="og_title"
                                        class="form-control"
                                        placeholder="Enter Open Graph title"
                                    >
                        
                                    <span class="text-danger error-og_title"></span>
                                </div>
                        
                        
                                <!-- OG Description -->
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
                                    ></textarea>
                        
                                    <span class="text-danger error-og_description"></span>
                                </div>
                        
                        
                                <!-- OG Image -->
                                <div class="form-group">
                        
                                    <label for="og_image">
                                        OG Image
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
                                            Choose OG image
                                        </label>
                        
                                    </div>
                        
                                    <small class="form-text text-muted">
                                        Recommended social sharing image.
                                        Maximum 5 MB.
                                    </small>
                        
                                    <span class="text-danger error-og_image"></span>
                        
                                </div>
                        
                        
                                <!-- OG Type -->
                                <div class="form-group">
                        
                                    <label for="og_type">
                                        OG Type
                                    </label>
                        
                                    <select
                                        name="og_type"
                                        id="og_type"
                                        class="form-control"
                                    >
                        
                                        <option value="website">
                                            website
                                        </option>
                        
                                        <option value="article">
                                            article
                                        </option>
                        
                                    </select>
                        
                                    <span class="text-danger error-og_type"></span>
                        
                                </div>
                        
                        
                                <!-- Robots -->
                                <div class="form-group">
                        
                                    <label for="robots">
                                        Robots
                                    </label>
                        
                                    <select
                                        name="robots"
                                        id="robots"
                                        class="form-control"
                                    >
                        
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
                        
                                    <span class="text-danger error-robots"></span>
                        
                                </div>
                                <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status"
                                    id="status"
                                    class="form-control"
                                    required>

                                    <option value="1">
                                        Active
                                    </option>

                                    <option value="0">
                                        Inactive
                                    </option>

                                </select>

                                <span class="text-danger error-status"></span>

                            </div>
                        
                            </div>
                        
                        </div>

                        <div class="card-footer">
                            <button
                                type="submit"
                                class="btn btn-primary"
                                id="saveSubCategory">

                                <i class="fas fa-save"></i>
                                Save Sub Category
                            </button>


                            <a href="{{ route('subcategory.index') }}"
                                class="btn btn-secondary">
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
const form =document.getElementById('subCategoryForm');
const button =document.getElementById('saveSubCategory');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData =new FormData(form);


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Saving...';


        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With':
                    'XMLHttpRequest',
                'Accept':
                    'application/json'
            }
        })


        .then(async function (response) {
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


        .then(function (data) {
            console.log(
                'Response:',data);


            if (data.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Added Successfully!',
                    text:data.message ||'Sub Category added successfully.',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                }).then(function () {
                    window.location.href =
                        "{{ route('subcategory.index') }}";
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text:
                        data.message ||
                        'Sub Category could not be added.'
                });
            }
        })

        .catch(function (error) {
            console.error(
                'Save Error:',
                error
            );
            if (error.status === 422 &&
                error.data &&
                error.data.errors) {

                let html = '';

                Object.values(
                    error.data.errors
                ).forEach(function (errors) {
                    errors.forEach(function (message) {
                        html +=
                            '<div>' +
                            message +
                            '</div>';

                    });
                });


                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: html
                });

                return;

            }


            Swal.fire({
                icon: 'error',
                title: 'Error',
                text:
                    error.data &&
                    error.data.message
                        ? error.data.message
                        : 'Unable to add sub category.'
            });
        })

        .finally(function () {
            button.disabled = false;

            button.innerHTML =
                '<i class="fas fa-save"></i> Save Sub Category';

        });

    });

    const imageInput =
        document.getElementById('image');


    if (imageInput) {

        imageInput.addEventListener(
            'change',
            function () {

                const label =
                    this.nextElementSibling;


                if (this.files.length > 0) {

                    label.textContent =
                        this.files[0].name;

                } else {

                    label.textContent =
                        'Choose image';

                }

            }
        );

    }

});

document.addEventListener('DOMContentLoaded', function () {

    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    if (!nameInput || !slugInput) {
        return;
    }

    nameInput.addEventListener('input', function () {

        let slug = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        slugInput.value = slug;
    });

});

</script>

@endsection