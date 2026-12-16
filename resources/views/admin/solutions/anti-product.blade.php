@extends('admin.layouts.app')

@section('content')


    <section class="content-header">

        <div class="container-fluid">

            <h1>
                Anti Products
            </h1>

        </div>

    </section>


    <section class="content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-md-5">

                    <div class="card card-primary">

                        <div class="card-header">

                            <h3 class="card-title">

                                Add Anti Product

                            </h3>

                        </div>


                    <form id="antiProductForm"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">


                                <!-- NAME -->

                                <div class="form-group">

                                    <label>
                                        Product Name
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Anti Counterfeiting"
                                        required
                                    >

                                </div>


                                <!-- SLUG -->

                                <div class="form-group">

                                    <label>
                                        Slug
                                    </label>

                                    <input
                                        type="text"
                                        name="slug"
                                        class="form-control"
                                        placeholder="anti-counterfeiting"
                                    >

                                </div>


                                <!-- SHORT DESCRIPTION -->

                                <div class="form-group">

                                    <label>
                                        Short Description
                                    </label>

                                    <textarea
                                        name="short_description"
                                        class="form-control"
                                        rows="3"
                                    ></textarea>

                                </div>


                                <!-- DESCRIPTION -->

                                <div class="form-group">

                                    <label>
                                        Description
                                    </label>

                                    <textarea
                                        name="description"
                                        class="form-control"
                                        rows="5"
                                    ></textarea>

                                </div>


                                <!-- IMAGE -->

                                <div class="form-group">

                                    <label>
                                        Image
                                    </label>

                                    <div class="custom-file">

                                        <input
                                            type="file"
                                            name="image"
                                            id="image"
                                            class="custom-file-input"
                                            accept=".png,.jpg,.jpeg,.webp"
                                            required
                                        >

                                        <label
                                            class="custom-file-label"
                                            for="image"
                                        >
                                            Choose image
                                        </label>

                                    </div>

                                    <small
                                        class="text-danger"
                                    >
                                        PNG, JPG, JPEG, WEBP |
                                        Maximum 5 MB
                                    </small>

                                </div>


                                <hr>


                                <h5>
                                    SEO Settings
                                </h5>


                                <!-- META TITLE -->

                                <div class="form-group">

                                    <label>
                                        Meta Title
                                    </label>

                                    <input
                                        type="text"
                                        name="meta_title"
                                        class="form-control"
                                    >

                                </div>


                                <!-- META DESCRIPTION -->

                                <div class="form-group">

                                    <label>
                                        Meta Description
                                    </label>

                                    <textarea
                                        name="meta_description"
                                        class="form-control"
                                        rows="3"
                                    ></textarea>

                                </div>
                                
                                <!-----meta og------>
                                
                                <div class="form-group">

                                    <label>
                                        Meta OG
                                    </label>

                                    <input
                                        type="text"
                                        name="meta_og"
                                        class="form-control"
                                    >

                                </div>

                                <!-- KEYWORDS -->

                                <div class="form-group">

                                    <label>
                                        Meta Keywords
                                    </label>

                                    <input
                                        type="text"
                                        name="meta_keywords"
                                        class="form-control"
                                    >

                                </div>


                                <!-- CANONICAL -->

                                <div class="form-group">

                                    <label>
                                        Canonical URL
                                    </label>

                                    <input
                                        type="text"
                                        name="canonical_url"
                                        class="form-control"
                                    >

                                </div>


                                <!-- STATUS -->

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
                                >

                                    <i class="fas fa-save"></i>

                                    Save Anti Product

                                </button>

                            </div>

                        </form>

                    </div>

                </div>



                <!-- ===================================================== -->
                <!-- RIGHT : LIST -->
                <!-- ===================================================== -->

                <div class="col-md-7">

                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">

                                Anti Product List

                            </h3>

                        </div>


                        <div class="card-body p-0">

                            <div
                                class="table-responsive"
                            >

                                <table
                                    class="table table-bordered table-hover mb-0"
                                >

                                    <thead>

                                        <tr>

                                            <th>
                                                #
                                            </th>

                                            <th>
                                                Image
                                            </th>

                                            <th>
                                                Name
                                            </th>

                                            <th>
                                                Status
                                            </th>

                                            <th>
                                                Action
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>

                                        @forelse(
                                            $antiProducts
                                            as $product
                                        )

                                            <tr
                                                id="productRow{{ $product->id }}"
                                            >

                                                <td>
                                                    {{ $product->id }}
                                                </td>


                                                <td>

                                                    @if(!empty($product->image))

                                                    <img
                                                        src="{{ rtrim(env('FRONTEND_URL'), '/') }}/solution/anticounter/products/{{ $product->image }}"
                                                        width="80"
                                                        height="60"
                                                        style="
                                                            object-fit:cover;
                                                            border-radius:6px;
                                                        "
                                                        alt="{{ $product->name }}"
                                                    >
                                                
                                                @else
                                                
                                                    <span class="text-muted">
                                                        No Image
                                                    </span>
                                                
                                                @endif
                                                   

                                                </td>


                                                <td>

                                                    <strong>
                                                        {{ $product->name }}
                                                    </strong>

                                                    <br>

                                                    <small
                                                        class="text-muted"
                                                    >
                                                        {{ $product->slug }}
                                                    </small>

                                                </td>


                                                <td>

                                                    <div
                                                        class="custom-control custom-switch"
                                                    >

                                                        <input
                                                            type="checkbox"
                                                            class="custom-control-input antiStatusSwitch"
                                                            id="status{{ $product->id }}"
                                                            data-id="{{ $product->id }}"
                                                            {{ $product->status == 1 ? 'checked' : '' }}
                                                        >

                                                        <label
                                                            class="custom-control-label"
                                                            for="status{{ $product->id }}"
                                                        >
                                                        </label>

                                                    </div>

                                                </td>


                                                <td>

                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-info editAntiProduct"
                                                        data-id="{{ $product->id }}"
                                                    >

                                                        <i
                                                            class="fas fa-edit"
                                                        ></i>

                                                    </button>


                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-danger deleteAntiProduct"
                                                        data-id="{{ $product->id }}"
                                                        data-name="{{ $product->name }}"
                                                    >

                                                        <i
                                                            class="fas fa-trash"
                                                        ></i>

                                                    </button>

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>

                                                <td
                                                    colspan="5"
                                                    class="text-center"
                                                >

                                                    No Anti Products Found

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

