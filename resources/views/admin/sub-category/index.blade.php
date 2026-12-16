@extends('admin.layouts.app')

@section('content')
<style>

.custom-control-input:checked ~ .custom-control-label::before {
    background-color: #28a745;
    border-color: #28a745;
}

.statusText {
    font-weight: 600;
}

</style>

<style>
    .subcategory-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
        gap: 3px;
    }

    .subcategory-pagination .page-link {
        min-width: 38px;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        color: #007bff;
    }

    .subcategory-pagination .page-item.active .page-link {
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    .subcategory-pagination svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
    }
</style>

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>Sub Category</h1>
            </div>

            <div class="col-sm-6">

                <div class="float-sm-right d-flex flex-wrap" style="gap: 8px;">

                    <a href="{{ route('subcategory.export', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel"></i>
                        Export All Excel
                    </a>
                
                    @if(auth('admin')->user()->hasPermission('subcategory.create'))
                        <a href="{{ route('subcategory.create') }}"
                           class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Sub Category
                        </a>
                    @endif
                
                </div>

            </div>

        </div>

    </div>

</section>


<section class="content">

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Sub Category List
                </h3>

            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('subcategory.index') }}" class="mb-4">
                    <div class="row">
                
                        <!-- Category Filter -->
                        <div class="col-md-3 mb-2">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">All Categories</option>
                
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <!-- Sub Category Filter -->
                        <div class="col-md-3 mb-2">
                            <label for="sub_category_id">Sub Category</label>
                            <select name="sub_category_id" id="sub_category_id" class="form-control">
                                <option value="">All Sub Categories</option>
                
                                @foreach($filterSubCategories as $sub)
                                    <option
                                        value="{{ $sub->id }}"
                                        data-category="{{ $sub->category_id }}"
                                        {{ (string) request('sub_category_id') === (string) $sub->id ? 'selected' : '' }}>
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <!-- Search Box -->
                        <div class="col-md-3 mb-2">
                            <label for="search">Search</label>
                            <input
                                type="text"
                                name="search"
                                id="search"
                                class="form-control"
                                placeholder="Category, sub-category or slug"
                                value="{{ request('search') }}">
                        </div>
                
                        <!-- Buttons -->
                        <div class="col-md-3 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                
                            <a href="{{ route('subcategory.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                
                    </div>
                </form>
                <table class="table table-bordered table-striped"
                    id="subCategoryTable">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Category</th>

                            <th>Image</th>

                            <th>Sub Category</th>

                            <th>Slug</th>

                            <th>Description</th>

                            <th>Status</th>

                            <th width="180">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>
                    @forelse($subCategories as $loopIndex => $subCategory)

                        <tr id="sub-category-row-{{ $subCategory->id }}">
                            <td>
                                {{ method_exists($subCategories, 'firstItem') ? (($subCategories->firstItem() ?? 1) + $loop->index) : ($loop->iteration) }}
                            </td>
                            
                            <td>
                                {{ $subCategory->category_name }}
                            </td>

                            <td>

                                @if(!empty($subCategory->image))

                                    <img
                                        src="{{ env('FRONTEND_URL') }}/sub_category/{{ $subCategory->image }}"
                                        width="60"
                                        height="60"
                                        style="
                                            width:60px;
                                            height:60px;
                                            object-fit:cover;
                                            border:1px solid #ddd;
                                            border-radius:5px;
                                            padding:2px;
                                        "
                                        alt="{{ $subCategory->name }}">

                                @else

                                    <span class="text-muted">
                                        No Image
                                    </span>

                                @endif

                            </td>

                            <td>{{ $subCategory->name }}</td>
                            <td>{{ $subCategory->slug }}</td>

                            <td>
                                @if(!empty($subCategory->description))

                                    {{ Str::limit(
                                        strip_tags($subCategory->description),
                                        60
                                    ) }}

                                @else

                                    <span class="text-muted">
                                        No Description
                                    </span>

                                @endif

                            </td>
                            <td>
                                <div class="custom-control custom-switch">
                            
                                    <input
                                        type="checkbox"
                                        class="custom-control-input statusSwitch"
                                        id="status_{{ $subCategory->id }}"
                                        data-id="{{ $subCategory->id }}"
                                        {{ $subCategory->status == 1 ? 'checked' : '' }}>
                            
                                    <label
                                        class="custom-control-label"
                                        for="status_{{ $subCategory->id }}"
                                    ></label>
                                </div>
                            
                                <span
                                    id="statusText_{{ $subCategory->id }}"
                                    class="{{ $subCategory->status == 1 ? 'text-success' : 'text-danger' }}"
                                    style="font-weight:600;"
                                >
                                    {{ $subCategory->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            
                            </td>
                            
                            <td>
                             @if(auth('admin')->user()->hasPermission('subcategory.edit'))
                                <a href="{{ route('subcategory.edit', $subCategory->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                            @endif    
                            @if(auth('admin')->user()->hasPermission('subcategory.delete'))
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm deleteSubCategory"
                                    data-id="{{ $subCategory->id }}"
                                    data-name="{{ $subCategory->name }}">

                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif    
                            </td>
                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center">
                                No sub categories found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

                {{-- Pagination: preserves category, sub-category and search filters --}}
                @if(method_exists($subCategories, 'links'))
                    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                        <small class="text-muted mb-2">
                            Showing {{ $subCategories->firstItem() ?? 0 }}
                            to {{ $subCategories->lastItem() ?? 0 }}
                            of {{ $subCategories->total() }} sub categories
                        </small>

                        <div class="subcategory-pagination">
                            {{ $subCategories->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>

</section>

<script>

document.addEventListener('DOMContentLoaded', function () {
document.querySelectorAll('.deleteSubCategory')
        .forEach(function (button) {

        button.addEventListener('click', function () {

            const id = this.dataset.id;
            const name = this.dataset.name;
            const deleteButton = this;

            Swal.fire({
                title: 'Are you sure?',
                text:
                    'Are you sure you want to delete "' +
                    name +
                    '"?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then(function (result) {


                if (!result.isConfirmed) {
                    return;
                }


                deleteButton.disabled = true;
                deleteButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i>';
                fetch(
                    "{{ url('subcategory') }}/" + id,
                    {   method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN':
                                document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).getAttribute('content'),

                            'X-Requested-With':
                                'XMLHttpRequest',

                            'Accept':
                                'application/json'

                        }

                    }
                )

                .then(function (response) {

                    return response.json()
                        .then(function (data) {

                            if (!response.ok) {

                                throw {

                                    status:
                                        response.status,

                                    data: data

                                };

                            }

                            return data;

                        });

                })



                .then(function (data) {

                    console.log(
                        'Delete Response:',
                        data
                    );

                    if (data.status === true) {

                        Swal.fire({

                            icon: 'success',
                            title: 'Deleted!',
                            text:
                                data.message ||
                                'Sub Category deleted successfully.',
                             confirmButtonText: 'OK'

                        });

                        const row =
                            document.getElementById(
                                'sub-category-row-' + id);
                        if (row) {
                            row.remove();
                        }
                    }

                    else {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Delete!',
                            text:
                                data.message ||
                                'Sub Category could not be deleted.',

                            confirmButtonText: 'OK'

                        });

                        deleteButton.disabled = false;

                        deleteButton.innerHTML =
                            '<i class="fas fa-trash"></i>';

                    }

                })


                .catch(function (error) {

                    console.error(
                        'Delete Error:',
                        error
                    );


                    Swal.fire({

                        icon: 'error',
                        title: 'Error',
                        text:
                            error.data &&
                            error.data.message

                                ? error.data.message

                                : 'Unable to delete sub category.'
                    });


                    deleteButton.disabled = false;
                    deleteButton.innerHTML =
                        '<i class="fas fa-trash"></i>';
                });

            });

        });

    });

});

