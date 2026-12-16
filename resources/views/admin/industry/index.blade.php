@extends('admin.layouts.app')
@section('content')

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h1 class="h3 mb-0">Industries</h1>
        </div>

        <div class="col-md-6 text-right">
            <button type="button"
                    class="btn btn-danger"
                    data-toggle="modal"
                    data-target="#addIndustryModal">
                <i class="fas fa-plus"></i> Add Industry
            </button>
        </div>
    </div>

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                All Industries
            </h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="thead-dark">
                        <tr>
                            <th width="60">#</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Icon</th>
                            <th>Slug</th>
                            <th>Short Heading</th>
                            <th width="100">Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($industries as $key => $industry)

                            <tr id="industryRow{{ $industry->id }}">

                                {{-- Serial --}}
                                <td>
                                    {{ $key + 1 }}
                                </td>
                                <td>
                                    <strong>
                                        {{ $industry->name }}
                                    </strong>
                                </td>
                                <td>

                                    @if(!empty($industry->image))
    
                                        <img
                                            src="{{ rtrim(env('FRONTEND_URL'), '/') }}/industry/{{ $industry->image }}"
                                            alt=""
                                            class="table-banner-image"
                                        style="width: 120px;
                                            height: 70px;
                                            object-fit: cover;
                                            border-radius: 6px;
                                            display: block;">
    
                                    @else
    
                                        <span class="text-muted">
                                            No Image
                                        </span>
    
                                    @endif
    
                                </td>
                                <td>
                                    @if(!empty($industry->icon))

                                        <span style="font-size:12px;color:red">
                                            {{ $industry->icon }}
                                        </span>

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif
                                </td>

                                
                                <td>
                                    <span class="text-muted">
                                        {{ $industry->slug }}
                                    </span>
                                </td>


                               
                                <td>
                                    {{ $industry->short_heading ?? '-' }}
                                </td>
                                <td>

                                    @if($industry->status == 1)

                                        <button type="button"
                                            class="btn btn-sm btn-success statusIndustry"
                                            data-id="{{ $industry->id }}"
                                            data-status="1">
                                            Active
                                        </button>

                                    @else

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger statusIndustry"
                                            data-id="{{ $industry->id }}"
                                            data-status="0">
                                            Inactive
                                        </button>

                                    @endif

                                </td>


                                
                                <td>

                                    <div class="btn-group">

                                      
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary editIndustry"
                                            data-id="{{ $industry->id }}"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>


                                       
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger deleteIndustry"
                                            data-id="{{ $industry->id }}"
                                            title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-4">

                                    <i class="fas fa-industry fa-2x text-muted mb-2"></i>

                                    <br>

                                    <span class="text-muted">
                                        No industries found.
                                    </span>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<div class="modal fade" id="addIndustryModal"  tabindex="-1" role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fas fa-industry text-danger"></i>
                    Add Industry
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>


            <form id="addIndustryForm" enctype="multipart/form-data">

                @csrf

                <div class="modal-body">

                    <div class="row">

                       
                        <div class="col-md-6 mb-3">

                            <label>
                                Industry Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="add_name"
                                   class="form-control"
                                   placeholder="Enter industry name"
                                   required>

                        </div>


                      
                        <div class="col-md-6 mb-3">

                            <label>
                                Icon
                            </label>

                            <input type="text"
                                   name="icon"
                                   class="form-control"
                                   placeholder="Enter icon">

                        </div>


                     
                        <div class="col-md-6 mb-3">

                            <label>
                                Slug
                            </label>

                            <input type="text"
                                   name="slug"
                                   id="add_slug"
                                   class="form-control"
                                   placeholder="Slug will be generated automatically"
                                   readonly>

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>
                                Short Heading
                            </label>

                            <input type="text"
                                   name="short_heading"
                                   class="form-control"
                                   placeholder="Enter short heading">

                        </div>


                      
                        <div class="col-md-12 mb-3">

                            <label>
                                Description
                            </label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Enter description"></textarea>

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>
                                Industry Image
                            </label>

                            <input type="file"
                                   name="image"
                                   id="add_image"
                                   class="form-control-file"
                                   accept="image/png,image/jpeg,image/jpg,image/webp">

                            <div class="mt-2">

                                <img id="addImagePreview"
                                     src=""
                                     style="
                                        display:none;
                                        width:120px;
                                        height:90px;
                                        object-fit:cover;
                                        border-radius:6px;
                                        border:1px solid #ddd;
                                     ">

                            </div>

                        </div>


                      
                        <div class="col-md-6 mb-3">

                            <label>
                                Status
                            </label>

                            <select name="status"
                                    class="form-control">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>


                       

                        <div class="col-md-12">

                            <hr>

                            <h5 class="mb-3">
                                <i class="fas fa-search text-danger"></i>
                                SEO / Meta Information
                            </h5>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>Image Alt</label>

                            <input type="text"
                                   name="image_alt"
                                   class="form-control"
                                   placeholder="Image alt text">

                        </div>


                     
                        <div class="col-md-6 mb-3">

                            <label>Meta Title</label>

                            <input type="text"
                                   name="meta_title"
                                   class="form-control"
                                   placeholder="Meta title">

                        </div>


                     
                        <div class="col-md-12 mb-3">

                            <label>Meta Description</label>

                            <textarea name="meta_description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Meta description"></textarea>

                        </div>


                       
                        <div class="col-md-12 mb-3">

                            <label>Meta Keywords</label>

                            <textarea name="meta_keywords"
                                      class="form-control"
                                      rows="2"
                                      placeholder="keyword1, keyword2, keyword3"></textarea>

                        </div>


                        
                        <div class="col-md-12 mb-3">

                            <label>Canonical URL</label>

                            <input type="text"
                                   name="canonical_url"
                                   class="form-control"
                                   placeholder="https://example.com/industry/...">

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>OG Title</label>

                            <input type="text"
                                   name="og_title"
                                   class="form-control"
                                   placeholder="Open Graph title">

                        </div>


                     
                        <div class="col-md-6 mb-3">

                            <label>OG Type</label>

                            <select name="og_type"
                                    class="form-control">

                                <option value="website">
                                    website
                                </option>

                                <option value="article">
                                    article
                                </option>

                            </select>

                        </div>


                       
                        <div class="col-md-12 mb-3">

                            <label>OG Description</label>

                            <textarea name="og_description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Open Graph description"></textarea>

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>OG Image</label>

                            <input type="file"
                                   name="og_image"
                                   id="add_og_image"
                                   class="form-control-file"
                                   accept="image/png,image/jpeg,image/jpg,image/webp">

                            <div class="mt-2">

                                <img id="addOgImagePreview"
                                     src=""
                                     style="
                                        display:none;
                                        width:120px;
                                        height:90px;
                                        object-fit:cover;
                                        border-radius:6px;
                                        border:1px solid #ddd;
                                     ">

                            </div>

                        </div>


                        
                        <div class="col-md-6 mb-3">

                            <label>Robots</label>

                            <select name="robots"
                                    class="form-control">

                                <option value="index, follow">
                                    index, follow
                                </option>

                                <option value="noindex, nofollow">
                                    noindex, nofollow
                                </option>

                                <option value="index, nofollow">
                                    index, nofollow
                                </option>

                                <option value="noindex, follow">
                                    noindex, follow
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                            class="btn btn-danger"
                            id="addIndustryBtn">
                        <i class="fas fa-save"></i>
                        Save Industry
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<div class="modal fade"
     id="editIndustryModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fas fa-edit text-primary"></i>
                    Edit Industry
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>


            <form id="editIndustryForm"
                  enctype="multipart/form-data">

                @csrf

                <input type="hidden"
                       name="id"
                       id="edit_id">


                <div class="modal-body">

                    <div class="row">

                     
                        <div class="col-md-6 mb-3">

                            <label>
                                Industry Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="edit_name"
                                   class="form-control"
                                   required>

                        </div>


                      
                        <div class="col-md-6 mb-3">

                            <label>Icon</label>

                            <input type="text"
                                   name="icon"
                                   id="edit_icon"
                                   class="form-control">

                        </div>


                      
                        <div class="col-md-6 mb-3">

                            <label>Slug</label>

                            <input type="text"
                                   name="slug"
                                   id="edit_slug"
                                   class="form-control"
                                   readonly>

                        </div>


                     
                        <div class="col-md-6 mb-3">

                            <label>Short Heading</label>

                            <input type="text"
                                   name="short_heading"
                                   id="edit_short_heading"
                                   class="form-control">

                        </div>


                      
                        <div class="col-md-12 mb-3">

                            <label>Description</label>

                            <textarea name="description"
                                      id="edit_description"
                                      class="form-control"
                                      rows="4"></textarea>

                        </div>


                        
                        <div class="col-md-6 mb-3">

                            <label>Current Image</label>

                            <div class="mb-2">

                                <img id="editImagePreview"
                                     src=""
                                     style="
                                        display:none;
                                        width:120px;
                                        height:90px;
                                        object-fit:cover;
                                        border-radius:6px;
                                        border:1px solid #ddd;
                                     ">

                            </div>

                            <label>Change Image</label>

                            <input type="file"
                                   name="image"
                                   id="edit_image"
                                   class="form-control-file"
                                   accept="image/png,image/jpeg,image/jpg,image/webp">

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>Status</label>

                            <select name="status"
                                    id="edit_status"
                                    class="form-control">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>


                      

                        <div class="col-md-12">

                            <hr>

                            <h5 class="mb-3">
                                <i class="fas fa-search text-danger"></i>
                                SEO / Meta Information
                            </h5>

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>Image Alt</label>

                            <input type="text"
                                   name="image_alt"
                                   id="edit_image_alt"
                                   class="form-control">

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>Meta Title</label>

                            <input type="text"
                                   name="meta_title"
                                   id="edit_meta_title"
                                   class="form-control">

                        </div>


                       
                        <div class="col-md-12 mb-3">

                            <label>Meta Description</label>

                            <textarea name="meta_description"
                                      id="edit_meta_description"
                                      class="form-control"
                                      rows="3"></textarea>

                        </div>


                        
                        <div class="col-md-12 mb-3">

                            <label>Meta Keywords</label>

                            <textarea name="meta_keywords"
                                      id="edit_meta_keywords"
                                      class="form-control"
                                      rows="2"></textarea>

                        </div>


                      
                        <div class="col-md-12 mb-3">

                            <label>Canonical URL</label>

                            <input type="text"
                                   name="canonical_url"
                                   id="edit_canonical_url"
                                   class="form-control">

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>OG Title</label>

                            <input type="text"
                                   name="og_title"
                                   id="edit_og_title"
                                   class="form-control">

                        </div>


                        
                        <div class="col-md-6 mb-3">

                            <label>OG Type</label>

                            <select name="og_type"
                                    id="edit_og_type"
                                    class="form-control">

                                <option value="website">
                                    website
                                </option>

                                <option value="article">
                                    article
                                </option>

                            </select>

                        </div>


                       
                        <div class="col-md-12 mb-3">

                            <label>OG Description</label>

                            <textarea name="og_description"
                                      id="edit_og_description"
                                      class="form-control"
                                      rows="3"></textarea>

                        </div>


                        
                        <div class="col-md-6 mb-3">

                            <label>Current OG Image</label>

                            <div class="mb-2">

                                <img id="editOgImagePreview"
                                     src=""
                                     style="
                                        display:none;
                                        width:120px;
                                        height:90px;
                                        object-fit:cover;
                                        border-radius:6px;
                                        border:1px solid #ddd;
                                     ">

                            </div>

                            <label>Change OG Image</label>

                            <input type="file"
                                   name="og_image"
                                   id="edit_og_image"
                                   class="form-control-file"
                                   accept="image/png,image/jpeg,image/jpg,image/webp">

                        </div>


                       
                        <div class="col-md-6 mb-3">

                            <label>Robots</label>

                            <select name="robots"
                                    id="edit_robots"
                                    class="form-control">

                                <option value="index, follow">
                                    index, follow
                                </option>

                                <option value="noindex, nofollow">
                                    noindex, nofollow
                                </option>

                                <option value="index, nofollow">
                                    index, nofollow
                                </option>

                                <option value="noindex, follow">
                                    noindex, follow
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="updateIndustryBtn">

                        <i class="fas fa-save"></i>
                        Update Industry

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const addName = document.getElementById('add_name');
    const addSlug = document.getElementById('add_slug');

    if (addName && addSlug) {

        addName.addEventListener('input', function () {

            addSlug.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

        });

    }



    const addImage = document.getElementById('add_image');
    const addImagePreview = document.getElementById('addImagePreview');

    if (addImage) {

        addImage.addEventListener('change', function () {

            if (this.files && this.files[0]) {

                addImagePreview.src =
                    URL.createObjectURL(this.files[0]);

                addImagePreview.style.display = 'block';

            }

        });

    }


    const addOgImage = document.getElementById('add_og_image');
    const addOgImagePreview = document.getElementById('addOgImagePreview');

    if (addOgImage) {

        addOgImage.addEventListener('change', function () {

            if (this.files && this.files[0]) {

                addOgImagePreview.src =
                    URL.createObjectURL(this.files[0]);

                addOgImagePreview.style.display = 'block';

            }

        });

    }

    const editImage = document.getElementById('edit_image');
    const editImagePreview = document.getElementById('editImagePreview');

    if (editImage) {

        editImage.addEventListener('change', function () {

            if (this.files && this.files[0]) {

                editImagePreview.src =
                    URL.createObjectURL(this.files[0]);

                editImagePreview.style.display = 'block';

            }

        });

    }


    const editOgImage = document.getElementById('edit_og_image');
    const editOgImagePreview = document.getElementById('editOgImagePreview');

    if (editOgImage) {

        editOgImage.addEventListener('change', function () {

            if (this.files && this.files[0]) {

                editOgImagePreview.src =
                    URL.createObjectURL(this.files[0]);

                editOgImagePreview.style.display = 'block';

            }

        });

    }


    const addForm = document.getElementById('addIndustryForm');

    if (addForm) {

        addForm.addEventListener('submit', function (e) {

            e.preventDefault();

            const button =
                document.getElementById('addIndustryBtn');

            const formData =
                new FormData(this);

            button.disabled = true;

            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Saving...';


            fetch("{{ route('industry.store') }}", {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).getAttribute('content'),

                    'Accept': 'application/json'
                },

                body: formData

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

                $('#addIndustryModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message || 'Industry added successfully.',
                    confirmButtonColor: '#dc3545'
                }).then(() => {

                    location.reload();

                });

            })

            .catch(error => {

                console.error(error);

                if (error.status === 409) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Already Exists',
                        text: error.data.message,
                        confirmButtonColor: '#dc3545'
                    });

                }
                else if (error.status === 422) {

                    let message = '';

                    if (error.data.errors) {

                        Object.values(error.data.errors)
                            .forEach(errors => {

                                errors.forEach(msg => {

                                    message += msg + '<br>';

                                });

                            });

                    }
                    else {

                        message =
                            error.data.message ||
                            'Validation failed.';

                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        html: message,
                        confirmButtonColor: '#dc3545'
                    });

                }
                else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text:
                            error.data?.message ||
                            'Something went wrong.',
                        confirmButtonColor: '#dc3545'
                    });

                }

            })

            .finally(() => {

                button.disabled = false;

                button.innerHTML =
                    '<i class="fas fa-save"></i> Save Industry';

            });

        });

    }


    document.querySelectorAll('.editIndustry')
        .forEach(button => {

            button.addEventListener('click', function () {

                const id = this.dataset.id;

                fetch(
                    "{{ url('/industry/edit') }}/" + id,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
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

                    document.getElementById('edit_id').value =
                        data.id;

                    document.getElementById('edit_name').value =
                        data.name || '';

                    document.getElementById('edit_icon').value =
                        data.icon || '';

                    document.getElementById('edit_slug').value =
                        data.slug || '';

                    document.getElementById('edit_short_heading').value =
                        data.short_heading || '';

                    document.getElementById('edit_description').value =
                        data.description || '';

                    document.getElementById('edit_status').value =
                        data.status;

                    document.getElementById('edit_image_alt').value =
                        data.image_alt || '';

                    document.getElementById('edit_meta_title').value =
                        data.meta_title || '';

                    document.getElementById('edit_meta_description').value =
                        data.meta_description || '';

                    document.getElementById('edit_meta_keywords').value =
                        data.meta_keywords || '';

                    document.getElementById('edit_canonical_url').value =
                        data.canonical_url || '';

                    document.getElementById('edit_og_title').value =
                        data.og_title || '';

                    document.getElementById('edit_og_description').value =
                        data.og_description || '';

                    document.getElementById('edit_og_type').value =
                        data.og_type || 'website';

                    document.getElementById('edit_robots').value =
                        data.robots || 'index, follow';

                    const imagePreview =
                        document.getElementById('editImagePreview');

                    if (data.image_url) {

                        imagePreview.src =
                            data.image_url;

                        imagePreview.style.display =
                            'block';

                    }
                    else {

                        imagePreview.src = '';

                        imagePreview.style.display =
                            'none';

                    }


                    const ogImagePreview =
                        document.getElementById('editOgImagePreview');

                    if (data.og_image_url) {

                        ogImagePreview.src =
                            data.og_image_url;

                        ogImagePreview.style.display =
                            'block';

                    }
                    else {

                        ogImagePreview.src = '';

                        ogImagePreview.style.display =
                            'none';

                    }


                    $('#editIndustryModal').modal('show');

                })

                .catch(error => {

                    console.error(error);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text:
                            error.message ||
                            'Unable to load industry.',
                        confirmButtonColor: '#dc3545'
                    });

                });

            });

        });


    const editForm =
        document.getElementById('editIndustryForm');

    if (editForm) {

        editForm.addEventListener('submit', function (e) {

            e.preventDefault();

            const id =
                document.getElementById('edit_id').value;

            const button =
                document.getElementById('updateIndustryBtn');

            const formData =
                new FormData(this);

            button.disabled = true;

            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Updating...';


            fetch(
                "{{ url('/industry/update') }}/" + id,
                {
                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).getAttribute('content'),

                        'Accept': 'application/json'
                    },

                    body: formData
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

                $('#editIndustryModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text:
                        data.message ||
                        'Industry updated successfully.',
                    confirmButtonColor: '#dc3545'
                }).then(() => {

                    location.reload();

                });

            })

            .catch(error => {

                console.error(error);

                if (error.status === 409) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Already Exists',
                        text: error.data.message,
                        confirmButtonColor: '#dc3545'
                    });

                }
                else if (error.status === 422) {

                    let message = '';

                    if (error.data.errors) {

                        Object.values(error.data.errors)
                            .forEach(errors => {

                                errors.forEach(msg => {

                                    message += msg + '<br>';

                                });

                            });

                    }
                    else {

                        message =
                            error.data.message ||
                            'Validation failed.';

                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        html: message,
                        confirmButtonColor: '#dc3545'
                    });

                }
                else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text:
                            error.data?.message ||
                            'Something went wrong.',
                        confirmButtonColor: '#dc3545'
                    });

                }

            })

            .finally(() => {

                button.disabled = false;

                button.innerHTML =
                    '<i class="fas fa-save"></i> Update Industry';

            });

        });

    }

    document.querySelectorAll('.statusIndustry')
        .forEach(button => {

            button.addEventListener('click', function () {

                const id =
                    this.dataset.id;

                const currentStatus =
                    parseInt(this.dataset.status);

                const newStatus =
                    currentStatus === 1 ? 0 : 1;


                Swal.fire({

                    title: 'Change Status?',

                    text:
                        newStatus === 1
                            ? 'Do you want to activate this industry?'
                            : 'Do you want to deactivate this industry?',

                    icon: 'question',

                    showCancelButton: true,

                    confirmButtonColor: '#dc3545',

                    cancelButtonColor: '#6c757d',

                    confirmButtonText: 'Yes, change it!'

                })

                .then(result => {

                    if (!result.isConfirmed) {
                        return;
                    }


                    fetch(
                        "{{ url('/industry/status') }}/" + id,
                        {
                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).getAttribute('content'),

                                'Accept':
                                    'application/json'

                            },

                            body: JSON.stringify({
                                status: newStatus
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
                            icon: 'success',
                            title: 'Updated',
                            text:
                                data.message ||
                                'Status updated successfully.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {

                            location.reload();

                        });

                    })

                    .catch(error => {

                        console.error(error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text:
                                error.message ||
                                'Unable to update status.',
                            confirmButtonColor: '#dc3545'
                        });

                    });

                });

            });

        });


    document.querySelectorAll('.deleteIndustry')
        .forEach(button => {

            button.addEventListener('click', function () {

                const id =
                    this.dataset.id;


                Swal.fire({

                    title: 'Delete Industry?',

                    text:
                        'This action cannot be undone.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#dc3545',

                    cancelButtonColor: '#6c757d',

                    confirmButtonText:
                        'Yes, delete it!'

                })

                .then(result => {

                    if (!result.isConfirmed) {
                        return;
                    }


                    fetch(
                        "{{ url('/industry/delete') }}/" + id,
                        {
                            method: 'DELETE',

                            headers: {

                                'X-CSRF-TOKEN':
                                    document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).getAttribute('content'),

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

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text:
                                data.message ||
                                'Industry deleted successfully.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {

                            const row =
                                document.getElementById(
                                    'industryRow' + id
                                );

                            if (row) {
                                row.remove();
                            }

                        });

                    })

                    .catch(error => {

                        console.error(error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text:
                                error.message ||
                                'Unable to delete industry.',
                            confirmButtonColor: '#dc3545'
                        });

                    });

                });

            });

        });

});

</script>

@endsection