</div>



<!-- ========================================================= -->
<!-- EDIT MODAL -->
<!-- ========================================================= -->

<div
    class="modal fade"
    id="editAntiProductModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">


            <div class="modal-header">

                <h4 class="modal-title">
                    Edit Anti Product
                </h4>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                >

                    <span>
                        &times;
                    </span>

                </button>

            </div>


            <form
                id="editAntiProductForm"
                enctype="multipart/form-data"
            >

                @csrf


                <input
                    type="hidden"
                    id="edit_id"
                >


                <div class="modal-body">


                    <div class="form-group">

                        <label>
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="edit_name"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Slug
                        </label>

                        <input
                            type="text"
                            name="slug"
                            id="edit_slug"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Short Description
                        </label>

                        <textarea
                            name="short_description"
                            id="edit_short_description"
                            class="form-control"
                            rows="3"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="edit_description"
                            class="form-control"
                            rows="5"
                        ></textarea>

                    </div>


                    <!-- CURRENT IMAGE -->

                    <div class="form-group">

                        <label>
                            Current Image
                        </label>

                        <div>

                            <img
                                id="edit_current_image"
                                src=""
                                width="150"
                                height="100"
                                style="
                                    object-fit:cover;
                                    border:1px solid #ddd;
                                    border-radius:6px;
                                "
                            >

                        </div>

                    </div>


                    <!-- NEW IMAGE -->

                    <div class="form-group">

                        <label>
                            Change Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".png,.jpg,.jpeg,.webp"
                        >

                    </div>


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
                            id="edit_meta_title"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            id="edit_meta_description"
                            class="form-control"
                            rows="3"
                        ></textarea>

                    </div>
                    
                     <div class="form-group">

                        <label>
                            Meta Og
                        </label>

                        <input
                            type="text"
                            name="meta_og"
                            id="edit_meta_og"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Meta Keywords
                        </label>

                        <input
                            type="text"
                            name="meta_keywords"
                            id="edit_meta_keywords"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Canonical URL
                        </label>

                        <input
                            type="text"
                            name="canonical_url"
                            id="edit_canonical_url"
                            class="form-control"
                        >

                    </div>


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

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        const csrfToken =
            document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                .getAttribute('content');


        /*
        |--------------------------------------------------------------------------
        | ADD
        |--------------------------------------------------------------------------
        */

        document.getElementById('antiProductForm').addEventListener('submit',
                function (e) {

                    e.preventDefault();


                    const form =this;

                    const formData =new FormData(form);


                    fetch(
                        "{{ route('anti-product.store') }}",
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

                    .then(response =>
                        response.json()
                    )

                    .then(data => {

                        if (data.status) {

                            Swal.fire({

                                icon:
                                    'success',

                                title:
                                    'Success',

                                text:
                                    data.message,

                                timer:
                                    1500,

                                showConfirmButton:
                                    false

                            }).then(() => {

                                location.reload();

                            });

                        }

                    })

                    .catch(error => {

                        console.error(error);

                        Swal.fire(
                            'Error',
                            'Something went wrong.',
                            'error'
                        );

                    });

                }
            );


        document
            .querySelectorAll('.editAntiProduct')
            .forEach(button => {

                button.addEventListener(
                    'click',
                    function () {

                        const id =
                            this.dataset.id;


                        fetch(
                            "{{ url('/admin/anti-product') }}/"
                            + id,
                            {

                                headers: {

                                    'Accept':
                                        'application/json'

                                }

                            }
                        )

                        .then(response =>
                            response.json()
                        )

                        .then(data => {

                            if (!data.status) {

                                Swal.fire(
                                    'Error',
                                    data.message,
                                    'error'
                                );

                                return;
                            }


                            const product =
                                data.data;


                            document
                                .getElementById(
                                    'edit_id'
                                )
                                .value =
                                product.id;


                            document
                                .getElementById(
                                    'edit_name'
                                )
                                .value =
                                product.name;


                            document
                                .getElementById(
                                    'edit_slug'
                                )
                                .value =
                                product.slug;


                            document
                                .getElementById(
                                    'edit_short_description'
                                )
                                .value =
                                product.short_description
                                    || '';


                            document
                                .getElementById(
                                    'edit_description'
                                )
                                .value =
                                product.description
                                    || '';


                            document
                                .getElementById(
                                    'edit_meta_title'
                                )
                                .value =
                                product.meta_title
                                    || '';


                            document
                                .getElementById(
                                    'edit_meta_description'
                                )
                                .value =
                                product.meta_description
                                    || '';
                                    
                            document
                                .getElementById(
                                    'edit_meta_og'
                                )
                                .value =
                                product.meta_og
                                    || '';


                            document
                                .getElementById(
                                    'edit_meta_keywords'
                                )
                                .value =
                                product.meta_keywords
                                    || '';


                            document
                                .getElementById(
                                    'edit_canonical_url'
                                )
                                .value =
                                product.canonical_url
                                    || '';


                            document
                                .getElementById(
                                    'edit_status'
                                )
                                .value =
                                product.status;


                            /*
                            | Current image
                            */

                            const currentImage =
                                document
                                    .getElementById(
                                        'edit_current_image'
                                    );


                            if (product.image) {

                                currentImage.src =
                                    "{{ env('FRONTEND_URL') }}/solution/anticounter/products/"
                                    + product.image;

                                currentImage.style.display =
                                    'block';

                            } else {

                                currentImage.style.display =
                                    'none';
                            }


                            /*
                            | Open modal
                            */

                            $('#editAntiProductModal')
                                .modal('show');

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
                'editAntiProductForm'
            )
            .addEventListener(
                'submit',
                function (e) {

                    e.preventDefault();


                    const id =
                        document
                            .getElementById(
                                'edit_id'
                            )
                            .value;


                    const formData =
                        new FormData(this);


                    fetch(
                        "{{ url('/admin/anti-product') }}/"
                        + id +
                        "/update",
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

                    .then(response =>
                        response.json()
                    )

                    .then(data => {

                        if (data.status) {

                            $('#editAntiProductModal')
                                .modal('hide');


                            Swal.fire({

                                icon:
                                    'success',

                                title:
                                    'Updated',

                                text:
                                    data.message,

                                timer:
                                    1500,

                                showConfirmButton:
                                    false

                            }).then(() => {

                                location.reload();

                            });

                        }

                    })

                    .catch(error => {

                        console.error(error);

                        Swal.fire(
                            'Error',
                            'Something went wrong.',
                            'error'
                        );

                    });

                }
            );


        document
            .querySelectorAll(
                '.deleteAntiProduct'
            )
            .forEach(button => {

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

                            text:
                                'Delete ' +
                                name +
                                '?',

                            icon:
                                'warning',

                            showCancelButton:
                                true,

                            confirmButtonColor:
                                '#d33',

                            cancelButtonColor:
                                '#6c757d',

                            confirmButtonText:
                                'Yes, Delete'

                        }).then(result => {

                            if (
                                !result.isConfirmed
                            ) {
                                return;
                            }


                            fetch(
                                "{{ url('/admin/anti-product') }}/"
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

                            .then(response =>
                                response.json()
                            )

                            .then(data => {

                                if (
                                    data.status
                                ) {

                                    document
                                        .getElementById(
                                            'productRow' +
                                            id
                                        )
                                        .remove();


                                    Swal.fire({

                                        icon:
                                            'success',

                                        title:
                                            'Deleted',

                                        text:
                                            data.message,

                                        timer:
                                            1500,

                                        showConfirmButton:
                                            false

                                    });

                                }

                            });

                        });

                    }
                );

            });


        document
            .querySelectorAll(
                '.antiStatusSwitch'
            )
            .forEach(switchElement => {

                switchElement.addEventListener(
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
                            "{{ url('/admin/anti-product') }}/"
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

                        .then(response =>
                            response.json()
                        )

                        .then(data => {

                            Swal.fire({

                                icon:
                                    data.status
                                        ? 'success'
                                        : 'error',

                                text:
                                    data.message,

                                timer:
                                    1200,

                                showConfirmButton:
                                    false

                            });


                            if (!data.status) {

                                element.checked =
                                    !element.checked;
                            }

                        });

                    }
                );

            });

    }

);

</script>
@endsection