</script>
<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.statusSwitch').forEach(function (switchButton) {

        switchButton.addEventListener('change', function () {

            const id = this.dataset.id;

            const status = this.checked ? 1 : 0;

            const statusText =
                document.getElementById('statusText_' + id);


            // Save old state
            const oldStatus = this.checked ? 0 : 1;


            // Change text
            if (status === 1) {

                statusText.textContent = 'Active';

                statusText.classList.remove('text-danger');
                statusText.classList.add('text-success');

            } else {

                statusText.textContent = 'Inactive';

                statusText.classList.remove('text-success');
                statusText.classList.add('text-danger');

            }



            fetch("{{ url('/subcategory') }}/" + id + "/status", {

                method: 'POST',

                headers: {

                    'Content-Type': 'application/json',

                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).getAttribute('content'),

                    'X-Requested-With':
                        'XMLHttpRequest',

                    'Accept':
                        'application/json'

                },

                body: JSON.stringify({

                    status: status

                })

            })


            .then(async function (response) {

                const data = await response.json();

                console.log('STATUS RESPONSE:', data);


                if (!response.ok) {

                    throw {
                        status: response.status,
                        data: data
                    };

                }


                return data;

            })


            .then(function (data) {


                if (data.status === true) {


                    Swal.fire({

                        icon: 'success',

                        title: 'Status Updated!',

                        text: data.message,

                        timer: 1500,

                        timerProgressBar: true,

                        showConfirmButton: false

                    });

                }


                else {


                    throw {
                        data: data
                    };

                }

            })


            .catch(function (error) {

                console.error(
                    'STATUS UPDATE ERROR:',
                    error
                );

                switchButton.checked =
                    oldStatus === 1;


                if (oldStatus === 1) {

                    statusText.textContent = 'Active';

                    statusText.classList.remove('text-danger');
                    statusText.classList.add('text-success');

                } else {

                    statusText.textContent = 'Inactive';

                    statusText.classList.remove('text-success');
                    statusText.classList.add('text-danger');

                }


                Swal.fire({

                    icon: 'error',

                    title: 'Update Failed',

                    text:
                        error.data &&
                        error.data.message

                            ? error.data.message

                            : 'Unable to update status.'

                });

            });

        });

    });

});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const subCategorySelect = document.getElementById('sub_category_id');

    function filterSubCategories() {
        const categoryId = categorySelect.value;
        const selectedSubCategory = subCategorySelect.value;

        Array.from(subCategorySelect.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const matches = !categoryId ||
                option.dataset.category === categoryId;

            option.hidden = !matches;
        });

        const selectedOption = subCategorySelect.options[
            subCategorySelect.selectedIndex
        ];

        if (selectedOption && selectedOption.hidden) {
            subCategorySelect.value = '';
        }
    }

    categorySelect.addEventListener('change', function () {
        subCategorySelect.value = '';
        filterSubCategories();
    });

    filterSubCategories();
});
</script>
@endsection