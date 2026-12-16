@extends('admin.layouts.app')

@section('content')

<style>

    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #28a745;
        border-color: #28a745;
    }

    .statusText {
        font-weight: 600;
    }

    .current-image {
        max-width: 120px;
        max-height: 100px;
        border: 1px solid #ddd;
        padding: 4px;
        border-radius: 4px;
    }

    .image-preview-box {
        margin-top: 10px;
    }

    .sub-sub-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
    }

    .sub-sub-pagination .page-link {
        min-width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #007bff;
    }

    .sub-sub-pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: #fff;
    }

    .sub-sub-pagination svg {
        width: 16px !important;
        height: 16px !important;
    }


</style>

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1>Sub Sub Category</h1>

            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ url('/admin') }}">
                            Home
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Sub Sub Category
                    </li>

                </ol>

            </div>

        </div>

    </div>

</section>


<section class="content">

    <div class="container-fluid">

        <div class="card">

            <!-- Card Header -->
            <div class="card-header">

                <div class="row">

                    <div class="col-md-6">

                        <h3 class="card-title">
                            Sub Sub Category List
                        </h3>

                    </div>


                    <div class="col-md-6 text-right">

                        <a href="{{ route('subsub_category.export', request()->query()) }}"
                           class="btn btn-success">
                            <i class="fas fa-file-excel"></i>
                            Export All Excel
                        </a>
                    
                        @if(auth('admin')->user()->hasPermission('subsub_category.create'))
                            <button type="button" class="btn btn-primary"
                                onclick="openAddModal()">
                                <i class="fas fa-plus"></i>
                                Add Sub Sub Category
                            </button>
                        @endif
                    
                    </div>

                </div>

            </div>


            <!-- Card Body -->
            <div class="card-body">

                <div class="table-responsive">
                    <form method="GET" action="{{ route('subsub_category.index') }}" class="mb-4">
                        <div class="row">
                
                            <div class="col-md-3">
                                <label>Category</label>
                                <select name="category_id" id="filter_category_id" class="form-control">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                
                            <div class="col-md-3">
                                <label>Sub Category</label>
                                <select name="sub_category_id" id="filter_sub_category_id" class="form-control">
                                    <option value="">All Sub Categories</option>
                                    @foreach($filterSubCategories as $sub)
                                        <option value="{{ $sub->id }}"
                                            data-category="{{ $sub->category_id }}"
                                            {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                
                            <div class="col-md-3">
                                <label>Sub Sub Category</label>
                                <input type="text" name="search"
                                       class="form-control"
                                       placeholder="Search sub sub category"
                                       value="{{ request('search') }}">
                            </div>
                
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary mr-2">
                                    Filter
                                </button>
                                <a href="{{ route('subsub_category.index') }}"
                                   class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>
                
                        </div>
                    </form>
                    <table id="subSubCategoryTable"
                        class="table table-bordered table-striped">

                        <thead>

                            <tr>
                                <th width="60">ID</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th> Name</th>
                                <th>Slug</th>
                                <th width="120">Status</th>
                                <th width="140">Action</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($subSubCategories as $row)

                                <tr id="row-{{ $row->id }}">

                                    <td>
                                        {{ $row->id }}
                                    </td>


                                    <td>
                                        {{ $row->category_name ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $row->sub_category_name ?? '-' }}
                                    </td>


                                    <td class="nameColumn">
                                        {{ $row->name }}
                                    </td>


                                    <td class="slugColumn">
                                        {{ $row->slug }}
                                    </td>

                                    <td>

                                        <div class="custom-control custom-switch">

                                            <input
                                                type="checkbox"
                                                class="custom-control-input subSubCategoryStatusSwitch"
                                                id="status{{ $row->id }}"
                                                data-id="{{ $row->id }}"
                                                data-status="{{ $row->status }}"
                                                {{ $row->status == 1 ? 'checked' : '' }}
                                            >

                                            <label
                                                class="custom-control-label"
                                                for="status{{ $row->id }}">
                                            </label>


                                            <span
                                                class="statusText ml-2"
                                                id="statusText{{ $row->id }}">

                                                {{ $row->status == 1 ? 'Active' : 'Inactive' }}

                                            </span>

                                        </div>

                                    </td>


                                    <!-- Action -->
                                    <td>
                                    @if(auth('admin')->user()->hasPermission('subsub_category.edit'))
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning editSubSubCategory"
                                            data-id="{{ $row->id }}">

                                            <i class="fas fa-edit"></i>

                                        </button>
                                    @endif
                                    @if(auth('admin')->user()->hasPermission('subsub_category.delete'))
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger deleteSubSubCategory"
                                            data-id="{{ $row->id }}">

                                            <i class="fas fa-trash"></i>

                                        </button>
                                    @endif
                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="text-center">

                                        No Sub Sub Category found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    
                        <small class="text-muted mb-2">
                            Showing {{ $subSubCategories->firstItem() ?? 0 }}
                            to {{ $subSubCategories->lastItem() ?? 0 }}
                            of {{ $subSubCategories->total() }} sub sub categories
                        </small>
                    
                        <div class="sub-sub-pagination">
                            {{ $subSubCategories->links('pagination::bootstrap-4') }}
                        </div>
                    
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>



<!-- ========================================================= -->
<!-- ADD / EDIT MODAL -->
<!-- ========================================================= -->

<div
    class="modal fade"
    id="subSubCategoryModal"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div
        class="modal-dialog modal-xl"
        role="document">

        <div class="modal-content">


            <!-- Modal Header -->
            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalTitle">

                    Add Sub Sub Category

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>
                        &times;
                    </span>

                </button>

            </div>



            <!-- Modal Body -->
            <div class="modal-body">

                <form
                    id="subSubCategoryForm"
                    enctype="multipart/form-data">

                    @csrf


                    <input
                        type="hidden"
                        id="editId"
                        name="edit_id"
                        value="">



                    <!-- ================================================= -->
                    <!-- BASIC INFORMATION -->
                    <!-- ================================================= -->

                    <h5 class="mb-3">

                        <i class="fas fa-info-circle"></i>

                        Basic Information

                    </h5>


                    <div class="row">


                        <!-- Category -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Category
                                    <span class="text-danger">*</span>
                                </label>


                                <select
                                    class="form-control"
                                    id="category_id"
                                    name="category_id">

                                    <option value="">
                                        Select Category
                                    </option>


                                    @foreach($categories as $category)

                                        <option
                                            value="{{ $category->id }}">

                                            {{ $category->name }}

                                        </option>

                                    @endforeach

                                </select>


                                <span
                                    class="text-danger small"
                                    id="categoryError">
                                </span>

                            </div>

                        </div>



                        <!-- Sub Category -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Sub Category
                                    <span class="text-danger">*</span>
                                </label>


                                <select
                                    class="form-control"
                                    id="sub_category_id"
                                    name="sub_category_id"
                                    disabled>

                                    <option value="">
                                        Select Sub Category
                                    </option>

                                </select>


                                <span
                                    class="text-danger small"
                                    id="subCategoryError">
                                </span>

                            </div>

                        </div>



                        <!-- Name -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Sub Sub Category
                                    <span class="text-danger">*</span>
                                </label>


                                <input
                                    type="text"
                                    class="form-control"
                                    id="sub_sub_category_name"
                                    name="name"
                                    placeholder="Enter Sub Sub Category" autocomplete="off">


                                <span
                                    class="text-danger small"
                                    id="nameError">
                                </span>

                            </div>

                        </div>



                        <!-- Slug -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Slug
                                </label>


                                <input
                                    type="text"
                                    class="form-control"
                                    id="slug"
                                    name="slug"
                                    placeholder="Auto generated" readonly>


                            </div>

                        </div>



                        <!-- Description -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    Description
                                </label>


                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="4"
                                    placeholder="Enter description"></textarea>

                            </div>

                        </div>

                    </div>



                    <hr>



                    <!-- ================================================= -->
                    <!-- IMAGE INFORMATION -->
                    <!-- ================================================= -->

                    <h5 class="mb-3">

                        <i class="fas fa-image"></i>

                        Image Information

                    </h5>


                    <div class="row">


                        <!-- Image -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Image
                                </label>


                                <input
                                    type="file"
                                    class="form-control"
                                    id="image"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.webp,.svg">


                                <small class="text-muted">

                                    JPG, JPEG, PNG, WEBP or SVG

                                </small>


                                <div
                                    id="imagePreview"
                                    class="image-preview-box">
                                </div>

                            </div>

                        </div>



                        <!-- Image Alt -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Image Alt
                                </label>


                                <input
                                    type="text"
                                    class="form-control"
                                    id="image_alt"
                                    name="image_alt"
                                    placeholder="Enter image alt text">

                            </div>

                        </div>

                    </div>



                    <hr>



                    <!-- ================================================= -->
                    <!-- SEO INFORMATION -->
                    <!-- ================================================= -->

                    <h5 class="mb-3">

                        <i class="fas fa-search"></i>

                        SEO Information

                    </h5>


                    <div class="row">


                        <!-- Meta Title -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    Meta Title
                                </label>


                                <input
                                    type="text"
                                    class="form-control"
                                    id="meta_title"
                                    name="meta_title"
                                    placeholder="Enter meta title">

                            </div>

                        </div>



                        <!-- Meta Description -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    Meta Description
                                </label>


                                <textarea
                                    class="form-control"
                                    id="meta_description"
                                    name="meta_description"
                                    rows="3"
                                    placeholder="Enter meta description"></textarea>

                            </div>

                        </div>



                        <!-- Meta Keywords -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    Meta Keywords
                                </label>


                                <textarea
                                    class="form-control"
                                    id="meta_keywords"
                                    name="meta_keywords"
                                    rows="2"
                                    placeholder="keyword1, keyword2, keyword3"></textarea>

                            </div>

                        </div>



                        <!-- Canonical URL -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    Canonical URL
                                </label>


                                <input
                                    type="text"
                                    class="form-control"
                                    id="canonical_url"
                                    name="canonical_url"
                                    placeholder="https://example.com/...">

                            </div>

                        </div>

                    </div>



                    <hr>



                    <!-- ================================================= -->
                    <!-- OPEN GRAPH -->
                    <!-- ================================================= -->

                    <h5 class="mb-3">

                        <i class="fas fa-share-alt"></i>

                        Open Graph Information

                    </h5>


                    <div class="row">


                        <!-- OG Title -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    OG Title
                                </label>


                                <input
                                    type="text"
                                    class="form-control"
                                    id="og_title"
                                    name="og_title"
                                    placeholder="Enter OG title">

                            </div>

                        </div>



                        <!-- OG Type -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    OG Type
                                </label>


                                <select
                                    class="form-control"
                                    id="og_type"
                                    name="og_type">

                                    <option value="website">
                                        Website
                                    </option>

                                    <option value="article">
                                        Article
                                    </option>

                                    <option value="product">
                                        Product
                                    </option>

                                </select>

                            </div>

                        </div>



                        <!-- OG Description -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    OG Description
                                </label>


                                <textarea
                                    class="form-control"
                                    id="og_description"
                                    name="og_description"
                                    rows="3"
                                    placeholder="Enter OG description"></textarea>

                            </div>

                        </div>



                        <!-- OG Image -->
                        <div class="col-md-12">

                            <div class="form-group">

                                <label>
                                    OG Image
                                </label>


                                <input
                                    type="file"
                                    class="form-control"
                                    id="og_image"
                                    name="og_image"
                                    accept=".jpg,.jpeg,.png,.webp">


                                <div
                                    id="ogImagePreview"
                                    class="image-preview-box">
                                </div>

                            </div>

                        </div>

                    </div>



                    <hr>



                    <!-- ================================================= -->
                    <!-- ROBOTS AND STATUS -->
                    <!-- ================================================= -->

                    <h5 class="mb-3">

                        <i class="fas fa-cog"></i>

                        Search Engine Settings

                    </h5>


                    <div class="row">


                        <!-- Robots -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Robots
                                </label>


                                <select
                                    class="form-control"
                                    id="robots"
                                    name="robots">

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



                        <!-- Status -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Status
                                </label>


                                <select
                                    class="form-control"
                                    id="status"
                                    name="status">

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


                </form>

            </div>



            <!-- Modal Footer -->
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Close

                </button>


                <button
                    type="button"
                    class="btn btn-primary"
                    id="saveSubSubCategory">

                    Save

                </button>

            </div>

        </div>

    </div>

</div>



<!-- ========================================================= -->
<!-- JAVASCRIPT -->
<!-- ========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', function () {


    /* =========================================================
       CSRF
    ========================================================= */

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');



    /* =========================================================
       LARAVEL GENERATED ROUTES
       This automatically includes /test_holographic
    ========================================================= */

    const routes = {

        store: @json(route('subsub_category.store')),

        edit: @json(
            route(
                'subsub_category.edit',
                ['id' => '__ID__']
            )
        ),

        update: @json(
            route(
                'subsub_category.update',
                ['id' => '__ID__']
            )
        ),

        destroy: @json(
            route(
                'subsub_category.destroy',
                ['id' => '__ID__']
            )
        ),

        status: @json(
            route(
                'subsub_category.status',
                ['id' => '__ID__']
            )
        ),

        subcategories: @json(
            route(
                'subsub_category.subcategories',
                ['category_id' => '__CATEGORY_ID__']
            )
        )

    };


    console.log('Sub Sub Category Routes:', routes);



    /* =========================================================
       ELEMENTS
    ========================================================= */

    const categorySelect =
        document.getElementById('category_id');

    const subCategorySelect =
        document.getElementById('sub_category_id');

    const form =
        document.getElementById('subSubCategoryForm');

    const saveButton =
        document.getElementById('saveSubSubCategory');



    /* =========================================================
       GET SUB CATEGORY URL
    ========================================================= */

    function getSubCategoriesUrl(categoryId) {

        return routes.subcategories.replace(
            '__CATEGORY_ID__',
            categoryId
        );

    }



    /* =========================================================
       GET EDIT URL
    ========================================================= */

    function getEditUrl(id) {

        return routes.edit.replace(
            '__ID__',
            id
        );

    }



    /* =========================================================
       GET UPDATE URL
    ========================================================= */

    function getUpdateUrl(id) {

        return routes.update.replace(
            '__ID__',
            id
        );

    }



    /* =========================================================
       GET DELETE URL
    ========================================================= */

    function getDeleteUrl(id) {

        return routes.destroy.replace(
            '__ID__',
            id
        );

    }



    /* =========================================================
       GET STATUS URL
    ========================================================= */

    function getStatusUrl(id) {

        return routes.status.replace(
            '__ID__',
            id
        );

    }



    /* =========================================================
       CATEGORY CHANGE
    ========================================================= */

    categorySelect.addEventListener(
        'change',
        function () {

            const categoryId = this.value;


            subCategorySelect.innerHTML =
                '<option value="">Select Sub Category</option>';

            subCategorySelect.disabled = true;


            if (!categoryId) {

                return;

            }


            fetch(
                getSubCategoriesUrl(categoryId),
                {
                    method: 'GET',

                    headers: {

                        'X-Requested-With':
                            'XMLHttpRequest',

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

                if (!data.status) {

                    Swal.fire(
                        'Error',
                        data.message ||
                        'Unable to load Sub Categories.',
                        'error'
                    );

                    return;

                }


                if (
                    !data.data ||
                    data.data.length === 0
                ) {

                    subCategorySelect.innerHTML =
                        '<option value="">No Sub Category found</option>';

                    return;

                }


                data.data.forEach(
                    function (subCategory) {

                        const option =
                            document.createElement(
                                'option'
                            );


                        option.value =
                            subCategory.id;


                        option.textContent =
                            subCategory.name;


                        subCategorySelect.appendChild(
                            option
                        );

                    }
                );


                subCategorySelect.disabled = false;

            })

            .catch(error => {

                console.error(
                    'Sub Category Error:',
                    error
                );


                Swal.fire(
                    'Error',
                    error.message ||
                    'Unable to load Sub Categories.',
                    'error'
                );

            });

        }
    );



    /* =========================================================
       SAVE / UPDATE
    ========================================================= */

    saveButton.addEventListener(
        'click',
        function () {

            clearErrors();


            const id =
                document.getElementById(
                    'editId'
                ).value;


            const categoryId =
                categorySelect.value;


            const subCategoryId =
                subCategorySelect.value;


            const name =
                document.getElementById(
                    'sub_sub_category_name'
                ).value.trim();


            let hasError = false;


            /* Validation */

            if (!categoryId) {

                document.getElementById(
                    'categoryError'
                ).textContent =
                    'Please select Category.';

                hasError = true;

            }


            if (!subCategoryId) {

                document.getElementById(
                    'subCategoryError'
                ).textContent =
                    'Please select Sub Category.';

                hasError = true;

            }


            if (!name) {

                document.getElementById(
                    'nameError'
                ).textContent =
                    'Please enter Sub Sub Category.';

                hasError = true;

            }


            if (hasError) {

                return;

            }



            /* URL */

            let url =
                routes.store;


            if (id) {

                url =
                    getUpdateUrl(id);

            }



            /* FormData */

            const formData =
                new FormData(form);


            /*
             * Laravel route receives the form data.
             */

            if (id) {

                formData.append(
                    '_method',
                    'POST'
                );

            }



            saveButton.disabled = true;


            saveButton.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Saving...';



            fetch(
                url,
                {
                    method: 'POST',

                    headers: {

                        'X-CSRF-TOKEN':
                            csrfToken,

                        'X-Requested-With':
                            'XMLHttpRequest',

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

                if (!data.status) {

                    Swal.fire(
                        'Error',
                        data.message ||
                        'Something went wrong.',
                        'error'
                    );

                    return;

                }


                $('#subSubCategoryModal')
                    .modal('hide');


                Swal.fire({

                    icon: 'success',

                    title: 'Success',

                    text: data.message,

                    timer: 1500,

                    showConfirmButton: false

                })
                .then(() => {

                    location.reload();

                });

            })

            .catch(error => {

                console.error(
                    'Save Error:',
                    error
                );


                if (
                    error.data &&
                    error.data.errors
                ) {

                    const errors =
                        error.data.errors;


                    if (errors.category_id) {

                        document.getElementById(
                            'categoryError'
                        ).textContent =
                            errors.category_id[0];

                    }


                    if (errors.sub_category_id) {

                        document.getElementById(
                            'subCategoryError'
                        ).textContent =
                            errors.sub_category_id[0];

                    }


                    if (errors.name) {

                        document.getElementById(
                            'nameError'
                        ).textContent =
                            errors.name[0];

                    }


                    return;

                }


                Swal.fire(
                    'Error',
                    error.data?.message ||
                    error.message ||
                    'Something went wrong.',
                    'error'
                );

            })

            .finally(() => {

                saveButton.disabled = false;


                saveButton.innerHTML =
                    document.getElementById(
                        'editId'
                    ).value
                        ? 'Update'
                        : 'Save';

            });

        }
    );



    /* =========================================================
       EDIT
    ========================================================= */

    document
        .querySelectorAll('.editSubSubCategory')
        .forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const id =
                            this.dataset.id;


                        clearErrors();


                        fetch(
                            getEditUrl(id),
                            {
                                method: 'GET',

                                headers: {

                                    'X-Requested-With':
                                        'XMLHttpRequest',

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

                            if (!data.status) {

                                Swal.fire(
                                    'Error',
                                    data.message ||
                                    'Unable to load data.',
                                    'error'
                                );

                                return;

                            }


                            const row =
                                data.data;



                            /* ID */

                            document.getElementById(
                                'editId'
                            ).value =
                                row.id;



                            /* Category */

                            categorySelect.value =
                                row.category_id;



                            /* Load Sub Categories */

                            subCategorySelect.innerHTML =
                                '<option value="">Loading...</option>';

                            subCategorySelect.disabled =
                                true;


                            fetch(
                                getSubCategoriesUrl(
                                    row.category_id
                                ),
                                {
                                    method: 'GET',

                                    headers: {

                                        'X-Requested-With':
                                            'XMLHttpRequest',

                                        'Accept':
                                            'application/json'

                                    }
                                }
                            )

                            .then(async response => {

                                const subData =
                                    await response.json();


                                if (!response.ok) {

                                    throw subData;

                                }


                                return subData;

                            })

                            .then(subData => {

                                subCategorySelect.innerHTML =
                                    '<option value="">Select Sub Category</option>';


                                if (
                                    subData.status &&
                                    subData.data &&
                                    subData.data.length > 0
                                ) {

                                    subData.data.forEach(
                                        function (
                                            subCategory
                                        ) {

                                            const option =
                                                document.createElement(
                                                    'option'
                                                );


                                            option.value =
                                                subCategory.id;


                                            option.textContent =
                                                subCategory.name;


                                            if (
                                                subCategory.id ==
                                                row.sub_category_id
                                            ) {

                                                option.selected =
                                                    true;

                                            }


                                            subCategorySelect
                                                .appendChild(
                                                    option
                                                );

                                        }
                                    );


                                    subCategorySelect.disabled =
                                        false;

                                }

                            })

                            .catch(error => {

                                console.error(
                                    'Edit Sub Category Error:',
                                    error
                                );

                            });



                            /* Name */

                            document.getElementById(
                                'sub_sub_category_name'
                            ).value =
                                row.name || '';



                            /* Slug */

                            document.getElementById(
                                'slug'
                            ).value =
                                row.slug || '';



                            /* Description */

                            document.getElementById(
                                'description'
                            ).value =
                                row.description || '';



                            /* Image Alt */

                            document.getElementById(
                                'image_alt'
                            ).value =
                                row.image_alt || '';



                            /* Meta Title */

                            document.getElementById(
                                'meta_title'
                            ).value =
                                row.meta_title || '';



                            /* Meta Description */

                            document.getElementById(
                                'meta_description'
                            ).value =
                                row.meta_description || '';



                            /* Meta Keywords */

                            document.getElementById(
                                'meta_keywords'
                            ).value =
                                row.meta_keywords || '';



                            /* Canonical URL */

                            document.getElementById(
                                'canonical_url'
                            ).value =
                                row.canonical_url || '';



                            /* OG Title */

                            document.getElementById(
                                'og_title'
                            ).value =
                                row.og_title || '';



                            /* OG Description */

                            document.getElementById(
                                'og_description'
                            ).value =
                                row.og_description || '';



                            /* OG Type */

                            document.getElementById(
                                'og_type'
                            ).value =
                                row.og_type ||
                                'website';



                            /* Robots */

                            document.getElementById(
                                'robots'
                            ).value =
                                row.robots ||
                                'index, follow';



                            /* Status */

                            document.getElementById(
                                'status'
                            ).value =
                                row.status;



                            /* Existing Image */

                            const imagePreview =
                                document.getElementById(
                                    'imagePreview'
                                );


                            imagePreview.innerHTML =
                                '';


                            if (row.image) {

                                imagePreview.innerHTML = `
                                    <div>
                                        <small class="d-block mb-1">
                                            Current Image
                                        </small>

                                        <img
                                            src="${row.image}"
                                            class="current-image"
                                            alt="Current Image"
                                        >
                                    </div>
                                `;

                            }



                            /* Existing OG Image */

                            const ogImagePreview =
                                document.getElementById(
                                    'ogImagePreview'
                                );


                            ogImagePreview.innerHTML =
                                '';


                            if (row.og_image) {

                                ogImagePreview.innerHTML = `
                                    <div>
                                        <small class="d-block mb-1">
                                            Current OG Image
                                        </small>

                                        <img
                                            src="${row.og_image}"
                                            class="current-image"
                                            alt="Current OG Image"
                                        >
                                    </div>
                                `;

                            }



                            /* Modal */

                            document.getElementById(
                                'modalTitle'
                            ).textContent =
                                'Edit Sub Sub Category';


                            saveButton.textContent =
                                'Update';


                            $('#subSubCategoryModal')
                                .modal('show');

                        })

                        .catch(error => {

                            console.error(
                                'Edit Error:',
                                error
                            );


                            Swal.fire(
                                'Error',
                                error.message ||
                                'Unable to load data.',
                                'error'
                            );

                        });

                    }
                );

            }
        );



    /* =========================================================
       STATUS
    ========================================================= */

    document
        .querySelectorAll(
            '.subSubCategoryStatusSwitch'
        )
        .forEach(
            function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    function () {

                        const id =
                            this.dataset.id;


                        const oldStatus =
                            this.dataset.status;


                        const newStatus =
                            this.checked
                                ? 1
                                : 0;


                        const statusText =
                            document.getElementById(
                                `statusText${id}`
                            );


                        statusText.textContent =
                            newStatus == 1
                                ? 'Active'
                                : 'Inactive';



                        fetch(
                            getStatusUrl(id),
                            {
                                method: 'POST',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        csrfToken,

                                    'X-Requested-With':
                                        'XMLHttpRequest',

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

                            if (!data.status) {

                                throw data;

                            }


                            checkbox.dataset.status =
                                newStatus;


                            Swal.fire({

                                icon: 'success',

                                title: 'Updated',

                                text: data.message,

                                timer: 1000,

                                showConfirmButton:
                                    false

                            });

                        })

                        .catch(error => {

                            console.error(
                                'Status Error:',
                                error
                            );


                            checkbox.checked =
                                oldStatus == 1;


                            statusText.textContent =
                                oldStatus == 1
                                    ? 'Active'
                                    : 'Inactive';


                            Swal.fire(
                                'Error',
                                error.message ||
                                'Unable to update status.',
                                'error'
                            );

                        });

                    }
                );

            }
        );



    /* =========================================================
       DELETE
    ========================================================= */

    document
        .querySelectorAll(
            '.deleteSubSubCategory'
        )
        .forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const id =
                            this.dataset.id;


                        Swal.fire({

                            title:
                                'Are you sure?',

                            text:
                                'This Sub Sub Category will be deleted permanently.',

                            icon:
                                'warning',

                            showCancelButton:
                                true,

                            confirmButtonColor:
                                '#d33',

                            cancelButtonColor:
                                '#6c757d',

                            confirmButtonText:
                                'Yes, delete it!'

                        })

                        .then(
                            function (result) {

                                if (
                                    !result.isConfirmed
                                ) {

                                    return;

                                }


                                button.disabled =
                                    true;


                                fetch(
                                    getDeleteUrl(id),
                                    {
                                        method:
                                            'DELETE',

                                        headers: {

                                            'X-CSRF-TOKEN':
                                                csrfToken,

                                            'X-Requested-With':
                                                'XMLHttpRequest',

                                            'Accept':
                                                'application/json'

                                        }

                                    }
                                )

                                .then(
                                    async response => {

                                        const data =
                                            await response.json();


                                        if (
                                            !response.ok
                                        ) {

                                            throw data;

                                        }


                                        return data;

                                    }
                                )

                                .then(
                                    data => {

                                        if (
                                            !data.status
                                        ) {

                                            throw data;

                                        }


                                        const row =
                                            document.getElementById(
                                                `row-${id}`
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
                                                data.message,

                                            timer:
                                                1200,

                                            showConfirmButton:
                                                false

                                        });

                                    }
                                )

                                .catch(
                                    error => {

                                        console.error(
                                            'Delete Error:',
                                            error
                                        );


                                        Swal.fire(
                                            'Error',
                                            error.message ||
                                            'Unable to delete.',
                                            'error'
                                        );

                                    }
                                )

                                .finally(
                                    function () {

                                        button.disabled =
                                            false;

                                    }
                                );

                            }
                        );

                    }
                );

            }
        );



    /* =========================================================
       IMAGE PREVIEW
    ========================================================= */

    document.getElementById('image').addEventListener(
        'change',function () {

            const preview =
                document.getElementById(
                    'imagePreview');


            preview.innerHTML =
                '';


            if (this.files &&
                this.files[0]) {

                const file =this.files[0];


                const reader =new FileReader();


                reader.onload =
                    function (e) {

                        preview.innerHTML = `
                            <img
                                src="${e.target.result}"
                                class="current-image"
                                alt="Preview"
                            >
                        `;

                    };


                reader.readAsDataURL(file);

            }

        }
    );



    /* =========================================================
       OG IMAGE PREVIEW
    ========================================================= */

    document.getElementById('og_image').addEventListener(
        'change',function () {

            const preview =document.getElementById(
                    'ogImagePreview');


            preview.innerHTML =
                '';


            if (this.files &&
                this.files[0]) {

                const file =
                    this.files[0];


                const reader =
                    new FileReader();


                reader.onload =
                    function (e) {

                        preview.innerHTML = `
                            <img
                                src="${e.target.result}"
                                class="current-image"
                                alt="OG Image Preview"
                            >
                        `;

                    };


                reader.readAsDataURL(file);

            }

        }
    );



    /* =========================================================
       MODAL RESET
    ========================================================= */

    $('#subSubCategoryModal').on(
        'hidden.bs.modal',
        function () {

            resetForm();

        }
    );



    /* =========================================================
       RESET FORM
    ========================================================= */

    function resetForm() {

        form.reset();


        document.getElementById(
            'editId'
        ).value = '';


        subCategorySelect.innerHTML =
            '<option value="">Select Sub Category</option>';


        subCategorySelect.disabled =
            true;


        document.getElementById(
            'modalTitle'
        ).textContent =
            'Add Sub Sub Category';


        saveButton.textContent =
            'Save';


        document.getElementById(
            'imagePreview'
        ).innerHTML =
            '';


        document.getElementById(
            'ogImagePreview'
        ).innerHTML =
            '';


        clearErrors();

    }



    /* =========================================================
       CLEAR ERRORS
    ========================================================= */

    function clearErrors() {

        document.getElementById(
            'categoryError'
        ).textContent =
            '';


        document.getElementById(
            'subCategoryError'
        ).textContent =
            '';


        document.getElementById(
            'nameError'
        ).textContent =
            '';

    }

});



