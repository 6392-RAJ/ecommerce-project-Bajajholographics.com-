@extends('admin.layouts.app')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0">
                    Solution Products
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
                        Products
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
                    All Solution Products
                </h3>

            </div>


            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h4 class="mb-0">Product List</h4>
                    <button type="button" class="btn btn-primary"
                        id="addProductBtn">

                        <i class="fas fa-plus"></i>
                        Add Product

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
                                    Product
                                </th>
                                <th>
                                    Image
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

                            @forelse($products as $product)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    <td>

                                        <strong>
                                            {{ $product->solution->name }}
                                        </strong>

                                    </td>


                                    <td>
                                        {{ $product->name }}
                                    </td>

                                    <td>

                                        @if($product->image_url)

                                            <img
                                                src="{{ $product->image_url }}"
                                                style="
                                                    width:120px;
                                                    height:70px;
                                                    object-fit:cover;
                                                    border:1px solid #ddd;
                                                    padding:3px;
                                                "
                                            >

                                        @else

                                            <span class="text-muted">
                                                No Image
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-sm statusProduct
                                            {{ $product->status ? 'btn-success' : 'btn-danger' }}"
                                            data-id="{{ $product->id }}"
                                            data-status="{{ $product->status ? 1 : 0 }}">

                                            {{ $product->status ? 'Active' : 'Inactive' }}

                                        </button>

                                    </td>


                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary editProduct"
                                            data-id="{{ $product->id }}">

                                            <i class="fas fa-edit"></i>

                                            Update

                                        </button>


                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger deleteProduct"
                                            data-id="{{ $product->id }}">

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

                                        No products found.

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


<div class="modal fade"  id="productModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">


            <div class="modal-header">

                <h4  class="modal-title"  id="productModalTitle">
                    Add Product
                </h4>


                <button  type="button" class="close" data-dismiss="modal">

                    <span>
                        &times;
                    </span>

                </button>

            </div>


            <form id="productForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="productId">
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

                                <option
                                    value="{{ $solution->id }}">

                                    {{ $solution->name }}
                                    
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <hr>


                    <h5> Product Information</h5>


                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label> Product Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    id="productName"
                                    class="form-control"
                                    required>

                            </div>

                        </div>
                        <div class="col-md-6">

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
                     <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Short name
                                </label>

                                <input
                                    type="text"
                                    name="short_name"
                                    id="short_name"
                                    class="form-control"
                                    required>

                            </div>

                        </div>
                        <div class="col-md-6">

                        <label>
                            Type
                        </label>

                        <input
                            type="text"
                            name="type"
                            id="type"
                            class="form-control" required>

                    </div>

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
                                    Product Image
                                </label>

                                <input
                                    type="file"
                                    name="image"
                                    id="productImage"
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


                    <div id="currentProductImage"></div>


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
                            id="productStatus"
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
                            Add Product
                        </span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

const productShowUrl =
    "{{ route('solutions.products.show', ['id' => '__ID__']) }}";

const productUpdateUrl =
    "{{ route('solutions.products.update', ['id' => '__ID__']) }}";

const productDeleteUrl =
    "{{ route('solutions.products.destroy', ['id' => '__ID__']) }}";

const productStatusUrl =
    "{{ route('solutions.products.status', ['id' => '__ID__']) }}";

const productStoreUrl =
    "{{ route('solutions.products.store') }}";


