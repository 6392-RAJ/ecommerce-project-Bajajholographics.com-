@extends('admin.layouts.app')

@section('title', 'Hologram Products')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Hologram Products</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('solutions.index') }}">Solutions</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Hologram Products
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Hologram Product List
                </h3>

                <button
                    type="button"
                    class="btn btn-primary btn-sm float-right"
                    id="addHologramProductBtn">

                    <i class="fas fa-plus"></i>
                    Add Hologram Products

                </button>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr>
                                <th width="50">#</th>
                                <th>Solution</th>
                                <th>Product</th>
                                <th>Badge</th>
                                <th>Image</th>
                                <th width="100">Status</th>
                                <th width="150">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($products as $product)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $product->solution->name ?? '-' }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $product->name }}
                                        </strong>

                                        @if($product->small_heading)
                                            <br>
                                            <small class="text-muted">
                                                {{ $product->small_heading }}
                                            </small>
                                        @endif
                                    </td>

                                    <td>

                                        @if($product->badge)

                                            <span class="badge badge-danger">
                                                {{ $product->badge }}
                                            </span>

                                        @else

                                            -

                                        @endif

                                    </td>

                                    <td>

                                        @if($product->image_url)

                                            <img
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->image_alt ?? $product->name }}"
                                                style="width:70px;height:50px;object-fit:cover;border-radius:5px;">

                                        @else

                                            <span class="text-muted">
                                                No Image
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <div class="custom-control custom-switch">

                                            <input
                                                type="checkbox"
                                                class="custom-control-input hologram-status"
                                                id="status{{ $product->id }}"
                                                data-id="{{ $product->id }}"
                                                {{ $product->status ? 'checked' : '' }}>

                                            <label
                                                class="custom-control-label"
                                                for="status{{ $product->id }}">
                                            </label>

                                        </div>

                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-info btn-sm editHologramProduct"
                                            data-id="{{ $product->id }}">

                                            <i class="fas fa-edit"></i>

                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-danger btn-sm deleteHologramProduct"
                                            data-id="{{ $product->id }}">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="text-center">

                                        No hologram products found.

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