/* =========================================================
   OPEN ADD MODAL
========================================================= */

function openAddModal() {

    const form =document.getElementById(
            'subSubCategoryForm');


    if (form) {
        form.reset();
    }


    document.getElementById(
        'editId').value ='';


    document.getElementById(
        'sub_category_id'
    ).innerHTML =
        '<option value="">Select Sub Category</option>';


    document.getElementById(
        'sub_category_id'
    ).disabled =
        true;


    document.getElementById(
        'modalTitle'
    ).textContent =
        'Add Sub Sub Category';


    document.getElementById(
        'saveSubSubCategory'
    ).textContent =
        'Save';


    document.getElementById(
        'imagePreview'
    ).innerHTML =
        '';


    document.getElementById(
        'ogImagePreview'
    ).innerHTML =
        '';


    document.getElementById(
        'categoryError'
    ).textContent =
        '';


    document.getElementById(
        'subCategoryError'
    ).textContent =
        '';


    document.getElementById(
        'nameError'
    ).textContent =
        '';


    $('#subSubCategoryModal').modal(
        'show'
    );

}

const nameInput = document.getElementById('sub_sub_category_name');
const slugInput = document.getElementById('slug');

nameInput.addEventListener('input', function () {

    let name = this.value;

    let slug = name
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '') 
        .replace(/\s+/g, '-')         
        .replace(/-+/g, '-');         

    slugInput.value = slug;
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('filter_category_id');
    const subCategorySelect = document.getElementById('filter_sub_category_id');

    function filterSubCategories() {
        const categoryId = categorySelect.value;
        const selectedId = subCategorySelect.value;
        let selectedStillVisible = false;

        Array.from(subCategorySelect.options).forEach(function (option) {
            if (option.value === '') {
                option.hidden = false;
                return;
            }

            const matches = !categoryId ||
                option.dataset.category === categoryId;

            option.hidden = !matches;

            if (option.value === selectedId && matches) {
                selectedStillVisible = true;
            }
        });

        if (selectedId && !selectedStillVisible) {
            subCategorySelect.value = '';
        }
    }

    categorySelect.addEventListener('change', function () {
        subCategorySelect.value = '';
        filterSubCategories();
    });

    filterSubCategories();
});
</script>
@endsection