@extends('admin.layouts.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<section class="content-header">

<div class="container-fluid">

<h1>
    Home Page Banner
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
Add Home Banner
</h3>

</div>


<form id="homeBannerForm" enctype="multipart/form-data">
@csrf
<div class="card-body">


<div class="form-group">

<label>
Small Heading
</label>

<input
    type="text"
    name="small_heading"
    class="form-control"
    placeholder="SMART PACKAGING. STRONGER BRAND."
>

</div>


<div class="form-group">

<label>
Main Heading *
</label>

<input
    type="text"
    name="heading"
    class="form-control"
    placeholder="Packaging & Labeling Solutions"
    required
>

</div>


<div class="form-group">

<label>
Highlight Text
</label>

<input
    type="text"
    name="highlight_text"
    class="form-control"
    placeholder="Stronger Brand"
>

</div>


<div class="form-group">

<label>
Description
</label>

<textarea
    name="description"
    class="form-control"
    rows="4"
    placeholder="High-quality packaging and labeling solutions that protect your product, promote your brand and build customer trust."
></textarea>

</div>


<div class="form-group">

<label>
Banner Image *
</label>

<input
    type="file"
    name="banner"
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
    placeholder="Holographic packaging and labeling solutions"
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
    class="form-control"
    maxlength="255"
    placeholder="Bajaj Holographics | Holographic Security Solutions"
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
    placeholder="Bajaj Holographics provides holographic security, authentication, packaging and labeling solutions for brands."
></textarea>

</div>


<div class="form-group">

<label>
SEO Keywords
</label>

<textarea
    name="meta_keywords"
    class="form-control"
    rows="5"
    placeholder="holographic labels, security labels, authentication labels, anti counterfeit labels, hologram labels, packaging labels, brand protection"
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
    placeholder="https://bajajholographics.in/test_holographic/"
>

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
    class="form-control"
    placeholder="Bajaj Holographics - Security & Authentication Solutions"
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
    placeholder="Explore holographic security, authentication, packaging and brand protection solutions."
></textarea>

</div>


<hr>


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

Save Banner

</button>

</div>


</form>

</div>

</div>


<div class="col-md-7">

<div class="card">

<div class="card-header">

<h3 class="card-title">
Home Banner List
</h3>

</div>


<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-bordered table-hover mb-0">

<thead>

<tr>

<th>#</th>

<th>Image</th>

<th>Content</th>

<th>Status</th>

<th width="120">
Action
</th>

</tr>

</thead>


<tbody>


@forelse($banners as $banner)

<tr
    id="homeBannerRow{{ $banner->id }}"
>


<td>
{{ $banner->id }}
</td>


<td>

@if($banner->banner)

<img
    src="{{ rtrim(env('FRONTEND_URL'), '/') }}/home/banner/{{ $banner->banner }}"
    width="140"
    height="75"
    style="object-fit:cover;border-radius:6px;"
    alt="{{ $banner->image_alt ?: $banner->heading }}"
>

@else

<span class="text-muted">
No Image
</span>

@endif

</td>


<td>

<strong>
{{ $banner->heading }}
</strong>

<br>

<small class="text-muted">
{{ $banner->small_heading }}
</small>

<br>

@if($banner->highlight_text)

<span class="badge badge-danger">

{{ $banner->highlight_text }}

</span>

@endif

</td>


<td>

<div class="custom-control custom-switch">

<input
    type="checkbox"
    class="custom-control-input homeBannerStatus"
    id="homeStatus{{ $banner->id }}"
    data-id="{{ $banner->id }}"
    {{ $banner->status == 1 ? 'checked' : '' }}
>

<label
    class="custom-control-label"
    for="homeStatus{{ $banner->id }}"
>
</label>

</div>

</td>


<td>

<button
    type="button"
    class="btn btn-info btn-sm editHomeBanner"
    data-id="{{ $banner->id }}"
>

<i class="fas fa-edit"></i>

</button>


<button
    type="button"
    class="btn btn-danger btn-sm deleteHomeBanner"
    data-id="{{ $banner->id }}"
    data-name="{{ $banner->heading }}"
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

No Home Banner Found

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
    id="editHomeBannerModal"
    tabindex="-1"
>

<div class="modal-dialog modal-lg">

<div class="modal-content">


<div class="modal-header">

<h4 class="modal-title">
Edit Home Banner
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
    id="editHomeBannerForm"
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
Small Heading
</label>

<input
    type="text"
    name="small_heading"
    id="edit_small_heading"
    class="form-control"
>

</div>


<div class="form-group">

<label>
Main Heading *
</label>

<input
    type="text"
    name="heading"
    id="edit_heading"
    class="form-control"
    required
>

</div>


<div class="form-group">

<label>
Highlight Text
</label>

<input
    type="text"
    name="highlight_text"
    id="edit_highlight_text"
    class="form-control"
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
    rows="4"
></textarea>

</div>


<div class="form-group">

<label>
Current Banner
</label>

<br>

<img
    id="edit_current_banner"
    src=""
    width="40%"
    height="180"
    style="object-fit:cover;border-radius:6px;border:1px solid #ddd;"
>

</div>


<div class="form-group">

<label>
Change Banner
</label>

<input
    type="file"
    name="banner"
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
    rows="5"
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

Update Banner

</button>

</div>


</form>

</div>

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


    const addForm =
        document.getElementById(
            'homeBannerForm'
        );


    addForm.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();


            const formData =
                new FormData(this);


            Swal.fire({

                title:
                    'Saving...',

                text:
                    'Please wait.',

                allowOutsideClick:
                    false,

                didOpen: () => {

                    Swal.showLoading();

                }

            });


            fetch(
                "{{ route('home-banner.store') }}",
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

                    icon:
                        'success',

                    title:
                        'Saved!',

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


    document
        .querySelectorAll(
            '.editHomeBanner'
        )
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {


                    const id =
                        this.dataset.id;


                    fetch(
                        "{{ url('/admin/home-banner') }}/"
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


                        const b =
                            data.data;


                        document.getElementById(
                            'edit_id'
                        ).value =
                            b.id;


                        document.getElementById(
                            'edit_small_heading'
                        ).value =
                            b.small_heading || '';


                        document.getElementById(
                            'edit_heading'
                        ).value =
                            b.heading || '';


                        document.getElementById(
                            'edit_highlight_text'
                        ).value =
                            b.highlight_text || '';


                        document.getElementById(
                            'edit_description'
                        ).value =
                            b.description || '';


                        document.getElementById(
                            'edit_image_alt'
                        ).value =
                            b.image_alt || '';

                        document.getElementById(
                            'edit_meta_title'
                        ).value =
                            b.meta_title || '';


                        document.getElementById(
                            'edit_meta_description'
                        ).value =
                            b.meta_description || '';


                        document.getElementById(
                            'edit_meta_keywords'
                        ).value =
                            b.meta_keywords || '';


                        document.getElementById(
                            'edit_canonical_url'
                        ).value =
                            b.canonical_url || '';

                        document.getElementById(
                            'edit_og_title'
                        ).value =
                            b.og_title || '';


                        document.getElementById(
                            'edit_og_description'
                        ).value =
                            b.og_description || '';

                        document.getElementById(
                            'edit_robots'
                        ).value =
                            b.robots ||
                            'index, follow';

                        document.getElementById(
                            'edit_status'
                        ).value =
                            b.status;

                        const image =
                            document.getElementById(
                                'edit_current_banner'
                            );


                        if (b.banner_url) {

                            image.src =
                                b.banner_url;

                            image.style.display =
                                'block';

                        } else {

                            image.style.display =
                                'none';

                        }


                        $('#editHomeBannerModal')
                            .modal('show');

                    })

                    .catch(error => {

                        console.error(error);

                        Swal.fire(
                            'Error',
                            'Unable to load banner.',
                            'error'
                        );

                    });

                }

            );

        });


    document
        .getElementById(
            'editHomeBannerForm'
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
                    "{{ url('/admin/home-banner') }}/"
                    + id +
                    "/update",
                    {

                        method:
                            'POST',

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


                    $('#editHomeBannerModal')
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


    document
        .querySelectorAll(
            '.homeBannerStatus'
        )
        .forEach(checkbox => {

            checkbox.addEventListener(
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
                        "{{ url('/admin/home-banner') }}/"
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


    document
        .querySelectorAll(
            '.deleteHomeBanner'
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

                    }).then(result => {


                        if (
                            !result.isConfirmed
                        ) {

                            return;

                        }


                        fetch(
                            "{{ url('/admin/home-banner') }}/"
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
                                    'homeBannerRow' +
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