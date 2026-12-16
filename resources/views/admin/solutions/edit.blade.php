@extends('admin.layouts.app')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0">
                    {{ $solution->name }}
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
                        <a href="{{ route('solutions.index') }}">
                            Solutions
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        {{ $solution->name }}
                    </li>

                </ol>
            </div>

        </div>
    </div>
</div>


<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-8">

                <form
                    id="solutionForm"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf


                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Banner
                            </h3>
                        </div>


                        <div class="card-body">

                            <div class="form-group">

                                <label>
                                    Small Heading
                                </label>

                                <input
                                    type="text"
                                    name="banner_small_heading"
                                    class="form-control"
                                    value="{{ $solution->banner_small_heading }}"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Heading
                                </label>

                                <input
                                    type="text"
                                    name="banner_heading"
                                    class="form-control"
                                    value="{{ $solution->banner_heading }}"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Highlight Text
                                </label>

                                <input
                                    type="text"
                                    name="banner_highlight"
                                    class="form-control"
                                    value="{{ $solution->banner_highlight }}"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Description
                                </label>

                                <textarea
                                    name="banner_description"
                                    class="form-control"
                                    rows="5"
                                >{{ $solution->banner_description }}</textarea>

                            </div>


                            <div class="form-group">

                                <label>
                                    Banner Image
                                </label>

                                <input
                                    type="file"
                                    name="banner_image"
                                    class="form-control"
                                    accept="image/*"
                                >


                                @if($solution->banner_image)

                                    <div class="mt-3">

                                        <img
                                            src="{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/authentication/' . ltrim($solution->banner_image, '/') }}"
                                            class="img-thumbnail"
                                            style="max-width:400px;max-height:220px;object-fit:cover;"
                                        >

                                    </div>

                                @endif

                            </div>


                            <div class="form-group">

                                <label>
                                    Image Alt
                                </label>

                                <input
                                    type="text"
                                    name="banner_image_alt"
                                    class="form-control"
                                    value="{{ $solution->banner_image_alt }}"
                                >

                            </div>

                        </div>

                    </div>



                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">
                                Products
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="alert alert-info">

                                Select the products that should appear
                                on this solution page.

                            </div>


                            <div class="row">

                                @forelse($products as $product)

                                    <div class="col-md-6 mb-2">

                                        <div class="custom-control custom-checkbox">

                                            <input
                                                type="checkbox"
                                                class="custom-control-input"
                                                name="product_ids[]"
                                                value="{{ $product->id }}"
                                                id="product{{ $product->id }}"
                                                {{ in_array($product->id, $selectedProducts) ? 'checked' : '' }}
                                            >

                                            <label
                                                class="custom-control-label"
                                                for="product{{ $product->id }}"
                                            >

                                                {{ $product->name }}

                                            </label>

                                        </div>

                                    </div>

                                @empty

                                    <div class="col-12">

                                        <div class="alert alert-warning">
                                            No active products found.
                                        </div>

                                    </div>

                                @endforelse

                            </div>

                        </div>


                        <div class="card-footer">

                            <button
                                type="button"
                                class="btn btn-primary"
                                id="updateProductsBtn"
                            >

                                <i class="fas fa-save"></i>

                                Update Products

                            </button>

                        </div>

                    </div>



                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">
                                SEO Settings
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="form-group">

                                <label>
                                    Meta Title
                                </label>

                                <input
                                    type="text"
                                    name="meta_title"
                                    class="form-control"
                                    value="{{ $solution->meta_title }}"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Meta Description
                                </label>

                                <textarea
                                    name="meta_description"
                                    class="form-control"
                                    rows="4"
                                >{{ $solution->meta_description }}</textarea>

                            </div>


                            <div class="form-group">

                                <label>
                                    Meta Keywords
                                </label>

                                <textarea
                                    name="meta_keywords"
                                    class="form-control"
                                    rows="3"
                                >{{ $solution->meta_keywords }}</textarea>

                            </div>


                            <div class="form-group">

                                <label>
                                    Canonical URL
                                </label>

                                <input
                                    type="text"
                                    name="canonical_url"
                                    class="form-control"
                                    value="{{ $solution->canonical_url }}"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Robots
                                </label>

                                <select
                                    name="robots"
                                    class="form-control"
                                >

                                    <option
                                        value="index, follow"
                                        {{ $solution->robots == 'index, follow' ? 'selected' : '' }}
                                    >
                                        index, follow
                                    </option>

                                    <option
                                        value="noindex, nofollow"
                                        {{ $solution->robots == 'noindex, nofollow' ? 'selected' : '' }}
                                    >
                                        noindex, nofollow
                                    </option>

                                    <option
                                        value="index, nofollow"
                                        {{ $solution->robots == 'index, nofollow' ? 'selected' : '' }}
                                    >
                                        index, nofollow
                                    </option>

                                    <option
                                        value="noindex, follow"
                                        {{ $solution->robots == 'noindex, follow' ? 'selected' : '' }}
                                    >
                                        noindex, follow
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>



                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">
                                Open Graph
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="form-group">

                                <label>
                                    OG Title
                                </label>

                                <input
                                    type="text"
                                    name="og_title"
                                    class="form-control"
                                    value="{{ $solution->og_title }}"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    OG Description
                                </label>

                                <textarea
                                    name="og_description"
                                    class="form-control"
                                    rows="4"
                                >{{ $solution->og_description }}</textarea>

                            </div>


                            <div class="form-group">

                                <label>
                                    OG Image
                                </label>

                                <input
                                    type="file"
                                    name="og_image"
                                    class="form-control"
                                    accept="image/*"
                                >


                                @if($solution->og_image)

                                    <div class="mt-3">

                                        <img
                                            src="{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/authentication/' . ltrim($solution->og_image, '/') }}"
                                            class="img-thumbnail"
                                            style="max-width:300px;max-height:180px;object-fit:cover;"
                                        >

                                    </div>

                                @endif

                            </div>


                            <div class="form-group">

                                <label>
                                    OG Type
                                </label>

                                <input
                                    type="text"
                                    name="og_type"
                                    class="form-control"
                                    value="{{ $solution->og_type ?: 'website' }}"
                                >

                            </div>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="btn btn-primary btn-lg mb-4"
                        id="updateSolutionBtn"
                    >

                        <i class="fas fa-save"></i>

                        Update Solution

                    </button>


                </form>

            </div>



            <div class="col-md-4">

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Solution Information
                        </h3>

                    </div>


                    <div class="card-body">

                        <div class="form-group">

                            <label>
                                Solution Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solution->name }}"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Slug
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solution->slug }}"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            @if($solution->status)

                                <div>
                                    <span class="badge badge-success">
                                        Active
                                    </span>
                                </div>

                            @else

                                <div>
                                    <span class="badge badge-danger">
                                        Inactive
                                    </span>
                                </div>

                            @endif

                        </div>


                        <div class="form-group">

                            <label>
                                Frontend URL
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/' . $solution->slug . '/' }}"
                                readonly
                            >

                        </div>

                    </div>

                </div>



                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Holograms
                        </h3>

                    </div>


                    <div class="card-body">

                        <button
                            type="button"
                            class="btn btn-success btn-block"
                            data-toggle="modal"
                            data-target="#addHologramModal"
                        >

                            <i class="fas fa-plus"></i>

                            Add Hologram

                        </button>


                        <div
                            id="hologramList"
                            class="mt-3"
                        >

                            @forelse($holograms as $hologram)

                                <div
                                    class="border rounded p-2 mb-2"
                                    id="hologram{{ $hologram->id }}"
                                >

                                    <div class="d-flex">

                                        @if($hologram->image)

                                            <img
                                                src="{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/authentication/' . ltrim($hologram->image, '/') }}"
                                                style="width:65px;height:55px;object-fit:cover;"
                                                class="mr-2 rounded"
                                            >

                                        @endif


                                        <div class="flex-grow-1">

                                            <strong>
                                                {{ $hologram->title }}
                                            </strong>

                                            <small class="d-block text-muted">

                                                {{ \Illuminate\Support\Str::limit($hologram->short_description, 70) }}

                                            </small>

                                        </div>

                                    </div>


                                    <div class="mt-2">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary edit-hologram"
                                            data-id="{{ $hologram->id }}"
                                        >

                                            <i class="fas fa-edit"></i>

                                        </button>


                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger delete-hologram"
                                            data-id="{{ $hologram->id }}"
                                        >

                                            <i class="fas fa-trash"></i>

                                        </button>


                                        <button
                                            type="button"
                                            class="btn btn-sm {{ $hologram->status ? 'btn-success' : 'btn-secondary' }} status-hologram"
                                            data-id="{{ $hologram->id }}"
                                            data-status="{{ $hologram->status ? 1 : 0 }}"
                                        >

                                            {{ $hologram->status ? 'Active' : 'Inactive' }}

                                        </button>

                                    </div>

                                </div>

                            @empty

                                <div class="text-center text-muted py-3">

                                    No holograms added.

                                </div>

                            @endforelse

                        </div>

                    </div>

                </div>


                <a
                    href="{{ route('solutions.index') }}"
                    class="btn btn-secondary btn-block mb-4"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Solutions

                </a>

            </div>

        </div>

    </div>