document.addEventListener('DOMContentLoaded', function () {

    const form =
        document.getElementById('productForm');


    const addProductBtn =
        document.getElementById('addProductBtn');


    if (!form) {
        return;
    }


    if (addProductBtn) {

        addProductBtn.addEventListener(
            'click',
            function () {

                form.reset();

                document.getElementById(
                    'productId'
                ).value = '';


                document.getElementById(
                    'solutionPageId'
                ).disabled = false;


                document.getElementById(
                    'productStatus'
                ).value = '1';


                document.getElementById(
                    'ogType'
                ).value = 'website';


                document.getElementById(
                    'robots'
                ).value = 'index, follow';


                document.getElementById(
                    'currentProductImage'
                ).innerHTML = '';


                document.getElementById(
                    'currentOgImage'
                ).innerHTML = '';


                document.getElementById('productModalTitle').innerText =
                    'Add Product';

                document.getElementById('saveButtonText').innerText =
                    'Add Product';
                $('#productModal').modal('show');

            }
        );

    }


    document.querySelectorAll('.editProduct')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    editProduct(
                        this.dataset.id
                    );

                }
            );

        });


    document.querySelectorAll('.statusProduct')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    changeStatus(
                        this.dataset.id,
                        this.dataset.status
                    );

                }
            );

        });


    document.querySelectorAll('.deleteProduct')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    deleteProduct(
                        this.dataset.id
                    );

                }
            );

        });


    function editProduct(id) {

        fetch(
            productShowUrl.replace(
                '__ID__',
                id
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

            const text =
                await response.text();


            let data;


            try {

                data =
                    JSON.parse(text);

            } catch (error) {

                console.error(text);

                throw new Error(
                    'Server returned an invalid response.'
                );

            }


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Unable to load product.'
                );

            }


            return data;

        })

        .then(data => {

            if (!data.success) {

                Swal.fire(
                    'Error',
                    data.message ||
                    'Unable to load product.',
                    'error'
                );

                return;

            }


        const product =data.product;
        form.reset();
        document.getElementById('productId').value =product.id;
        document.getElementById('solutionPageId').value =product.solution_page_id;
        document.getElementById('solutionPageId').disabled = true;
        document.getElementById('productName').value =product.name ?? '';
        document.getElementById('smallHeading').value =product.small_heading ?? '';
        document.getElementById('short_name').value =product.short_name ?? '';
        document.getElementById('type').value =product.type ?? '';
        
        document.getElementById('description').value =product.description ?? '';
        document.getElementById('imageAlt').value =product.image_alt ?? '';
        document.getElementById('metaTitle').value =product.meta_title ?? '';
        document.getElementById('metaDescription').value =product.meta_description ?? '';
        document.getElementById('metaKeywords').value =product.meta_keywords ?? '';
        document.getElementById('canonicalUrl').value =product.canonical_url ?? '';
        document.getElementById('ogTitle').value =product.og_title ?? '';
        document.getElementById('ogDescription').value =product.og_description ?? '';
        document.getElementById('ogType').value =product.og_type ?? 'website';
        document.getElementById('robots').value =product.robots ?? 'index, follow';
        document.getElementById( 'productStatus').value =
            product.status ? '1' : '0';


            if (product.image_url) {

                document.getElementById(
                    'currentProductImage'
                ).innerHTML = `

                    <div class="mb-3">

                        <label>
                            Current Product Image
                        </label>

                        <br>

                        <img
                            src="${product.image_url}"
                            style="
                                max-width:300px;
                                max-height:180px;
                                border:1px solid #ddd;
                                padding:5px;
                            "
                        >

                    </div>

                `;

            } else {

                document.getElementById(
                    'currentProductImage'
                ).innerHTML = '';

            }


            if (product.og_image_url) {

                document.getElementById(
                    'currentOgImage'
                ).innerHTML = `

                    <div class="mb-3">

                        <label>
                            Current OG Image
                        </label>

                        <br>

                        <img
                            src="${product.og_image_url}"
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
                'productModalTitle'
            ).innerText =
                'Update Product';


            document.getElementById(
                'saveButtonText'
            ).innerText =
                'Update Product';


            $('#productModal').modal('show');

        })

        .catch(error => {

            console.error(error);

            Swal.fire(
                'Error',
                error.message ||
                'Unable to load product.',
                'error'
            );

        });

    }


    form.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();


            const productId =
                document.getElementById(
                    'productId'
                ).value;


            const formData =
                new FormData(form);


            let url;


            if (productId) {

                url =
                    productUpdateUrl.replace(
                        '__ID__',
                        productId);

            } else {

                url =
                    productStoreUrl;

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

                    console.error(text);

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
                                    data.errors).flat();


                            if (errors.length) {
                                message =
                                    errors.join('<br>');

                            }

                        }


                        throw new Error(
                            message
                        );

                    }


                    throw new Error(
                        data.message ||
                        'Unable to save product.'
                    );

                }


                return data;

            })

            .then(data => {

                if (data.success) {

                    $('#productModal').modal('hide');


                    Swal.fire({

                        icon: 'success',
                        title: 'Success',
                        text:
                            data.message ||
                            'Product saved successfully.',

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
                        'Unable to save product.',
                        'error'
                    );

                }

            })

            .catch(error => {

                console.error(error);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html:
                        error.message ||
                        'Something went wrong.'

                });

            });

        }
    );


    function changeStatus(
        id,
        currentStatus
    ) {

        const newStatus =
            currentStatus == 1
                ? 0
                : 1;


        fetch(productStatusUrl.replace('__ID__',id),
            {
                method: 'POST',
                headers: {

                    'Content-Type': 'application/json',

                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'

                },

                body: JSON.stringify({

                    status:
                        newStatus

                })

            }
        )

        .then(async response => {

            const text =
                await response.text();


            let data;


            try {

                data =
                    JSON.parse(text);

            } catch (error) {

                console.error(text);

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
                        'Product status updated.',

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

            console.error(error);

            Swal.fire(
                'Error',
                error.message ||
                'Something went wrong.',
                'error'
            );

        });

    }


    function deleteProduct(id) {

        Swal.fire({

            title:
                'Delete Product?',

            text:
                'This product and its images will be permanently deleted.',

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


            fetch(
                productDeleteUrl.replace(
                    '__ID__',
                    id
                ),
                {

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

                }
            )

            .then(async response => {

                const text =
                    await response.text();


                let data;


                try {

                    data =
                        JSON.parse(text);

                } catch (error) {

                    console.error(text);

                    throw new Error(
                        'Server returned an invalid response.'
                    );

                }


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'Unable to delete product.'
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
                            'Product deleted successfully.',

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
                        'Unable to delete product.',
                        'error'
                    );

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
                        'Something went wrong.'

                });

            });

        });

    }

});

</script>

@endsection