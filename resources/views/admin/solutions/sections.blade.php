@extends('admin.layouts.app')

@section('content')

<div class="content-header">
    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0">
                    {{ $solution->name }} - Sections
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
                        Sections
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
                            Add Section
                        </h3>
                    </div>

                    <form
                        id="sectionForm"
                        enctype="multipart/form-data"
                    >

                        @csrf

                        <div class="card-body">

                            <div class="form-group">

                                <label>Section Type</label>

                                <select
                                    name="section_type"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        Select Section Type
                                    </option>

                                    <option value="banner">
                                        Banner
                                    </option>

                                    <option value="content">
                                        Content
                                    </option>

                                    <option value="cards">
                                        Cards
                                    </option>

                                    <option value="features">
                                        Features
                                    </option>

                                    <option value="products">
                                        Products
                                    </option>

                                    <option value="advantages">
                                        Advantages
                                    </option>

                                    <option value="cta">
                                        CTA
                                    </option>

                                    <option value="custom">
                                        Custom
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label>Main Heading</label>

                                <input
                                    type="text"
                                    name="main_heading"
                                    class="form-control"
                                >

                            </div>


                            <div class="form-group">

                                <label>Heading</label>

                                <input
                                    type="text"
                                    name="heading"
                                    class="form-control"
                                >

                            </div>


                            <div class="form-group">

                                <label>Short Description</label>

                                <textarea
                                    name="short_description"
                                    class="form-control"
                                    rows="3"
                                ></textarea>

                            </div>


                            <div class="form-group">

                                <label>Content</label>

                                <textarea
                                    name="content"
                                    class="form-control"
                                    rows="5"
                                ></textarea>

                            </div>


                            <div class="form-group">

                                <label>Image</label>

                                <input
                                    type="file"
                                    name="image"
                                    class="form-control"
                                    accept="image/*"
                                >

                            </div>


                            <div class="form-group">

                                <label>Image Alt</label>

                                <input
                                    type="text"
                                    name="image_alt"
                                    class="form-control"
                                >

                            </div>


                            <div class="form-group">

                                <label>Sort Order</label>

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
                                id="addSectionBtn"
                            >

                                <i class="fas fa-plus"></i>

                                Add Section

                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Sections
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

                                        <th>
                                            Section
                                        </th>

                                        <th>
                                            Type
                                        </th>

                                        <th>
                                            Order
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th width="220">
                                            Action
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @forelse($sections as $section)

                                        <tr>

                                            <td>
                                                {{ $loop->iteration }}
                                            </td>


                                            <td>

                                                <strong>
                                                    {{ $section->heading ?: $section->main_heading ?: 'Untitled Section' }}
                                                </strong>

                                            </td>


                                            <td>

                                                <span class="badge badge-info">
                                                    {{ ucfirst($section->section_type) }}
                                                </span>

                                            </td>


                                            <td>
                                                {{ $section->sort_order }}
                                            </td>


                                            <td>

                                                <div class="custom-control custom-switch">

                                                    <input
                                                        type="checkbox"
                                                        class="custom-control-input section-status"
                                                        id="sectionStatus{{ $section->id }}"
                                                        data-id="{{ $section->id }}"
                                                        {{ $section->status ? 'checked' : '' }}
                                                    >

                                                    <label
                                                        class="custom-control-label"
                                                        for="sectionStatus{{ $section->id }}"
                                                    >
                                                        <span class="section-status-text">
                                                            {{ $section->status ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </label>

                                                </div>

                                            </td>


                                            <td>

                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-primary edit-section"
                                                    data-id="{{ $section->id }}"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                    Edit
                                                </button>


                                                <a
                                                    href="{{ route('solutions.sections', $solution->id) }}?section={{ $section->id }}"
                                                    class="btn btn-sm btn-info"
                                                >
                                                    <i class="fas fa-list"></i>
                                                    Items
                                                </a>


                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger delete-section"
                                                    data-id="{{ $section->id }}"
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

                                                No sections found.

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


<div
    class="modal fade"
    id="editSectionModal"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form
                id="editSectionForm"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="modal-header">

                    <h4 class="modal-title">
                        Edit Section
                    </h4>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal"
                    >
                        <span>&times;</span>
                    </button>

                </div>


                <div class="modal-body">

                    <input
                        type="hidden"
                        id="editSectionId"
                    >


                    <div class="form-group">

                        <label>Section Type</label>

                        <select
                            name="section_type"
                            id="edit_section_type"
                            class="form-control"
                            required
                        >

                            <option value="banner">
                                Banner
                            </option>

                            <option value="content">
                                Content
                            </option>

                            <option value="cards">
                                Cards
                            </option>

                            <option value="features">
                                Features
                            </option>

                            <option value="products">
                                Products
                            </option>

                            <option value="advantages">
                                Advantages
                            </option>

                            <option value="cta">
                                CTA
                            </option>

                            <option value="custom">
                                Custom
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Main Heading</label>

                        <input
                            type="text"
                            name="main_heading"
                            id="edit_main_heading"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>Heading</label>

                        <input
                            type="text"
                            name="heading"
                            id="edit_heading"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>Short Description</label>

                        <textarea
                            name="short_description"
                            id="edit_short_description"
                            class="form-control"
                            rows="3"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>Content</label>

                        <textarea
                            name="content"
                            id="edit_content"
                            class="form-control"
                            rows="5"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>Image</label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*"
                        >

                        <div id="currentSectionImage" class="mt-3"></div>

                    </div>


                    <div class="form-group">

                        <label>Image Alt</label>

                        <input
                            type="text"
                            name="image_alt"
                            id="edit_image_alt"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>Sort Order</label>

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
                        id="updateSectionBtn"
                    >
                        Update Section
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {


    const sectionForm =
        document.getElementById('sectionForm');


    sectionForm.addEventListener('submit', function (e) {

        e.preventDefault();


        const button =
            document.getElementById('addSectionBtn');


        const formData =
            new FormData(sectionForm);


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Adding...';


        fetch(
            "{{ route('solutions.sections.store', $solution->id) }}",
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
                '<i class="fas fa-plus"></i> Add Section';

        });

    });


    document.querySelectorAll('.edit-section')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id = this.dataset.id;


            fetch(
                "{{ url('/admin/solution-sections') }}/" + id,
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


                const section =
                    data.section;


                document.getElementById('editSectionId').value =
                    section.id;

                document.getElementById('edit_section_type').value =
                    section.section_type || '';

                document.getElementById('edit_main_heading').value =
                    section.main_heading || '';

                document.getElementById('edit_heading').value =
                    section.heading || '';

                document.getElementById('edit_short_description').value =
                    section.short_description || '';

                document.getElementById('edit_content').value =
                    section.content || '';

                document.getElementById('edit_image_alt').value =
                    section.image_alt || '';

                document.getElementById('edit_sort_order').value =
                    section.sort_order || 0;


                const imageBox =
                    document.getElementById('currentSectionImage');


                imageBox.innerHTML = '';


                if (section.image) {

                    imageBox.innerHTML =
                        '<img src="' +
                        "{{ rtrim(env('FRONTEND_URL'), '/') . '/solution/' }}" +
                        section.image +
                        '" class="img-thumbnail" style="max-width:250px;max-height:150px;">';

                }


                $('#editSectionModal').modal('show');

            })

            .catch(error => {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Unable to load section.'
                });

            });

        });

    });


    document.getElementById('editSectionForm')
    .addEventListener('submit', function (e) {

        e.preventDefault();


        const id =
            document.getElementById('editSectionId').value;


        const formData =
            new FormData(this);


        const button =
            document.getElementById('updateSectionBtn');


        button.disabled = true;

        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';


        fetch(
            "{{ url('/admin/solution-sections') }}/" +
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

                $('#editSectionModal').modal('hide');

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
                'Update Section';

        });

    });


    document.querySelectorAll('.section-status')
    .forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            const id =
                this.dataset.id;

            const status =
                this.checked ? 1 : 0;

            const currentCheckbox =
                this;


            fetch(
                "{{ url('/admin/solution-sections') }}/" +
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
                        .querySelector('.section-status-text');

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


    document.querySelectorAll('.delete-section')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;


            Swal.fire({

                title: 'Delete Section?',

                text: 'This will also delete its items.',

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
                    "{{ url('/admin/solution-sections') }}/" +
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
                        text: 'Unable to delete section.'
                    });

                });

            });

        });

    });

});

</script>

@endsection