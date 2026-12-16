@extends('admin.layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">


<section class="content-header">

    <div class="container-fluid">

        <h1>
            Authentication Solutions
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
Add Authentication Solution
</h3>

</div>


<form
    id="authenticationForm"
    enctype="multipart/form-data"
>

@csrf


<div class="card-body">


<div class="form-group">

<label>
Category
</label>

<input
    type="text"
    name="category"
    class="form-control"
    placeholder="AUTHENTICATION"
>

</div>


<div class="form-group">

<label>
Title *
</label>

<input
    type="text"
    name="title"
    class="form-control"
    placeholder="Product Verification"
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
    class="form-control"
    placeholder="product-verification"
>

<small class="text-muted">
Leave blank to generate automatically.
</small>

</div>


<div class="form-group">

<label>
Image *
</label>

<input
    type="file"
    name="image"
    class="form-control"
    accept=".jpg,.jpeg,.png,.webp"
    required
>

<small class="text-muted">
Maximum 5 MB
</small>

</div>

<div class="form-group">

<label>
Image ALT Text
</label>

<input
    type="text"
    name="image_alt"
    class="form-control"
    placeholder="Product verification holographic security label"
>

</div>


<div class="form-group">

<label>
Short Description
</label>

<textarea
    name="short_description"
    class="form-control"
    rows="4"
    placeholder="Supporting quick and reliable verification of product identity at the point of use."
></textarea>

</div>

<div class="form-group">

<label>
Full Description
</label>

<textarea
    name="description"
    class="form-control"
    rows="6"
    placeholder="Enter complete solution description..."
></textarea>

</div>


<hr>

<h5 class="mb-3">
SEO Settings
</h5>


<div class="form-group">

<label>
Meta Title
</label>

<input
    type="text"
    name="meta_title"
    class="form-control"
    maxlength="255"
    placeholder="Product Verification Hologram Solutions"
>

<small class="text-muted">
Recommended around 50–60 characters.
</small>

</div>


<div class="form-group">

<label>
Meta Description
</label>

<textarea
    name="meta_description"
    class="form-control"
    rows="4"
    placeholder="Discover product verification holograms designed to help authenticate products and protect brands."
></textarea>

</div>


<div class="form-group">

<label>
SEO Keywords
</label>

<textarea
    name="meta_keywords"
    class="form-control"
    rows="4"
    placeholder="product verification hologram, authentication hologram, security hologram, product authentication, anti counterfeit hologram"
></textarea>

<small class="text-muted">
Separate keywords with commas.
</small>

</div>


<div class="form-group">

<label>
Canonical URL
</label>

<input
    type="url"
    name="canonical_url"
    class="form-control"
    placeholder="https://bajajholographics.in/test_holographic/solutions/brand-protection.php"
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
    placeholder="Product Verification Hologram Solutions"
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
    placeholder="Product authentication and verification solutions using advanced holographic security technology."
></textarea>

</div>


<div class="form-group">

<label>
OG Image
</label>

<input
    type="text"
    class="form-control"
    value="Uploaded solution image will be used automatically"
    readonly
>

</div>


<hr>


<h5 class="mb-3">
Technical SEO
</h5>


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
Authentication Solution List
</h3>

</div>


<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-bordered table-hover mb-0">

<thead>

<tr>

<th>#</th>

<th>Image</th>

<th>Solution</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>


<tbody>


@forelse($authentications as $authentication)


<tr id="authenticationRow{{ $authentication->id }}">


<td>
{{ $authentication->id }}
</td>


<td>

@if($authentication->image)

<img
    src="{{ rtrim(env('FRONTEND_URL'), '/') }}/solution/authentication/{{ $authentication->image }}"
    width="110"
    height="75"
    style="object-fit:cover;border-radius:6px;"
    alt="{{ $authentication->image_alt ?: $authentication->title }}"
>

@else

<span class="text-muted">
No Image
</span>

@endif

</td>


<td>

<strong>
{{ $authentication->title }}
</strong>

<br>

<small class="text-muted">
{{ $authentication->slug }}
</small>

<br>

@if($authentication->category)

<span class="badge badge-secondary">
{{ $authentication->category }}
</span>

@endif

</td>


<td>

<div class="custom-control custom-switch">

<input
    type="checkbox"
    class="custom-control-input authenticationStatus"
    id="status{{ $authentication->id }}"
    data-id="{{ $authentication->id }}"
    {{ $authentication->status == 1 ? 'checked' : '' }}
>

<label
    class="custom-control-label"
    for="status{{ $authentication->id }}"
>
</label>

</div>

</td>


<td>

<button
    type="button"
    class="btn btn-sm btn-info editAuthentication"
    data-id="{{ $authentication->id }}"
>

<i class="fas fa-edit"></i>

</button>


<button
    type="button"
    class="btn btn-sm btn-danger deleteAuthentication"
    data-id="{{ $authentication->id }}"
    data-name="{{ $authentication->title }}"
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

No Authentication Solutions Found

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
    id="editAuthenticationModal"
    tabindex="-1"
>

<div class="modal-dialog modal-lg">

<div class="modal-content">


<div class="modal-header">

<h4 class="modal-title">
Edit Authentication Solution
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
    id="editAuthenticationForm"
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
Category
</label>

<input
    type="text"
    name="category"
    id="edit_category"
    class="form-control"
>

</div>


<div class="form-group">

<label>
Title *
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
Current Image
</label>

<br>

<img
    id="edit_current_image"
    src=""
    width="300"
    height="150"
    style="object-fit:cover;border-radius:6px;border:1px solid #ddd;"
>

</div>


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

<small class="text-muted">
Leave blank to keep current image.
</small>

</div>


<div class="form-group">

<label>
Image ALT Text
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
Short Description
</label>

<textarea
    name="short_description"
    id="edit_short_description"
    class="form-control"
    rows="4"
></textarea>

</div>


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


<hr>


<h5 class="mb-3">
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
    rows="4"
></textarea>

</div>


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


<div class="form-group">

<label>
Canonical URL
</label>

<input
    type="url"
    name="canonical_url"
    id="edit_canonical_url"
    class="form-control"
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
    id="edit_og_title"
    class="form-control"
>

</div>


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


    const csrfToken =document.querySelector(
                'meta[name="csrf-token"]').getAttribute('content');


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


    document
        .getElementById('authenticationForm')
        .addEventListener('submit',
            function (e) {

                e.preventDefault();


                const formData =
                    new FormData(this);


                Swal.fire({

                    title: 'Saving...',

                    text: 'Please wait.',

                    allowOutsideClick: false,

                    didOpen: () => {

                        Swal.showLoading();

                    }

                });


                fetch(
                    "{{ route('solution-authentication.store') }}",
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

                })

                .catch(error => {

                    Swal.close();

                    showError(error);

                });

            }
        );


    document
        .querySelectorAll(
            '.editAuthentication'
        )
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {

                    const id =
                        this.dataset.id;


                    fetch(
                        "{{ url('/admin/solution-authentication') }}/"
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


                        const item =
                            data.data;


                        document.getElementById(
                            'edit_id'
                        ).value =
                            item.id;


                        document.getElementById(
                            'edit_category'
                        ).value =
                            item.category || '';


                        document.getElementById(
                            'edit_title'
                        ).value =
                            item.title || '';


                        document.getElementById(
                            'edit_slug'
                        ).value =
                            item.slug || '';


                        document.getElementById(
                            'edit_image_alt'
                        ).value =
                            item.image_alt || '';


                        document.getElementById(
                            'edit_short_description'
                        ).value =
                            item.short_description || '';


                        document.getElementById(
                            'edit_description'
                        ).value =
                            item.description || '';


                        document.getElementById(
                            'edit_meta_title'
                        ).value =
                            item.meta_title || '';


                        document.getElementById(
                            'edit_meta_description'
                        ).value =
                            item.meta_description || '';


                        document.getElementById(
                            'edit_meta_keywords'
                        ).value =
                            item.meta_keywords || '';


                        document.getElementById(
                            'edit_canonical_url'
                        ).value =
                            item.canonical_url || '';


                        document.getElementById(
                            'edit_og_title'
                        ).value =
                            item.og_title || '';


                        document.getElementById(
                            'edit_og_description'
                        ).value =
                            item.og_description || '';


                        document.getElementById(
                            'edit_robots'
                        ).value =
                            item.robots ||
                            'index, follow';

                        document.getElementById(
                            'edit_status'
                        ).value =
                            item.status;

                        const image =
                            document.getElementById(
                                'edit_current_image'
                            );


                        if (item.image_url) {

                            image.src =
                                item.image_url;

                            image.style.display =
                                'block';

                        } else {

                            image.style.display =
                                'none';

                        }

                        $('#editAuthenticationModal')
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


    document.getElementById('editAuthenticationForm')
        .addEventListener('submit',
            function (e) {

                e.preventDefault();


                const id =
                    document.getElementById(
                        'edit_id'
                    ).value;


                const formData =
                    new FormData(this);


                Swal.fire({

                    title:
                        'Updating...',

                    text:
                        'Please wait.',

                    allowOutsideClick:
                        false,

                    didOpen: () => {

                        Swal.showLoading();

                    }

                });


                fetch(
                    "{{ url('/admin/solution-authentication') }}/"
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


                    $('#editAuthenticationModal')
                        .modal('hide');


                    Swal.fire({

                        icon:
                            'success',

                        title:
                            'Updated!',

                        text:
                            data.message,

                        timer:
                            1500,

                        showConfirmButton:
                            false

                    }).then(() => {

                        location.reload();

                    });

                })

                .catch(error => {

                    Swal.close();

                    showError(error);

                });

            }
        );

    document.querySelectorAll('.authenticationStatus')
        .forEach(checkbox => {

            checkbox.addEventListener('change',function () {

                    const element =
                        this;


                    const id =
                        element.dataset.id;


                    const status =
                        element.checked
                            ? 1
                            : 0;


                    fetch(
                        "{{ url('/admin/solution-authentication') }}/"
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

                    .then(async response => {

                        const data =
                            await response.json();


                        if (!response.ok) {

                            throw data;

                        }


                        return data;

                    })

                    .then(data => {

                        Swal.fire({

                            icon:
                                'success',

                            text:
                                data.message,

                            timer:
                                1000,

                            showConfirmButton:
                                false

                        });

                    })

                    .catch(error => {

                        element.checked =
                            !element.checked;

                        showError(error);

                    });

                }

            );

        });

    document.querySelectorAll('.deleteAuthentication')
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
                            'Delete "' +
                            name +
                            '"?',

                        icon:
                            'warning',

                        showCancelButton:
                            true,

                        confirmButtonText:
                            'Yes, Delete',

                        cancelButtonText:
                            'Cancel',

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
                            "{{ url('/admin/solution-authentication') }}/"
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

                        .then(async response => {

                            const data =
                                await response.json();


                            if (!response.ok) {

                                throw data;

                            }


                            return data;

                        })

                        .then(data => {

                            const row =
                                document.getElementById(
                                    'authenticationRow' +
                                    id
                                );


                            if (row) {

                                row.remove();

                            }


                            Swal.fire({

                                icon:
                                    'success',

                                title:
                                    'Deleted!',

                                text:
                                    data.message,

                                timer:
                                    1200,

                                showConfirmButton:
                                    false

                            });

                        })

                        .catch(error => {

                            showError(error);

                        });

                    });

                }

            );

        });

});

</script>

@endsection