@extends('admin.layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<section class="content-header">
    <div class="container-fluid">
        <h1>Brand Protection Banner</h1>
    </div>
</section>


<section class="content">

<div class="container-fluid">

<div class="row">


<div class="col-md-5">

    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">
                Add Brand Banner
            </h3>
        </div>


        <form id="brandBannerForm" enctype="multipart/form-data">
            @csrf

            <div class="card-body">


                <div class="form-group">

                    <label>Heading *</label>

                    <input
                        type="text"
                        name="heading"
                        class="form-control"
                        placeholder="Labels That Protect Your Brand"
                        required>

                </div>


                <div class="form-group">

                    <label>Slug</label>

                    <input
                        type="text"
                        name="slug"
                        class="form-control"
                        placeholder="brand-protection"
                    >

                    <small class="text-muted">
                        Leave blank to create automatically.
                    </small>

                </div>

                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Explore our range of holographic, security and authentication labels..."
                    ></textarea>

                </div>


                <div class="form-group">

                    <label>Banner Image *</label>

                    <input
                        type="file"
                        name="banner"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <small class="text-muted">
                        JPG, PNG or WEBP. Maximum 5 MB.
                    </small>

                </div>


                <div class="form-group">

                    <label>Image ALT Text</label>

                    <input
                        type="text"
                        name="image_alt"
                        class="form-control"
                        placeholder="Brand protection holographic security labels">

                    <small class="text-muted">
                        Describe the banner image for accessibility and image SEO.
                    </small>

                </div>


                <hr>

                <h5 class="mb-3">
                    <i class="fas fa-search"></i>
                    SEO Settings
                </h5>


                <div class="form-group">

                    <label>Meta Title</label>

                    <input
                        type="text"
                        name="meta_title"
                        class="form-control"
                        maxlength="255"
                        placeholder="Brand Protection Solutions | Bajaj Holographics"
                    >

                    <small class="text-muted">
                        Aim for a concise search-result title.
                    </small>

                </div>


                <div class="form-group">

                    <label>Meta Description</label>

                    <textarea
                        name="meta_description"
                        class="form-control"
                        rows="4"
                        placeholder="Protect your brand with holographic security labels and authentication solutions..."
                    ></textarea>

                    <small class="text-muted">
                        Write a clear summary of this page for search results.
                    </small>

                </div>


                <div class="form-group">

                    <label>SEO Keywords</label>

                    <textarea
                        name="meta_keywords"
                        class="form-control"
                        rows="4"
                        placeholder="brand protection, hologram labels, security labels, anti counterfeit labels, product authentication"
                    ></textarea>

                    <small class="text-muted">
                        Separate keywords with commas.
                    </small>

                </div>


                <div class="form-group">

                    <label>Canonical URL</label>

                    <input
                        type="text"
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

                    <label>OG Title</label>

                    <input
                        type="text"
                        name="og_title"
                        class="form-control"
                        placeholder="Brand Protection Solutions"
                    >

                </div>


                <div class="form-group">

                    <label>OG Description</label>

                    <textarea
                        name="og_description"
                        class="form-control"
                        rows="3"
                        placeholder="Protect your products and strengthen brand trust with advanced security labels."
                    ></textarea>

                </div>


                <div class="form-group">

                    <label>OG Type</label>

                    <select
                        name="og_type"
                        class="form-control"
                    >

                        <option value="website">
                            Website
                        </option>

                        <option value="article">
                            Article
                        </option>

                    </select>

                </div>


                <hr>


                <h5 class="mb-3">
                    Technical SEO
                </h5>


                <div class="form-group">

                    <label>Robots</label>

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

                    <label>Status</label>

                    <select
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


            <div class="card-footer">

                <button
                    type="submit"
                    class="btn btn-primary"
                    id="saveBrandBannerBtn"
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
                Brand Banner List
            </h3>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Banner</th>

                            <th>Heading</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                    @forelse($banners as $banner)


                        <tr id="bannerRow{{ $banner->id }}">


                            <td>
                                {{ $banner->id }}
                            </td>


                            <td>

                                @if($banner->banner)

                                    <img
                                        src="{{ rtrim(env('FRONTEND_URL'), '/') }}/solution/brand-banner/{{ $banner->banner }}"
                                        width="110"
                                        height="70"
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
                                    {{ $banner->slug }}
                                </small>

                            </td>


                            <td>

                                <div class="custom-control custom-switch">

                                    <input
                                        type="checkbox"
                                        class="custom-control-input bannerStatus"
                                        id="status{{ $banner->id }}"
                                        data-id="{{ $banner->id }}"
                                        {{ $banner->status == 1 ? 'checked' : '' }}
                                    >

                                    <label
                                        class="custom-control-label"
                                        for="status{{ $banner->id }}"
                                    ></label>

                                </div>

                            </td>


                            <td>

                                <button
                                    type="button"
                                    class="btn btn-info btn-sm editBanner"
                                    data-id="{{ $banner->id }}"
                                >

                                    <i class="fas fa-edit"></i>

                                </button>


                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm deleteBanner"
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
                                class="text-center py-4"
                            >

                                No Brand Banner Found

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



<div class="modal fade" id="editBrandBannerModal" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">


            <div class="modal-header">

                <h4 class="modal-title">
                    Edit Brand Banner
                </h4>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                >

                    <span>&times;</span>

                </button>

            </div>


            <form id="editBrandBannerForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="edit_id">


                <div class="modal-body">


                    <div class="form-group">

                        <label>Heading *</label>

                        <input
                            type="text"
                            name="heading"
                            id="edit_heading"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Slug</label>

                        <input
                            type="text"
                            name="slug"
                            id="edit_slug"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>Description</label>

                        <textarea
                            name="description"
                            id="edit_description"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>

                    <div class="form-group">

                        <label>Current Banner</label>

                        <br>

                        <img
                            id="edit_banner_preview"
                            src=""
                            width="300"
                            height="140"
                            style="object-fit:cover;border:1px solid #ddd;border-radius:6px;"
                            alt=""
                        >

                    </div>

                    <div class="form-group">

                        <label>Change Banner</label>

                        <input
                            type="file"
                            name="banner"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            Leave blank to keep the existing banner.
                        </small>

                    </div>

                    <div class="form-group">

                        <label>Image ALT Text</label>

                        <input
                            type="text"
                            name="image_alt"
                            id="edit_image_alt"
                            class="form-control"
                        >

                    </div>


                    <hr>


                    <h5 class="mb-3">
                        SEO Settings
                    </h5>


                    <div class="form-group">

                        <label>Meta Title</label>

                        <input
                            type="text"
                            name="meta_title"
                            id="edit_meta_title"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>Meta Description</label>

                        <textarea
                            name="meta_description"
                            id="edit_meta_description"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>SEO Keywords</label>

                        <textarea
                            name="meta_keywords"
                            id="edit_meta_keywords"
                            class="form-control"
                            rows="4"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>Canonical URL</label>

                        <input
                            type="text"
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

                        <label>OG Title</label>

                        <input
                            type="text"
                            name="og_title"
                            id="edit_og_title"
                            class="form-control"
                        >

                    </div>


                    <div class="form-group">

                        <label>OG Description</label>

                        <textarea
                            name="og_description"
                            id="edit_og_description"
                            class="form-control"
                            rows="3"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label>OG Type</label>

                        <select
                            name="og_type"
                            id="edit_og_type"
                            class="form-control"
                        >

                            <option value="website">
                                Website
                            </option>

                            <option value="article">
                                Article
                            </option>

                        </select>

                    </div>


                    <hr>


                    <h5 class="mb-3">
                        Technical SEO
                    </h5>


                    <div class="form-group">

                        <label>Robots</label>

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

                        <label>Status</label>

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

document.addEventListener('DOMContentLoaded', function () {

    const csrf =document.querySelector(
            'meta[name="csrf-token"]').getAttribute('content');

    function showError(data)
    {
        let message =data.message || 'Something went wrong.';
        if (data.errors) {
            message =Object.values(data.errors) .flat() .join('<br>');
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            html: message
        });
    }


    const addForm =document.getElementById('brandBannerForm');

    addForm.addEventListener('submit',
        function (e) {

            e.preventDefault();
            const formData =new FormData(this);

            fetch("{{ route('brand-banner.store') }}",
                {

                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN':
                            csrf,
                        'Accept':
                            'application/json'
                    },

                    body:
                        formData
                }
            )

            .then(async response => {

                const data =await response.json();
                if (!response.ok) {

                    throw data;
                }
                return data;
            })

            .then(data => {

                Swal.fire({
                    icon: 'success',
                    title: 'Saved',
                    text:data.message,
                    timer: 1500,
                    showConfirmButton:false
                }).then(() => {

                    location.reload();

                });

            })

            .catch(error => {
                console.error(error);
                showError(error);

            });

        }
    );


    document
        .querySelectorAll('.editBanner')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {

                    const id = this.dataset.id;

                    fetch("{{ url('/admin/brand-banner') }}/"
                        + id,
                        {
                            headers: {
                                'Accept':'application/json'
                            }

                        }
                    )

                    .then(async response => {

                        const data =await response.json();
                        if (!response.ok) {
                            throw data;
                        }

                        return data;
                    })

                    .then(data => {

                        const p =
                            data.data;


                        document.getElementById(
                            'edit_id'
                        ).value =
                            p.id;


                        document.getElementById(
                            'edit_heading').value = p.heading || '';


                        document.getElementById(
                            'edit_slug').value = p.slug || '';


                        document.getElementById(
                            'edit_description').value = p.description || '';


                        document.getElementById(
                            'edit_image_alt').value = p.image_alt || '';

                        document.getElementById(
                            'edit_meta_title').value = p.meta_title || '';


                        document.getElementById(
                            'edit_meta_description').value = p.meta_description || '';


                        document.getElementById(
                            'edit_meta_keywords').value = p.meta_keywords || '';


                        document.getElementById(
                            'edit_canonical_url').value = p.canonical_url || '';
                            
                        document.getElementById(
                            'edit_og_title').value = p.og_title || '';


                        document.getElementById(
                            'edit_og_description').value = p.og_description || '';


                        document.getElementById(
                            'edit_og_type').value = p.og_type || 'website';


                        document.getElementById(
                            'edit_robots').value = p.robots || 'index, follow';


                        document.getElementById(
                            'edit_status').value = p.status;


                        const preview =document.getElementById(
                                'edit_banner_preview');


                        if (p.banner_url) {

                            preview.src =
                                p.banner_url;

                            preview.style.display =
                                'block';

                        } else {

                            preview.style.display =
                                'none';
                        }


                        $('#editBrandBannerModal')
                            .modal('show');

                    })

                    .catch(error => {

                        showError(error);

                    });

                }

            );

        });


    const editForm =document.getElementById(
            'editBrandBannerForm');


    editForm.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();


            const id =document.getElementById(
                    'edit_id').value;


            const formData =new FormData(this);


            fetch("{{ url('/admin/brand-banner') }}/"
                + id +
                "/update",
                {

                    method:
                        'POST',

                    headers: {

                        'X-CSRF-TOKEN':
                            csrf,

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

                $('#editBrandBannerModal')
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

            })

            .catch(error => {

                showError(error);

            });

        }
    );


    document
        .querySelectorAll('.bannerStatus')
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


                    fetch("{{ url('/admin/brand-banner') }}/"
                        + id +
                        "/status",
                        {

                            method:
                                'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrf,

                                'Accept':
                                    'application/json'

                            },

                            body:
                                JSON.stringify({
                                    status:status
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
        .querySelectorAll('.deleteBanner')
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

                        confirmButtonColor:
                            '#d33',

                        confirmButtonText:
                            'Yes, Delete'

                    })

                    .then(result => {

                        if (!result.isConfirmed) {

                            return;
                        }


                        fetch("{{ url('/admin/brand-banner') }}/"
                            + id,
                            {

                                method:
                                    'DELETE',

                                headers: {

                                    'X-CSRF-TOKEN':
                                        csrf,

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

                            const row =document.getElementById(
                                    'bannerRow' + id);


                            if (row) {
                                row.remove();
                            }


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
