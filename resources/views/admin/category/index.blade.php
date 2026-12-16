@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Category</h1>
            </div>

            <div class="col-sm-6">
                <div class="float-sm-right">
                @if(auth('admin')->user()->hasPermission('category.create'))
                    <a href="{{route('category.create')}}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Category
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
                <h3 class="card-title">Category List</h3>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('category.index') }}" class="mb-4">
                    <div class="row">
                
                        <!-- Category Dropdown -->
                        <div class="col-md-4 mb-2">
                            <label for="categoryFilter">Select Category</label>
                
                            <select name="name" id="categoryFilter" class="form-control">
                                <option value="">All Categories</option>
                
                                @foreach($categoryNames as $name)
                                    <option value="{{ $name }}"
                                        {{ request('name') === $name ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <!-- Search Box -->
                        <div class="col-md-4 mb-2">
                            <label for="categorySearch">Search Category</label>
                
                            <input
                                type="text"
                                name="search"
                                id="categorySearch"
                                class="form-control"
                                placeholder="Search by name or slug..."
                                value="{{ request('search') }}"
                            >
                        </div>
                
                        <!-- Buttons -->
                        <div class="col-md-4 mb-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Search
                            </button>
                
                            <a href="{{ route('category.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                
                    </div>
                </form>
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <!--<th>Image</th>-->
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Icon</th>
                            <th>Status</th>
                            <th width="160">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($categories as $category)

                        <tr id="category-row-{{ $category->id }}">

                            <td>{{ $category->id }}</td>

                            <!--<td>-->
                            <!--    @if($category->image)-->
                            <!--        <img-->
                            <!--            src="{{ env('FRONTEND_URL') }}/category/{{ $category->image }}"-->
                            <!--            width="60"-->
                            <!--            height="60"-->
                            <!--            style="object-fit: cover;"-->
                            <!--            alt="{{ $category->name }}"-->
                            <!--        >-->
                            <!--    @else-->
                            <!--        No Image-->
                            <!--    @endif-->
                            <!--</td>-->

                            <td>{{ $category->name }}</td>

                            <td>{{ $category->slug }}</td>

                            <td>{{ $category->icon }}</td>

                            <td>

                                <div class="custom-control custom-switch">
                
                                    <input
                                        type="checkbox"
                                        class="custom-control-input categoryStatusSwitch"
                                        id="categoryStatus{{ $category->id }}"
                                        data-id="{{ $category->id }}"
                                        {{ $category->status == 1 ? 'checked' : '' }}
                                    >
                
                                    <label
                                        class="custom-control-label"
                                        for="categoryStatus{{ $category->id }}"
                                    ></label>
                
                                </div>
                
                
                                <span
                                    id="categoryStatusText{{ $category->id }}"
                                    class="{{ $category->status == 1 ? 'text-success' : 'text-danger' }}"
                                    style="font-weight:600;"
                                >
                                    {{ $category->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                
                            </td>
                

                            <td>
                            @if(auth('admin')->user()->hasPermission('category.edit'))
                               <a href="{{ route('category.edit', $category->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                            @endif
                                <!--<button type="button"-->
                                <!--    class="btn btn-sm btn-danger deleteCategory"-->
                                <!--    data-id="{{ $category->id }}"-->
                                <!--    data-name="{{ $category->name }}">-->
                                <!--    <i class="fas fa-trash"></i>-->
                                <!--</button>-->

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No categories found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</section>
<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.deleteCategory').forEach(function (button) {

        button.addEventListener('click', function () {

            const id = this.dataset.id;
            const name = this.dataset.name;
            const deleteButton = this;

            Swal.fire({

                title: 'Are you sure?',
                text: 'You want to delete "' + name + '"?',
                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'

            }).then((result) => {

                if (!result.isConfirmed) {
                    return;
                }

                deleteButton.disabled = true;

                deleteButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i>';


                fetch("{{ url('admin/category') }}/" + id, {

                    method: 'DELETE',

                    headers: {

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).getAttribute('content'),

                        'X-Requested-With': 'XMLHttpRequest',

                        'Accept': 'application/json'

                    }

                })

                .then(async function (response) {

                    const data = await response.json();

                    console.log('Delete Response:', data);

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
                            title: 'Deleted!',
                            text: data.message ||
                                'Category deleted successfully.',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });


                        // Remove deleted row
                        const row = deleteButton.closest('tr');

                        if (row) {
                            row.remove();
                        }

                    } else {

                        Swal.fire({

                            icon: 'error',

                            title: 'Delete Failed',

                            text: data.message ||
                                'Category could not be deleted.'

                        });

                        deleteButton.disabled = false;

                        deleteButton.innerHTML =
                            '<i class="fas fa-trash"></i>';

                    }

                })

                .catch(function (error) {

                    console.error('Delete Error:', error);

                    Swal.fire({

                        icon: 'error',

                        title: 'Error',

                        text:
                            error.data &&
                            error.data.message
                                ? error.data.message
                                : 'Unable to delete category.'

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

    document
        .querySelectorAll('.categoryStatusSwitch')
        .forEach(function (switchButton) {


        switchButton.addEventListener('change', function () {

            const id = this.dataset.id;

            const newStatus =
                this.checked ? 1 : 0;


            const oldStatus =
                this.checked ? 0 : 1;


            const statusText =
                document.getElementById(
                    'categoryStatusText' + id
                );


            if (newStatus === 1) {

                statusText.textContent = 'Active';

                statusText.classList.remove('text-danger');

                statusText.classList.add('text-success');

            } else {

                statusText.textContent = 'Inactive';

                statusText.classList.remove('text-success');

                statusText.classList.add('text-danger');

            }


            fetch(
                "{{ url('/category') }}/" +
                id +
                "/status",
                {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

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

                        status: newStatus

                    })

                }
            )


            .then(async function (response) {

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


            .then(function (data) {


                if (data.status === true) {


                    Swal.fire({

                        icon: 'success',

                        title: 'Status Updated!',

                        text: data.message,

                        confirmButtonText: 'OK'

                    });


                } else {

                    throw {
                        data: data
                    };

                }

            })


            .catch(function (error) {

                console.error(
                    'Category Status Error:',
                    error
                );

                switchButton.checked =
                    oldStatus === 1;


                if (oldStatus === 1) {

                    statusText.textContent =
                        'Active';

                    statusText.classList.remove(
                        'text-danger'
                    );

                    statusText.classList.add(
                        'text-success'
                    );

                } else {

                    statusText.textContent =
                        'Inactive';

                    statusText.classList.remove(
                        'text-success'
                    );

                    statusText.classList.add(
                        'text-danger'
                    );

                }


                Swal.fire({

                    icon: 'error',

                    title: 'Update Failed',

                    text:
                        error.data &&
                        error.data.message
                            ? error.data.message
                            : 'Unable to update category status.'

                });

            });

        });

    });

});

</script>
@endsection