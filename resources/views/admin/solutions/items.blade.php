@extends('admin.layouts.app')

@section('content')

<div class="content-header">
    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1 class="m-0">
                    Section Items
                </h1>

                <small class="text-muted">
                    {{ $solution->name }} /
                    {{ $section->heading ?: $section->main_heading ?: 'Section' }}
                </small>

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

                    <li class="breadcrumb-item">
                        <a href="{{ route('solutions.sections', $solution->id) }}">
                            Sections
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Items
                    </li>

                </ol>

            </div>

        </div>

    </div>
</div>


<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-4">

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Add Item
                        </h3>

                    </div>


                    <form
                        id="itemForm"
                        enctype="multipart/form-data"
                    >

                        @csrf

                        <div class="card-body">

                            <div class="form-group">

                                <label>
                                    Label
                                </label>

                                <input
                                    type="text"
                                    name="label"
                                    class="form-control"
                                >

                            </div>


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
                                    Button Text
                                </label>

                                <input
                                    type="text"
                                    name="button_text"
                                    class="form-control"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Button URL
                                </label>

                                <input
                                    type="text"
                                    name="button_url"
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


                        <div class="card-footer">

                            <button
                                type="submit"
                                class="btn btn-primary btn-block"
                                id="addItemBtn"
                            >

                                <i class="fas fa-plus"></i>

                                Add Item

                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Items
                        </h3>

                    </div>


                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover mb-0">

                                <thead>

                                    <tr>

                                        <th width="60">
                                            #
                                        </th>

                                        <th width="100">
                                            Image
                                        </th>

                                        <th>
                                            Item
                                        </th>

                                        <th width="90">
                                            Order
                                        </th>

                                        <th width="120">
                                            Status
                                        </th>

                                        <th width="180">
                                            Action
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @forelse($items as $item)

                                        <tr>

                                            <td>
                                                {{ $loop->iteration }}
                                            </td>


                                            <td>

                                                @if($item->image)

                                                    <img
                                                        src="{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/authentication/' . ltrim($item->image, '/') }}"
                                                        style="width:70px;height:55px;object-fit:cover;"
                                                        class="img-thumbnail"
                                                    >

                                                @else

                                                    <span class="text-muted">
                                                        No Image
                                                    </span>

                                                @endif

                                            </td>


                                            <td>

                                                @if($item->label)

                                                    <small class="text-muted">
                                                        {{ $item->label }}
                                                    </small>

                                                @endif

                                                <strong class="d-block">
                                                    {{ $item->title }}
                                                </strong>

                                                @if($item->description)

                                                    <small class="text-muted">
                                                        {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                                                    </small>

                                                @endif

                                            </td>


                                            <td>
                                                {{ $item->sort_order }}
                                            </td>


                                            <td>

                                                <div class="custom-control custom-switch">

                                                    <input
                                                        type="checkbox"
                                                        class="custom-control-input item-status"
                                                        id="itemStatus{{ $item->id }}"
                                                        data-id="{{ $item->id }}"
                                                        {{ $item->status ? 'checked' : '' }}
                                                    >

                                                    <label
                                                        class="custom-control-label"
                                                        for="itemStatus{{ $item->id }}"
                                                    >

                                                        <span class="item-status-text">
                                                            {{ $item->status ? 'Active' : 'Inactive' }}
                                                        </span>

                                                    </label>

                                                </div>

                                            </td>


                                            <td>

                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-primary edit-item"
                                                    data-id="{{ $item->id }}"
                                                >

                                                    <i class="fas fa-edit"></i>

                                                </button>


                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger delete-item"
                                                    data-id="{{ $item->id }}"
                                                >

                                                    <i class="fas fa-trash"></i>

                                                </button>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td
                                                colspan="6"
                                                class="text-center py-4"
                                            >

                                                No items found.

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                <a
                    href="{{ route('solutions.sections', $solution->id) }}"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Sections

                </a>

            </div>

        </div>

    </div>

</section>


<div
    class="modal fade"
    id="editItemModal"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form
                id="editItemForm"
                enctype="multipart/form-data"
            >

                @csrf

                <input
                    type="hidden"
                    id="editItemId"
                >


                <div class="modal-header">

                    <h4 class="modal-title">
                        Edit Item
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
                            Label
                        </label>

                        <input
                            type="text"
                            name="label"
                            id="edit_label"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="edit_title"
                            class="form-control"
                            required
                        >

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
                            id="currentItemImage"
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
                            id="edit_image_alt"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Button Text
                        </label>

                        <input
                            type="text"
                            name="button_text"
                            id="edit_button_text"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Button URL
                        </label>

                        <input
                            type="text"
                            name="button_url"
                            id="edit_button_url"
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
                            id="edit_sort_order"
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
                        id="updateItemBtn"
                    >
                        Update Item
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection


@section('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {


    const itemForm =
        document.getElementById('itemForm');


    itemForm.addEventListener('submit', function (e) {

        e.preventDefault();


        const button =
            document.getElementById('addItemBtn');


        const formData =
            new FormData(itemForm);


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Adding...';


        fetch(
            "{{ route('solutions.items.store', $section->id) }}",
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

            const data = await response.json();

            if (!response.ok) {
                throw data;
            }

            return data;

        })

        .then(data => {

            if (data.success) {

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

            button.disabled = false;

            button.innerHTML =
                '<i class="fas fa-plus"></i> Add Item';

        });

    });


    document.querySelectorAll('.edit-item')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;


            fetch(
                "{{ url('/admin/solution-section-items') }}/" + id,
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


                const item =
                    data.item;


                document.getElementById('editItemId').value =
                    item.id;

                document.getElementById('edit_label').value =
                    item.label || '';

                document.getElementById('edit_title').value =
                    item.title || '';

                document.getElementById('edit_description').value =
                    item.description || '';

                document.getElementById('edit_image_alt').value =
                    item.image_alt || '';

                document.getElementById('edit_button_text').value =
                    item.button_text || '';

                document.getElementById('edit_button_url').value =
                    item.button_url || '';

                document.getElementById('edit_sort_order').value =
                    item.sort_order || 0;


                const imageBox =
                    document.getElementById('currentItemImage');


                imageBox.innerHTML = '';


                if (item.image) {

                    imageBox.innerHTML =
                        '<img src="' +
                        "{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/authentication/' }}" +
                        item.image +
                        '" class="img-thumbnail" style="max-width:250px;max-height:150px;">';

                }


                $('#editItemModal').modal('show');

            })

            .catch(error => {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Unable to load item.'
                });

            });

        });

    });


    document.getElementById('editItemForm')
    .addEventListener('submit', function (e) {

        e.preventDefault();


        const id =
            document.getElementById('editItemId').value;


        const formData =
            new FormData(this);


        const button =
            document.getElementById('updateItemBtn');


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';


        fetch(
            "{{ url('/admin/solution-section-items') }}/" +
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

            const data = await response.json();

            if (!response.ok) {
                throw data;
            }

            return data;

        })

        .then(data => {

            if (data.success) {

                $('#editItemModal').modal('hide');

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
                'Update Item';

        });

    });


    document.querySelectorAll('.item-status')
    .forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            const id =
                this.dataset.id;

            const status =
                this.checked ? 1 : 0;

            const currentCheckbox =
                this;


            fetch(
                "{{ url('/admin/solution-section-items') }}/" +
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
                        status: status
                    })
                }
            )

            .then(response => response.json())

            .then(data => {

                if (data.success) {

                    const text =
                        currentCheckbox
                        .closest('.custom-control')
                        .querySelector('.item-status-text');

                    text.textContent =
                        status ? 'Active' : 'Inactive';


                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: data.message,
                        timer: 1000,
                        showConfirmButton: false
                    });

                } else {

                    currentCheckbox.checked =
                        !currentCheckbox.checked;

                }

            })

            .catch(error => {

                currentCheckbox.checked =
                    !currentCheckbox.checked;

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Status update failed.'
                });

            });

        });

    });


    document.querySelectorAll('.delete-item')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;


            Swal.fire({

                title: 'Delete Item?',

                text: 'This item will be permanently deleted.',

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
                    "{{ url('/admin/solution-section-items') }}/" +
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

                })

                .catch(error => {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Unable to delete item.'
                    });

                });

            });

        });

    });

});

</script>

@endsection