<div class="modal fade" id="hologramProductModal" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="hologramProductModalTitle">

                    Add Hologram Product

                </h5>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <form
                id="hologramProductForm"
                enctype="multipart/form-data">

                @csrf

                <input
                    type="hidden"
                    id="hologramProductId">

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Solution
                                    <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="solution_page_id"
                                    id="hologramSolutionPageId"
                                    class="form-control"
                                    required>

                                    <option value="">
                                        Select Solution
                                    </option>

                                    @foreach($solutions as $solution)

                                        <option
                                            value="{{ $solution->id }}">

                                            {{ $solution->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Product Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="hologramProductName"
                                    class="form-control"
                                    placeholder="Product Name"
                                    required>

                            </div>

                        </div>

                    </div>


                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Badge
                                </label>

                                <input
                                    type="text"
                                    name="badge"
                                    id="hologramProductBadge"
                                    class="form-control"
                                    placeholder="UNCLONABLE">

                            </div>

                        </div>
                        <div class="col-md-6">

                        <label>
                            Small Heading
                        </label>

                        <input
                            type="text"
                            name="small_heading"
                            id="hologramSmallHeading"
                            class="form-control"
                            placeholder="AUTHENTICATION">

                    </div>

                    </div>


                    


                    <div class="form-group">

                        <label>
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="hologramDescription"
                            rows="4"
                            class="form-control"
                            placeholder="Product description"></textarea>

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
                                    id="hologramProductImage"
                                    class="form-control-file"
                                    accept="image/*">

                                <div
                                    id="hologramImagePreview"
                                    class="mt-2">
                                </div>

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
                                    id="hologramImageAlt"
                                    class="form-control"
                                    placeholder="Product image alt text">

                            </div>

                        </div>

                    </div>


                    <hr>

                    <h5>
                        SEO Information
                    </h5>

                    <div class="form-group">

                        <label>
                            Meta Title
                        </label>

                        <input
                            type="text"
                            name="meta_title"
                            id="hologramMetaTitle"
                            class="form-control">

                    </div>


                    <div class="form-group">

                        <label>
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            id="hologramMetaDescription"
                            rows="3"
                            class="form-control"></textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Meta Keywords
                        </label>

                        <textarea
                            name="meta_keywords"
                            id="hologramMetaKeywords"
                            rows="2"
                            class="form-control"></textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Canonical URL
                        </label>

                        <input
                            type="text"
                            name="canonical_url"
                            id="hologramCanonicalUrl"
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
                            id="hologramOgTitle"
                            class="form-control">

                    </div>


                    <div class="form-group">

                        <label>
                            OG Description
                        </label>

                        <textarea
                            name="og_description"
                            id="hologramOgDescription"
                            rows="3"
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
                                    id="hologramOgImage"
                                    class="form-control-file"
                                    accept="image/*">

                                <div
                                    id="hologramOgImagePreview"
                                    class="mt-2">
                                </div>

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
                                    id="hologramOgType"
                                    class="form-control"
                                    value="website">

                            </div>

                        </div>

                    </div>


                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Robots
                                </label>

                                <input
                                    type="text"
                                    name="robots"
                                    id="hologramRobots"
                                    class="form-control"
                                    value="index, follow">

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="hologramStatus"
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
                        id="saveHologramProductBtn">

                        Save Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    console.log("Hologram Product JS Loaded");

    $.ajaxSetup({ headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $('#addHologramProductBtn').on('click', function () {

        $('#hologramProductForm')[0].reset();
        $('#hologramProductId').val('');
        $('#hologramProductModalTitle').text('Add Hologram Product');
        $('#saveHologramProductBtn').text('Save Product');
        $('#hologramImagePreview').html('');
        $('#hologramOgImagePreview').html('');
        $('#hologramStatus').val('1');
        $('#hologramOgType').val('website');
        $('#hologramRobots').val('index, follow');
        $('#hologramProductModal').modal('show');

    });


    $(document).on('click', '.editHologramProduct', function () {

        let id = $(this).data('id');
        console.log("EDIT ID:", id);

        $.ajax({

            url: "{{ url('/solution-hologram-products') }}/" + id,
            type: "GET",
            dataType: "json",
            beforeSend: function () {

                $('#hologramProductModalTitle').text('Loading...');

            },

            success: function (response) {

                console.log("EDIT RESPONSE:", response);

                if (!response.success) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Unable to load product.'
                    });

                    return;
                }

                let product = response.product;
                $('#hologramProductId').val(product.id);
                $('#hologramSolutionPageId')
                    .val(product.solution_page_id);


                $('#hologramProductName')
                    .val(product.name);

                $('#hologramProductSlug')
                    .val(product.slug);

                $('#hologramProductBadge')
                    .val(product.badge);

                $('#hologramSmallHeading')
                    .val(product.small_heading);

                $('#hologramDescription')
                    .val(product.description);

                $('#hologramImageAlt')
                    .val(product.image_alt);


   

                $('#hologramMetaTitle')
                    .val(product.meta_title);

                $('#hologramMetaDescription')
                    .val(product.meta_description);

                $('#hologramMetaKeywords')
                    .val(product.meta_keywords);

                $('#hologramCanonicalUrl')
                    .val(product.canonical_url);

                $('#hologramOgTitle')
                    .val(product.og_title);

                $('#hologramOgDescription')
                    .val(product.og_description);

                $('#hologramOgType')
                    .val(product.og_type || 'website');

                $('#hologramRobots')
                    .val(product.robots || 'index, follow');

                $('#hologramStatus')
                    .val(product.status ? '1' : '0');


                if (product.image_url) {

                    $('#hologramImagePreview').html(

                        '<div class="mt-2">' +

                        '<img src="' + product.image_url + '" ' +

                        'style="' +
                        'width:120px;' +
                        'height:80px;' +
                        'object-fit:cover;' +
                        'border-radius:5px;' +
                        'border:1px solid #ddd;' +
                        '">' +

                        '</div>'
                    );

                } else {

                    $('#hologramImagePreview').html(
                        '<small class="text-muted">No existing image</small>'
                    );

                }


         

                if (product.og_image_url) {

                    $('#hologramOgImagePreview').html(

                        '<div class="mt-2">' +

                        '<img src="' + product.og_image_url + '" ' +

                        'style="' +
                        'width:120px;' +
                        'height:80px;' +
                        'object-fit:cover;' +
                        'border-radius:5px;' +
                        'border:1px solid #ddd;' +
                        '">' +

                        '</div>'
                    );

                } else {

                    $('#hologramOgImagePreview').html(
                        '<small class="text-muted">No existing OG image</small>'
                    );

                }




                $('#hologramProductModalTitle')
                    .text('Edit Hologram Product');

                $('#saveHologramProductBtn')
                    .text('Update Product');

                $('#hologramProductModal')
                    .modal('show');

            },

            error: function (xhr) {

                console.log("EDIT ERROR:", xhr);

                console.log(xhr.responseText);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Unable to load hologram product.'
                });

            }

        });

    });


    $('#hologramProductImage').on('change', function () {

        let file = this.files[0];
        if (!file) {

            $('#hologramImagePreview').html('');

            return;
        }

        let reader = new FileReader();
        reader.onload = function (e) {

            $('#hologramImagePreview').html(

                '<div class="mt-2">' +

                '<img src="' + e.target.result + '" ' +

                'style="' +
                'width:120px;' +
                'height:80px;' +
                'object-fit:cover;' +
                'border-radius:5px;' +
                'border:1px solid #ddd;' +
                '">' +

                '</div>'
            );

        };

        reader.readAsDataURL(file);

    });


    $('#hologramOgImage').on('change', function () {

        let file = this.files[0];

        if (!file) {

            $('#hologramOgImagePreview').html('');

            return;
        }

        let reader = new FileReader();

        reader.onload = function (e) {

            $('#hologramOgImagePreview').html(

                '<div class="mt-2">' +

                '<img src="' + e.target.result + '" ' +

                'style="' +
                'width:120px;' +
                'height:80px;' +
                'object-fit:cover;' +
                'border-radius:5px;' +
                'border:1px solid #ddd;' +
                '">' +

                '</div>'
            );

        };

        reader.readAsDataURL(file);

    });


    $('#hologramProductForm').on('submit', function (e) {

        e.preventDefault();
        let form = this;
        let id = $('#hologramProductId').val();
        let formData = new FormData(form);
        let url;
        let buttonText;


        if (!id) {

            url = "{{ route('solutions.hologram-products.store') }}";
            buttonText = 'Save Product';

        }


        else {

            url = "{{ url('/solution-hologram-products') }}/"
                + id
                + "/update";

            buttonText = 'Update Product';

        }


        console.log("FORM URL:", url);
        console.log("PRODUCT ID:", id);


        $.ajax({

            url: url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",


            beforeSend: function () {

                $('#saveHologramProductBtn')
                    .prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm"></span> Saving...'
                    );

            },


            success: function (response) {

                console.log("SAVE RESPONSE:", response);


                if (response.success) {

                    $('#hologramProductModal')
                        .modal('hide');


                    Swal.fire({

                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function () {

                        location.reload();

                    });

                }

                else {

                    Swal.fire({

                        icon: 'error',

                        title: 'Error',

                        text: response.message ||
                            'Something went wrong.'

                    });

                }

            },


            error: function (xhr) {

                console.log("SAVE ERROR STATUS:", xhr.status);
                console.log("SAVE ERROR:", xhr.responseText);


                let message =
                    'Something went wrong.';


                if (
                    xhr.status === 422 &&
                    xhr.responseJSON &&
                    xhr.responseJSON.errors
                ) {

                    let errors =
                        xhr.responseJSON.errors;

                    let messages = [];


                    $.each(errors, function (field, fieldMessages) {

                        $.each(fieldMessages, function (index, msg) {

                            messages.push(msg);

                        });

                    });


                    message =
                        messages.join('<br>');

                }

                else if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {

                    message =
                        xhr.responseJSON.message;

                }


                Swal.fire({

                    icon: 'error',

                    title: 'Error',

                    html: message

                });

            },


            complete: function () {

                $('#saveHologramProductBtn')
                    .prop('disabled', false)
                    .text(buttonText);

            }

        });

    });


    $(document).on('change', '.hologram-status', function () {

        let checkbox = $(this);
        let id = checkbox.data('id');
        let status =
            checkbox.is(':checked') ? 1 : 0;


        $.ajax({

            url: "{{ url('/solution-hologram-products') }}/"
                + id
                + "/status",

            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                status: status
            },

            dataType: "json",
            beforeSend: function () {

                checkbox.prop(
                    'disabled',
                    true
                );

            },


            success: function (response) {

                console.log(
                    "STATUS RESPONSE:",
                    response
                );


                if (response.success) {

                    Swal.fire({

                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 1200,
                        showConfirmButton: false

                    });

                }

                else {

                    checkbox.prop(
                        'checked',
                        !status
                    );


                    Swal.fire({

                        icon: 'error',
                        title: 'Error',
                        text: response.message ||
                            'Unable to update status.'

                    });

                }

            },


            error: function (xhr) {

                console.log(
                    "STATUS ERROR:",
                    xhr.status
                );

                console.log(
                    xhr.responseText
                );

                checkbox.prop(
                    'checked',
                    !status
                );


                let message =
                    'Unable to update product status.';


                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {

                    message =
                        xhr.responseJSON.message;

                }


                Swal.fire({

                    icon: 'error',
                    title: 'Error',
                    text: message

                });

            },


            complete: function () {

                checkbox.prop(
                    'disabled',
                    false
                );

            }

        });

    });


    $(document).on(
        'click',
        '.deleteHologramProduct',
        function () {

            let button = $(this);
            let id = button.data('id');



            Swal.fire({

                title: 'Are you sure?',
                text: 'This hologram product will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'

            }).then(function (result) {


                if (!result.isConfirmed) {
                    return;
                }


                $.ajax({

                    url:
                        "{{ url('/solution-hologram-products') }}/"
                        + id,

                    type: "DELETE",
                    data: {

                        _token:
                            "{{ csrf_token() }}"

                    },

                    dataType: "json",


                    beforeSend: function () {

                        button
                            .prop('disabled',true)
                            .html(
                                '<span class="spinner-border spinner-border-sm"></span>'
                            );

                    },


                    success: function (response) {

                        console.log(
                            "DELETE RESPONSE:",
                            response
                        );


                        if (response.success) {

                            Swal.fire({

                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false

                            }).then(function () {

                                location.reload();

                            });

                        }

                        else {

                            Swal.fire({

                                icon: 'error',
                                title: 'Error',
                                text:
                                    response.message ||
                                    'Unable to delete product.'

                            });

                        }

                    },


                    error: function (xhr) {

                        console.log(
                            "DELETE ERROR:",
                            xhr.status
                        );

                        console.log(
                            xhr.responseText
                        );


                        let message =
                            'Unable to delete hologram product.';


                        if (
                            xhr.responseJSON &&
                            xhr.responseJSON.message
                        ) {

                            message =
                                xhr.responseJSON.message;

                        }


                        Swal.fire({

                            icon: 'error',
                            title: 'Error',
                            text: message

                        });

                    },


                    complete: function () {

                        button.prop(
                            'disabled',
                            false
                        );

                    }

                });

            });

        }
    );


    $('#hologramProductModal').on(
        'hidden.bs.modal',
        function () {

            $('#hologramProductForm')[0]
                .reset();

            $('#hologramProductId')
                .val('');

            $('#hologramImagePreview')
                .html('');

            $('#hologramOgImagePreview')
                .html('');

            $('#hologramProductModalTitle')
                .text(
                    'Add Hologram Product'
                );

            $('#saveHologramProductBtn')
                .text(
                    'Save Product'
                );

        }
    );

});
</script>
@endsection