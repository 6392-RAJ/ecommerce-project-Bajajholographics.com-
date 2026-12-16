@extends('admin.layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<section class="content-header">

    <div class="container-fluid">

        <h1>
            Solution Holograms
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
Add Solution
</h3>

</div>


<form id="solutionForm" enctype="multipart/form-data">
@csrf
<div class="card-body">

<div class="form-group">
    <label>Category</label>
    <input type="text" name="category"class="form-control" placeholder="Category">
</div>


<!-- BADGE -->

<div class="form-group">

<label>
Badge
</label>

<input
    type="text"
    name="badge"
    class="form-control"
    placeholder="badge"
>

</div>


<!-- TITLE -->

<div class="form-group">

<label>
Title
</label>

<input
    type="text"
    name="title"
    class="form-control"
    placeholder="title"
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
    placeholder="slug"
>

<small class="text-muted">
Leave blank to generate automatically.
</small>

</div>


<!-- IMAGE -->

<div class="form-group">

<label>
Solution Image
</label>

<input
    type="file"
    name="image"
    class="form-control"
    accept=".jpg,.jpeg,.png,.webp"
    required
>

<small class="text-danger">
JPG, JPEG, PNG, WEBP — Maximum 5 MB
</small>

</div>


<!-- SHORT DESCRIPTION -->

<div class="form-group">

<label>
Short Description
</label>

<textarea
    name="short_description"
    class="form-control"
    rows="4"
    placeholder="Created using optical master lithography..."
></textarea>

</div>


<!-- FULL DESCRIPTION -->

<div class="form-group">

<label>
Full Description
</label>

<textarea
    name="description"
    class="form-control"
    rows="6"
    placeholder="Enter complete technical description..."
></textarea>

</div>


<!-- BUTTON TEXT -->

<div class="form-group">

<label>
Button Text
</label>

<input
    type="text"
    name="button_text"
    class="form-control"
    value="View Technical Specs"
>

</div>


<!-- BUTTON URL -->

<div class="form-group">

<label>
Button URL
</label>

<input
    type="text"
    name="button_url"
    class="form-control"
    placeholder="/solutions/anti-counterfeiting.php"
>

</div>


<hr>


<h5 class="mb-3">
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
    maxlength="255"
    placeholder="High Security Anti-Cloning Holograms"
>

<small class="text-muted">
Recommended: 50–60 characters
</small>

</div>


<!-- META DESCRIPTION -->

<div class="form-group">

<label>
Meta Description
</label>

<textarea
    name="meta_description"
    class="form-control"
    rows="4"
    placeholder="Discover high security anti-cloning holograms for advanced product authentication..."
></textarea>

<small class="text-muted">
Recommended: around 140–160 characters
</small>

</div>


<!-- KEYWORDS -->

<div class="form-group">

<label>
SEO Keywords
</label>

<textarea
    name="meta_keywords"
    class="form-control"
    rows="4"
    placeholder="anti cloning hologram, security hologram, anti counterfeit hologram, holographic security labels"
></textarea>

<small class="text-muted">
Separate keywords with commas.
</small>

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
    placeholder=""
>

</div>


<hr>


<h5 class="mb-3">
    Open Graph
</h5>


<div class="form-group">

<label>
OG Title
</label>

<input
    type="text"
    name="og_title"
    class="form-control"
    maxlength="255"
    placeholder="High Security Anti-Cloning Holograms"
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
    placeholder="Social sharing description..."
></textarea>

</div>


<!-- ROBOTS -->

<div class="form-group">

<label>
Robots
</label>

<select
    name="robots"
    class="form-control"
>

<option value="index, follow">
Index, Follow
</option>

<option value="noindex, follow">
No Index, Follow
</option>

<option value="index, nofollow">
Index, No Follow
</option>

<option value="noindex, nofollow">
No Index, No Follow
</option>

</select>

</div>


<!-- STATUS -->

<div class="form-group">

<label>
Status
</label>

<select name="status" class="form-control">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>

</div>


</div>


<div class="card-footer">

<button type="submit" class="btn btn-primary">

<i class="fas fa-save"></i>
Save Solution
</button>

</div>


</form>

</div>

</div>



<div class="col-md-7">

<div class="card">

<div class="card-header">

<h3 class="card-title">
Solution List
</h3>

</div>


<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-bordered table-hover mb-0">

<thead>

<tr>

<th>
#
</th>

<th>
Image
</th>

<th>
Solution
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


@forelse($solutions as $solution)


<tr id="solutionRow{{ $solution->id }}">


<td>
{{ $solution->id }}
</td>


<td>

@if($solution->image)

<img
    src="{{ rtrim(env('FRONTEND_URL'), '/') }}/solution/anticounter/holograms/{{ $solution->image }}"
    width="90"
    height="70"
    style="object-fit:cover;border-radius:6px;"
    alt="{{ $solution->title }}"
>

@else

<span class="text-muted">
No Image
</span>

@endif

</td>


<td>

<strong>
{{ $solution->title }}
</strong>

<br>

<small class="text-muted">
{{ $solution->slug }}
</small>

<br>


@if($solution->category)

<span class="badge badge-secondary">
{{ $solution->category }}
</span>

@endif


@if($solution->badge)

<span class="badge badge-danger">
{{ $solution->badge }}
</span>

@endif

</td>


<td>

<div class="custom-control custom-switch">

<input
    type="checkbox"
    class="custom-control-input solutionStatus"
    id="status{{ $solution->id }}"
    data-id="{{ $solution->id }}"
    {{ $solution->status == 1 ? 'checked' : '' }}
>

<label
    class="custom-control-label"
    for="status{{ $solution->id }}"
></label>

</div>

</td>


<td>

<button
    type="button"
    class="btn btn-sm btn-info editSolution"
    data-id="{{ $solution->id }}"
>

<i class="fas fa-edit"></i>

</button>


<button
    type="button"
    class="btn btn-sm btn-danger deleteSolution"
    data-id="{{ $solution->id }}"
    data-name="{{ $solution->title }}"
>

<i class="fas fa-trash"></i>

</button>

</td>


</tr>


@empty


<tr>

<td
    colspan="5"
    class="text-center"
>

No Solutions Found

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
    id="editSolutionModal"
    tabindex="-1"
>

<div class="modal-dialog modal-lg">

<div class="modal-content">


<div class="modal-header">

<h4 class="modal-title">
Edit Solution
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
    id="editSolutionForm"
    enctype="multipart/form-data"
>

@csrf


<input
    type="hidden"
    id="edit_id"
>


<div class="modal-body">


<!-- CATEGORY -->

<div class="form-group">

<label>
Category
</label>

<input
    type="text"
    name="category"
    id="edit_category"
    class="form-control"
>

</div>


<!-- BADGE -->

<div class="form-group">

<label>
Badge
</label>

<input
    type="text"
    name="badge"
    id="edit_badge"
    class="form-control"
>

</div>


<!-- TITLE -->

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


<!-- SLUG -->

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


<!-- CURRENT IMAGE -->

<div class="form-group">

<label>
Current Image
</label>

<br>

<img
    id="edit_image"
    src=""
    width="200"
    height="130"
    style="object-fit:cover;border-radius:6px;border:1px solid #ddd;"
>

</div>


<!-- CHANGE IMAGE -->

<div class="form-group">

<label>
Change Image
</label>

<input
    type="file"
    name="image"
    class="form-control"
    accept=".jpg,.jpeg,.png,.webp"
>

</div>


<!-- SHORT DESCRIPTION -->

<div class="form-group">

<label>
Short Description
</label>

<textarea
    name="short_description"
    id="edit_short_description"
    class="form-control"
    rows="4"
></textarea>

</div>


<!-- FULL DESCRIPTION -->

<div class="form-group">

<label>
Full Description
</label>

<textarea
    name="description"
    id="edit_description"
    class="form-control"
    rows="6"
></textarea>

</div>


<!-- BUTTON TEXT -->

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


<!-- BUTTON URL -->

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
    id="edit_meta_title"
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
    id="edit_meta_description"
    class="form-control"
    rows="4"
></textarea>

</div>


<!-- KEYWORDS -->

<div class="form-group">

<label>
SEO Keywords
</label>

<textarea
    name="meta_keywords"
    id="edit_meta_keywords"
    class="form-control"
    rows="4"
></textarea>

</div>


<!-- CANONICAL -->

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


<hr>


<h5>
Open Graph
</h5>


<!-- OG TITLE -->

<div class="form-group">

<label>
OG Title
</label>

<input
    type="text"
    name="og_title"
    id="edit_og_title"
    class="form-control"
>

</div>


<!-- OG DESCRIPTION -->

<div class="form-group">

<label>
OG Description
</label>

<textarea
    name="og_description"
    id="edit_og_description"
    class="form-control"
    rows="4"
></textarea>

</div>


<!-- ROBOTS -->

<div class="form-group">

<label>
Robots
</label>

<select
    name="robots"
    id="edit_robots"
    class="form-control"
>

<option value="index, follow">
Index, Follow
</option>

<option value="noindex, follow">
No Index, Follow
</option>

<option value="index, nofollow">
Index, No Follow
</option>

<option value="noindex, nofollow">
No Index, No Follow
</option>

</select>

</div>


<!-- STATUS -->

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

Update Solution

</button>

</div>


</form>

</div>

</div>

</div>



<script>

document.addEventListener('DOMContentLoaded', function () {


    const csrfToken =
        document
            .querySelector(
                'meta[name="csrf-token"]'
            )
            .getAttribute('content');


    function showError(error)
    {
        console.error(error);


        let message =
            error.message ||
            'Something went wrong.';


        if (error.errors) {

            message =
                Object
                    .values(error.errors)
                    .flat()
                    .join('<br>');
        }


        Swal.fire({

            icon: 'error',

            title: 'Error',

            html: message

        });
    }



    const solutionForm =
        document.getElementById(
            'solutionForm'
        );


    solutionForm.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();


            const formData =
                new FormData(this);


            Swal.fire({

                title: 'Saving...',

                text: 'Please wait',

                allowOutsideClick: false,

                didOpen: () => {

                    Swal.showLoading();

                }

            });


            fetch(
                "{{ route('solution-hologram.store') }}",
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

            .then(async response => {

                const data =
                    await response.json();


                if (!response.ok) {

                    throw data;
                }


                return data;

            })

            .then(data => {

                Swal.close();


                if (data.status) {

                    Swal.fire({

                        icon: 'success',

                        title: 'Saved!',

                        text:
                            data.message,

                        timer: 1500,

                        showConfirmButton:
                            false

                    }).then(() => {

                        location.reload();

                    });

                }

            })

            .catch(error => {

                Swal.close();

                showError(error);

            });

        }
    );


    document
        .querySelectorAll('.editSolution')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {

                    const id =
                        this.dataset.id;


                    fetch(
                        "{{ url('/admin/solution-hologram') }}/"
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


                        const p =
                            data.data;


                        document.getElementById(
                            'edit_id'
                        ).value =
                            p.id;


                        document.getElementById(
                            'edit_category'
                        ).value =
                            p.category || '';


                        document.getElementById(
                            'edit_badge'
                        ).value =
                            p.badge || '';


                        document.getElementById(
                            'edit_title'
                        ).value =
                            p.title || '';


                        document.getElementById(
                            'edit_slug'
                        ).value =
                            p.slug || '';


                        document.getElementById(
                            'edit_short_description'
                        ).value =
                            p.short_description || '';


                        document.getElementById(
                            'edit_description'
                        ).value =
                            p.description || '';


                        document.getElementById(
                            'edit_button_text'
                        ).value =
                            p.button_text || '';


                        document.getElementById(
                            'edit_button_url'
                        ).value =
                            p.button_url || '';


                        document.getElementById(
                            'edit_meta_title'
                        ).value =
                            p.meta_title || '';


                        document.getElementById(
                            'edit_meta_description'
                        ).value =
                            p.meta_description || '';


                        document.getElementById(
                            'edit_meta_keywords'
                        ).value =
                            p.meta_keywords || '';


                        document.getElementById(
                            'edit_canonical_url'
                        ).value =
                            p.canonical_url || '';


                        document.getElementById(
                            'edit_og_title'
                        ).value =
                            p.og_title || '';


                        document.getElementById(
                            'edit_og_description'
                        ).value =
                            p.og_description || '';


                        document.getElementById(
                            'edit_robots'
                        ).value =
                            p.robots ||
                            'index, follow';


                        document.getElementById(
                            'edit_status'
                        ).value =
                            p.status;


                        const image =
                            document.getElementById(
                                'edit_image'
                            );


                        if (p.image_url) {

                            image.src =
                                p.image_url;

                            image.style.display =
                                'block';

                        } else {

                            image.style.display =
                                'none';
                        }


                        $('#editSolutionModal')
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


    document
        .getElementById(
            'editSolutionForm'
        )
        .addEventListener(
            'submit',
            function (e) {

                e.preventDefault();


                const id =
                    document.getElementById(
                        'edit_id'
                    ).value;


                const formData =
                    new FormData(this);


                Swal.fire({

                    title: 'Updating...',

                    text: 'Please wait',

                    allowOutsideClick: false,

                    didOpen: () => {

                        Swal.showLoading();

                    }

                });


                fetch(
                    "{{ url('/admin/solution-hologram') }}/"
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

                .then(async response => {

                    const data =
                        await response.json();


                    if (!response.ok) {

                        throw data;
                    }


                    return data;

                })

                .then(data => {

                    Swal.close();


                    if (data.status) {

                        $('#editSolutionModal')
                            .modal('hide');


                        Swal.fire({

                            icon: 'success',

                            title: 'Updated!',

                            text:
                                data.message,

                            timer: 1500,

                            showConfirmButton:
                                false

                        }).then(() => {

                            location.reload();

                        });

                    }

                })

                .catch(error => {

                    Swal.close();

                    showError(error);

                });

            }
        );


    document
        .querySelectorAll('.deleteSolution')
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

                        confirmButtonText:
                            'Yes, Delete',

                        confirmButtonColor:
                            '#d33'

                    })
                    .then(result => {

                        if (
                            !result.isConfirmed
                        ) {

                            return;
                        }


                        fetch(
                            "{{ url('/admin/solution-hologram') }}/"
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
                                        'solutionRow' +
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
                                        1200,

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
        .querySelectorAll('.solutionStatus')
        .forEach(element => {

            element.addEventListener(
                'change',
                function () {

                    const checkbox =
                        this;


                    const id =
                        checkbox.dataset.id;


                    const status =
                        checkbox.checked
                            ? 1
                            : 0;


                    fetch(
                        "{{ url('/admin/solution-hologram') }}/"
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
                                1000,

                            showConfirmButton:
                                false

                        });


                        if (!data.status) {

                            checkbox.checked =
                                !checkbox.checked;
                        }

                    });

                }

            );

        });

});

</script>

@endsection