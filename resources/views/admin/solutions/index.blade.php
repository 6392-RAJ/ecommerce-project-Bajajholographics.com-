@extends('admin.layouts.app')

@section('content')
<style>

.solution-table-image {
    width: 100px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ddd;
}

</style>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0">Solutions</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">
                        Solutions
                    </li>
                </ol>
            </div>

        </div>
    </div>
</div>


<section class="content">

    <div class="container-fluid">

        <div class="card card-dark">

            <div class="card-header">

                <h3 class="card-title">
                    All Solutions
                </h3>

                <div class="card-tools">

                    <button
                        type="button"
                        class="btn btn-success btn-sm"
                        id="addSolutionBtn">

                        <i class="fas fa-plus"></i>
                        Add Solution

                    </button>

                </div>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>

                            <tr>

                                <th width="60">
                                    #
                                </th>

                                <th width="100">
                                    Image
                                </th>

                                <th>
                                    Solution Name
                                </th>

                                <th>
                                    Icon
                                </th>

                                <th>
                                    Slug
                                </th>

                                <th width="120">
                                    Status
                                </th>

                                <th width="130">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($solutions as $solution)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>

                                        @if($solution->image)

                                            <img
                                                src="{{ rtrim(env('FRONTEND_URL'), '/') }}/solution/{{ $solution->image }}"
                                                alt="{{ $solution->name }}"
                                                class="solution-table-image">

                                        @else

                                            <span class="text-muted">
                                                No Image
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <strong>
                                            {{ $solution->name }}
                                        </strong>

                                    </td>
                                    <td>

                                        @if($solution->icon)

                                            <i class="fas fa-{{ $solution->icon }}"></i>

                                            <span class="ml-1">
                                                {{ $solution->icon }}
                                            </span>

                                        @else

                                            <span class="text-muted">
                                                -
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <code>
                                            {{ $solution->slug }}
                                        </code>

                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-sm statusBtn
                                                {{ $solution->status ? 'btn-success' : 'btn-danger' }}"
                                            data-id="{{ $solution->id }}"
                                            data-status="{{ $solution->status ? 1 : 0 }}">

                                            {{ $solution->status ? 'Active' : 'Inactive' }}

                                        </button>

                                    </td>

                                    <td>

                                        <button type="button"
                                            class="btn btn-sm btn-primary editBtn" data-id="{{ $solution->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>


                                        <button type="button"
                                            class="btn btn-sm btn-danger            deleteBtn" data-id="{{ $solution->id }}" data-name="{{ $solution->name }}">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="text-center">

                                        No solutions found.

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