</section>



<div
    class="modal fade"
    id="addHologramModal"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form
                id="addHologramForm"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="modal-header">

                    <h4 class="modal-title">
                        Add Hologram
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


                <div class="modal-body">

                    <div class="form-group">

                        <label>
                            Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            required
                        >

                    </div>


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


                    <div class="form-group">

                        <label>
                            Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Image Alt
                        </label>

                        <input
                            type="text"
                            name="image_alt"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Sort Order
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            class="form-control"
                            value="0"
                        >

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
                        class="btn btn-success"
                        id="addHologramBtn"
                    >
                        Add Hologram
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



<div
    class="modal fade"
    id="editHologramModal"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form
                id="editHologramForm"
                enctype="multipart/form-data"
            >

                @csrf

                <input
                    type="hidden"
                    id="editHologramId"
                >


                <div class="modal-header">

                    <h4 class="modal-title">
                        Edit Hologram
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


                <div class="modal-body">

                    <div class="form-group">

                        <label>
                            Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="edit_hologram_title"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Short Description
                        </label>

                        <textarea
                            name="short_description"
                            id="edit_hologram_short_description"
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
                            id="edit_hologram_description"
                            class="form-control"
                            rows="5"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*"
                        >

                        <div
                            id="editHologramImage"
                            class="mt-3"
                        ></div>

                    </div>


                    <div class="form-group">

                        <label>
                            Image Alt
                        </label>

                        <input
                            type="text"
                            name="image_alt"
                            id="edit_hologram_image_alt"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Sort Order
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            id="edit_hologram_sort_order"
                            class="form-control"
                        >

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
                        id="updateHologramBtn"
                    >
                        Update Hologram
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {


    const solutionForm =
        document.getElementById('solutionForm');


    solutionForm.addEventListener('submit', function (e) {

        e.preventDefault();


        const button =
            document.getElementById('updateSolutionBtn');


        const formData =
            new FormData(solutionForm);


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';


        fetch(
            "{{ route('solutions.update', $solution->id) }}",
            {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },

                body: formData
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

            if (data.success) {

                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message,
                    timer: 1300,
                    showConfirmButton: false
                });

                setTimeout(function () {
                    location.reload();
                }, 1300);

            }

        })

        .catch(error => {

            let message =
                'Something went wrong.';

            if (error.errors) {

                message =
                    Object.values(error.errors)
                    .flat()
                    .join('<br>');

            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: message
            });


            button.disabled = false;

            button.innerHTML =
                '<i class="fas fa-save"></i> Update Solution';

        });

    });



    document.getElementById('updateProductsBtn')
    .addEventListener('click', function () {

        const button = this;

        const checkedProducts =
            document.querySelectorAll(
                'input[name="product_ids[]"]:checked'
            );


        const formData =
            new FormData();


        checkedProducts.forEach(function (checkbox) {

            formData.append(
                'product_ids[]',
                checkbox.value
            );

        });


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';


        fetch(
            "{{ route('solutions.products.update', $solution->id) }}",
            {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },

                body: formData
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

            if (data.success) {

                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message,
                    timer: 1300,
                    showConfirmButton: false
                });

            }

        })

        .catch(error => {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Products could not be updated.'
            });

        })

        .finally(function () {

            button.disabled = false;

            button.innerHTML =
                '<i class="fas fa-save"></i> Update Products';

        });

    });



    document.getElementById('addHologramForm')
    .addEventListener('submit', function (e) {

        e.preventDefault();


        const form =
            this;

        const button =
            document.getElementById('addHologramBtn');


        const formData =
            new FormData(form);


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Adding...';


        fetch(
            "{{ route('solutions.holograms.store', $solution->id) }}",
            {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },

                body: formData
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

            if (data.success) {

                $('#addHologramModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Added',
                    text: data.message,
                    timer: 1300,
                    showConfirmButton: false
                });

                setTimeout(function () {
                    location.reload();
                }, 1300);

            }

        })

        .catch(error => {

            let message =
                'Something went wrong.';

            if (error.errors) {

                message =
                    Object.values(error.errors)
                    .flat()
                    .join('<br>');

            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: message
            });

        })

        .finally(function () {

            button.disabled = false;

            button.innerHTML =
                'Add Hologram';

        });

    });



    document.querySelectorAll('.edit-hologram')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;


            fetch(
                "{{ url('/admin/solution-holograms') }}/" + id,
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            )

            .then(response => response.json())

            .then(data => {

                if (!data.success) {
                    return;
                }


                const hologram =
                    data.hologram;


                document.getElementById('editHologramId').value =
                    hologram.id;

                document.getElementById('edit_hologram_title').value =
                    hologram.title || '';

                document.getElementById('edit_hologram_short_description').value =
                    hologram.short_description || '';

                document.getElementById('edit_hologram_description').value =
                    hologram.description || '';

                document.getElementById('edit_hologram_image_alt').value =
                    hologram.image_alt || '';

                document.getElementById('edit_hologram_sort_order').value =
                    hologram.sort_order || 0;


                const imageBox =
                    document.getElementById('editHologramImage');


                imageBox.innerHTML = '';


                if (data.image_url) {

                    imageBox.innerHTML =
                        '<img src="' +
                        data.image_url +
                        '" class="img-thumbnail" style="max-width:250px;max-height:150px;">';

                }


                $('#editHologramModal').modal('show');

            })

            .catch(error => {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Unable to load hologram.'
                });

            });

        });

    });



    document.getElementById('editHologramForm')
    .addEventListener('submit', function (e) {

        e.preventDefault();


        const id =
            document.getElementById('editHologramId').value;


        const formData =
            new FormData(this);


        const button =
            document.getElementById('updateHologramBtn');


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';


        fetch(
            "{{ url('/admin/solution-holograms') }}/" +
            id +
            "/update",
            {
                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },

                body: formData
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

            if (data.success) {

                $('#editHologramModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message,
                    timer: 1300,
                    showConfirmButton: false
                });

                setTimeout(function () {
                    location.reload();
                }, 1300);

            }

        })

        .catch(error => {

            let message =
                'Something went wrong.';

            if (error.errors) {

                message =
                    Object.values(error.errors)
                    .flat()
                    .join('<br>');

            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: message
            });

        })

        .finally(function () {

            button.disabled = false;

            button.innerHTML =
                'Update Hologram';

        });

    });



    document.querySelectorAll('.status-hologram')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;

            const currentStatus =
                parseInt(
                    this.dataset.status
                );

            const newStatus =
                currentStatus ? 0 : 1;


            fetch(
                "{{ url('/admin/solution-holograms') }}/" +
                id +
                "/status",
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },

                    body: JSON.stringify({
                        status: newStatus
                    })
                }
            )

            .then(response => response.json())

            .then(data => {

                if (data.success) {

                    button.dataset.status =
                        newStatus;

                    button.textContent =
                        newStatus
                        ? 'Active'
                        : 'Inactive';

                    button.classList.toggle(
                        'btn-success',
                        newStatus === 1
                    );

                    button.classList.toggle(
                        'btn-secondary',
                        newStatus === 0
                    );

                }

            });

        });

    });



    document.querySelectorAll('.delete-hologram')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;


            Swal.fire({

                title: 'Delete Hologram?',

                text: 'This hologram will be permanently deleted.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Yes, Delete',

                cancelButtonText: 'Cancel'

            })

            .then(result => {

                if (!result.isConfirmed) {
                    return;
                }


                fetch(
                    "{{ url('/admin/solution-holograms') }}/" +
                    id,
                    {
                        method: 'DELETE',

                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        }
                    }
                )

                .then(response => response.json())

                .then(data => {

                    if (data.success) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text: data.message,
                            timer: 1200,
                            showConfirmButton: false
                        });

                        setTimeout(function () {
                            location.reload();
                        }, 1200);

                    }

                });

            });

        });

    });

});

</script>

@endsection