<div class="modal fade" id="addSolutionModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title"> Add Solution </h4>

                <button type="button" class="close" data-dismiss="modal">

                    <span>
                        &times;
                    </span>

                </button>

            </div>


            <form id="addSolutionForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <div class="form-group">

                        <label>Solution Name</label>

                        <input
                            type="text"
                            name="name"
                            id="addSolutionName"
                            class="form-control"
                            placeholder="Enter solution name"
                            required>

                    </div>

                    <div class="form-group">

                        <label>
                            Icon
                        </label>

                        <input
                            type="text"
                            name="icon"
                            id="addSolutionIcon"
                            class="form-control"
                            placeholder="Example: shield">

                        <small class="text-muted">
                            Example: shield, check-circle, qrcode
                        </small>

                    </div>

                    <div class="form-group">

                        <label>
                            Solution Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="addSolutionImage"
                            class="form-control"
                            accept="image/*">

                        <small class="text-muted">
                            JPG, JPEG, PNG, WEBP or SVG. Maximum 5MB.
                        </small>

                    </div>


                    <div id="addImagePreviewWrapper" class="mb-3"
                        style="display:none;">

                        <img id="addSolutionImagePreview" src=""
                            alt="Preview" style="
                                width:150px;
                                height:90px;
                                object-fit:cover;
                                border-radius:6px;
                                border:1px solid #ddd;">

                    </div>

                    <div class="form-group">

                        <label>Slug</label>
                        <input type="text" id="addSolutionSlug"
                            class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Short Heading</label>
                    
                        <input
                            type="text"
                            id="addSolutionShortHeading"
                            name="heading"
                            class="form-control"
                            placeholder="Enter short heading"
                        >
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1"> Active </option>
                            <option value="0"> Inactive </option>
                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i>
                        Save Solution
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<div class="modal fade" id="solutionModal" tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title">
                    Update Solution
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                    <span>
                        &times;
                    </span>

                </button>

            </div>


            <form id="solutionForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="solutionId">

                <div class="modal-body">

                    <div class="form-group">

                        <label>Solution Name</label>

                        <input type="text" id="solutionName" name="name"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>
                            Icon
                        </label>

                        <input
                            type="text"
                            id="solutionIcon"
                            name="icon"
                            class="form-control"
                            placeholder="Example: shield">

                    </div>

                    <div class="form-group">

                        <label>
                            Solution Image
                        </label>

                        <input
                            type="file"
                            id="solutionImage"
                            name="image"
                            class="form-control"
                            accept="image/*">

                        <small class="text-muted">
                            Leave empty to keep existing image.
                        </small>

                    </div>


                    <div
                        id="solutionImagePreviewWrapper"
                        class="mb-3"
                        style="display:none;">

                        <label>
                            Current Image
                        </label>

                        <br>

                        <img
                            id="solutionImagePreview"
                            src=""
                            alt="Solution Image"
                            style="
                                width:150px;
                                height:90px;
                                object-fit:cover;
                                border-radius:6px;
                                border:1px solid #ddd;
                            ">

                    </div>

                    <div class="form-group">

                        <label>
                            Slug
                        </label>

                        <input
                            type="text"
                            id="solutionSlug"
                            class="form-control"
                            readonly>

                    </div>
                    <div class="form-group">
                        <label>Short Heading</label>
                    
                        <textarea
                            id="solutionShortHeading"
                            name="heading"
                            class="form-control"
                            placeholder="Enter short heading"
                            rows="3"
                        ></textarea>
                    </div>


                    <div class="form-group">

                        <label>
                            Status
                        </label>

                        <select
                            id="solutionStatus"
                            name="status"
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

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const addSolutionBtn =document.getElementById('addSolutionBtn');
    const addSolutionForm =document.getElementById('addSolutionForm');


    if (addSolutionBtn) {

        addSolutionBtn.addEventListener(
            'click',
            function () {

                addSolutionForm.reset();

                document.getElementById('addSolutionSlug').value = '';
                document.getElementById('addImagePreviewWrapper'
                        ).style.display = 'none';
                document.getElementById('addSolutionImagePreview'
                    ).src = '';

                $('#addSolutionModal').modal('show');

            }
        );

    }


    /* ========================================================
       AUTO SLUG
    ======================================================== */

    const addSolutionName =document.getElementById('addSolutionName');
    const addSolutionSlug =document.getElementById('addSolutionSlug');


    if (addSolutionName) {

        addSolutionName.addEventListener('input',
            function () {
                addSolutionSlug.value =
                    this.value
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '');

            }
        );

    }



    /* ========================================================
       ADD IMAGE PREVIEW
    ======================================================== */

    const addSolutionImage =
        document.getElementById('addSolutionImage');


    if (addSolutionImage) {

        addSolutionImage.addEventListener(
            'change',
            function () {

                const file = this.files[0];

                const wrapper =
                    document.getElementById(
                        'addImagePreviewWrapper'
                    );

                const preview = document.getElementById(
                        'addSolutionImagePreview');


                if (!file) {

                    wrapper.style.display = 'none';
                    preview.src = '';

                    return;
                }


                const reader =
                    new FileReader();


                reader.onload = function (e) {
                    preview.src = e.target.result;
                    wrapper.style.display = 'block';
                };


                reader.readAsDataURL(file);

            }
        );

    }



    /* ========================================================
       ADD FORM SUBMIT
    ======================================================== */

   if (addSolutionForm) {

    addSolutionForm.addEventListener('submit', function (e) {

        e.preventDefault();

        const formData = new FormData(addSolutionForm);

        fetch("{{ route('solutions.store') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })

        .then(async response => {

            const data = await response.json();

            if (!response.ok) {
                throw {
                    status: response.status,
                    data: data
                };
            }

            return data;
        })

        .then(data => {

            if (data.success) {

                $('#addSolutionModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Added',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                })
                .then(() => {
                    location.reload();
                });
            }
        })

        .catch(error => {

            console.error('Solution Store Error:', error);

            let message = 'Something went wrong.';
            let title = 'Error';
            let icon = 'error';

            if (error.status === 409) {

                title = 'Already Exists';
                icon = 'warning';

                message =
                    error.data?.message ||
                    'This solution already exists.';

            } else if (error.status === 422) {

                title = 'Validation Error';
                icon = 'warning';

                if (error.data?.errors) {

                    const errors = error.data.errors;

                    message = Object.values(errors)
                        .flat()
                        .join('<br>');

                } else {

                    message =
                        error.data?.message ||
                        'Please check the form.';
                }

            } else if (error.status === 404) {

                title = 'Route Error';
                icon = 'error';

                message =
                    'The solution store route was not found.';

            } else if (error.status === 500) {

                title = 'Server Error';
                icon = 'error';

                message =
                    error.data?.message ||
                    'Something went wrong on the server.';
            }

            Swal.fire({
                icon: icon,
                title: title,
                html: message
            });

        });

    });
}



    /* ========================================================
       EDIT SOLUTION
    ======================================================== */

    const solutionForm =
        document.getElementById('solutionForm');


    document.querySelectorAll('.editBtn')
        .forEach(function (button) {


            button.addEventListener(
                'click',
                function () {
                    


                    const id = this.dataset.id;
                    

                    fetch("{{ url('/solutions') }}/"
                            + id
                            + "/edit",
                            {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            }
                        )

                    .then(response =>response.json())
                    .then(data => {

                        if (!data.success) {
                            Swal.fire(
                                'Error',
                                data.message ||
                                'Unable to load solution.',
                                'error');

                            return;

                        }


                        const solution =data.solution;

                        document.getElementById('solutionId').value =
                            solution.id;
                            
                        document.getElementById('solutionName').value =
                            solution.name || '';

                        document.getElementById('solutionIcon').value =
                            solution.icon || '';

                        document.getElementById('solutionSlug').value =
                            solution.slug || '';
                            
                        document.getElementById('solutionShortHeading').value =
                                solution.heading || '';
                            
                        document.getElementById('solutionStatus').value =
                            solution.status
                                ? '1'
                                : '0';

                        const imagePreview =document.getElementById(
                                'solutionImagePreview');

                        const imageWrapper =document.getElementById(
                                'solutionImagePreviewWrapper');


                        if (solution.image_url) {

                            imagePreview.src =
                                solution.image_url;

                            imageWrapper.style.display =
                                'block';

                        } else {

                            imagePreview.src = '';

                            imageWrapper.style.display =
                                'none';

                        }

                        $('#solutionModal')
                            .modal('show');

                    })

                    .catch(error => {
                        console.error(error);
                        Swal.fire(
                            'Error',
                            'Unable to load solution.',
                            'error'
                        );

                    });

                }
            );

        });



    /* ========================================================
       EDIT IMAGE PREVIEW
    ======================================================== */

    const solutionImage =document.getElementById('solutionImage');


    if (solutionImage) {

        solutionImage.addEventListener('change',
            function () {

                const file = this.files[0];


                if (!file) {
                    return;
                }


                const reader = new FileReader();


                const preview = document.getElementById(
                        'solutionImagePreview');


                const wrapper = document.getElementById(
                        'solutionImagePreviewWrapper');


                reader.onload = function (e) {
                    preview.src = e.target.result;
                    wrapper.style.display = 'block';
                };


                reader.readAsDataURL(file);

            }
        );

    }


    /* ========================================================
       UPDATE SOLUTION
    ======================================================== */

    if (solutionForm) {

        solutionForm.addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const id =document.getElementById(
                        'solutionId').value;
                const formData =new FormData(solutionForm);


                fetch("{{ url('/solutions') }}/"
                        + id
                        + "/update",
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


                    if (data.success) {

                        $('#solutionModal')
                            .modal('hide');


                        Swal.fire({

                            icon: 'success',

                            title: 'Updated',

                            text: data.message,

                            timer: 1500,

                            showConfirmButton: false

                        })
                        .then(() => {

                            location.reload();

                        });

                    }

                })

                .catch(error => {

                    console.error(error);


                    let message =
                        'Something went wrong.';


                    if (
                        error.data &&
                        error.data.message
                    ) {

                        message =
                            error.data.message;

                    }


                    Swal.fire(
                        'Error',
                        message,
                        'error'
                    );

                });

            }
        );

    }



    /* ========================================================
       STATUS
    ======================================================== */

    document.querySelectorAll('.statusBtn')
        .forEach(function (button) {


            button.addEventListener(
                'click',
                function () {


                    const id =this.dataset.id;
                    const currentStatus =this.dataset.status;


                    const newStatus =currentStatus == 1 ? 0 : 1;


                    fetch("{{ url('/solutions') }}/"
                        + id
                        + "/status",
                        {
                            method: 'POST',
                    
                            headers: {
                                'Content-Type': 'application/json',
                    
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                    
                                'X-Requested-With': 'XMLHttpRequest',
                    
                                'Accept': 'application/json'
                            },
                    
                            body: JSON.stringify({
                                status: newStatus
                            })
                        }
                    )

                    .then(response =>response.json())

                    .then(data => {


                        if (data.success) {

                            Swal.fire({

                                icon: 'success',
                                title: 'Updated',
                                text: data.message,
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
                            'Something went wrong.',
                            'error'
                        );

                    });

                }
            );

        });


    document.querySelectorAll('.deleteBtn')
        .forEach(function (button) {


            button.addEventListener('click',
                function () {

                    const id =this.dataset.id;
                    const name =this.dataset.name;


                    Swal.fire({
                        title: 'Delete Solution?',
                        text:
                            'Are you sure you want to delete "' +
                            name +
                            '"?',

                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText:'Yes, delete it!'

                    })
                    .then(result => {


                        if (!result.isConfirmed) {
                            return;
                        }


                        fetch("{{ url('/solutions') }}/" + id, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                        
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })

                        .then(response =>
                            response.json()
                        )

                        .then(data => {


                            if (data.success) {

                                Swal.fire({

                                    icon: 'success',
                                    title: 'Deleted',
                                    text:data.message,
                                    timer: 1500,
                                    showConfirmButton:false
                                })
                                .then(() => {

                                    location.reload();

                                });

                            } else {

                                Swal.fire(
                                    'Error',
                                    data.message ||
                                    'Unable to delete solution.',
                                    'error'
                                );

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

                    });

                }
            );

        });


});

</script>

@endsection