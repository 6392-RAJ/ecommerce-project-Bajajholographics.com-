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

.product-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 2px;
}
.approval-control {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
}

.approval-switch {
    position: relative;
    display: inline-block;
    width: 54px;
    height: 28px;
    margin: 0;
}

.approval-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.approval-toggle {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background-color: #dc3545;
    border-radius: 30px;
    transition: .3s;
}

.approval-toggle:before {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    left: 4px;
    top: 4px;
    background: white;
    border-radius: 50%;
    transition: .3s;
}

.approval-switch input:checked + .approval-toggle {
    background-color: #28a745;
}

.approval-switch input:checked + .approval-toggle:before {
    transform: translateX(26px);
}

.approval-label {
    font-weight: 600;
    font-size: 13px;
}
</style>

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1>Product</h1>

            </div>


            <div class="col-sm-6">

                <div class="float-sm-right">
                <a href="{{ route('product.export', request()->query()) }}"
                   class="btn btn-success">
                    <i class="fas fa-file-excel"></i>
                    Export All Excel
                </a>
                @if(auth('admin')->user()->hasPermission('product.create'))
                    <a href="{{ route('product.create') }}"
                        class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add Product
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
                    Product List1
                </h3>

            </div>


            <div class="card-body">
                <form method="GET" action="{{ route('product.index') }}" class="mb-4 p-3 border rounded">
                    <div class="row">
                
                        <div class="col-md-3 mb-3">
                            <label for="filter_category_id">Category</label>
                            <select name="category_id" id="filter_category_id" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <div class="col-md-3 mb-3">
                            <label for="filter_sub_category_id">Sub Category</label>
                            <select name="sub_category_id" id="filter_sub_category_id" class="form-control">
                                <option value="">All Sub Categories</option>
                                @foreach($subCategories as $sub)
                                    <option value="{{ $sub->id }}"
                                        data-category="{{ $sub->category_id }}"
                                        {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <div class="col-md-3 mb-3">
                            <label for="filter_sub_sub_category_id">Sub Sub Category</label>
                            <select name="sub_sub_category_id" id="filter_sub_sub_category_id" class="form-control">
                                <option value="">All Sub Sub Categories</option>
                                @foreach($subSubCategories as $subSub)
                                    <option value="{{ $subSub->id }}"
                                        data-category="{{ $subSub->category_id }}"
                                        data-sub-category="{{ $subSub->sub_category_id }}"
                                        {{ request('sub_sub_category_id') == $subSub->id ? 'selected' : '' }}>
                                        {{ $subSub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <div class="col-md-3 mb-3">
                            <label for="filter_search">Search Product</label>
                            <input type="text"
                                   name="search"
                                   id="filter_search"
                                   class="form-control"
                                   placeholder="Name, slug or category..."
                                   value="{{ request('search') }}">
                        </div>
                
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter / Search
                            </button>
                
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                
                    </div>
                </form>
                <div id="approvalMessage" class="alert d-none"></div>
                <table
                    class="table table-bordered table-striped"
                    id="productTable">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Image</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Sub Sub Category</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Status</th>
                            @if(auth('admin')->user()->hasPermission('product.approve'))
                                <th>Is Shown</th>
                            @endif
                            <th width="120">Action</th>

                        </tr>

                    </thead>
                    <tbody>
                      <?php   $i=1;?>
                    @forelse($products as $product)

                        <tr id="product-row-{{ $product->id }}">
                            <td><?php echo $i++ ?></td>
                            <td>
                                @if(!empty($product->image))

                                    <img src="{{ env('FRONTEND_URL') }}/products/{{ $product->image }}"
                                        class="product-image"
                                        alt="{{ $product->name }}">
                                @else

                                    <span class="text-muted">
                                        No Image
                                    </span>

                                @endif

                            </td>
                            <td>{{ $product->category_name ?? 'N/A' }}</td>
                            <td>{{ $product->sub_category_name ?? 'N/A' }}</td>
                           <td>{{ $product->sub_sub_category_name ?? 'N/A' }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->slug }}</td>
                            <td>
                                <div class="custom-control custom-switch">
                            
                                    <inputm type="checkbox"
                                        class="custom-control-input productStatusSwitch"
                                        id="productStatus{{ $product->id }}"
                                        data-id="{{ $product->id }}"
                                        {{ $product->status == 1 ? 'checked' : '' }}>
                            
                                    <label class="custom-control-label"
                                        for="productStatus{{ $product->id }}"
                                    ></label>
                            
                                </div>
                            
                                <span id="productStatusText{{ $product->id }}"
                                    class="{{ $product->status == 1 ? 'text-success' : 'text-danger' }}"
                                    style="font-weight:600;">
                                    {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            
                            </td>
                            @if(auth('admin')->user()->hasPermission('product.approve'))
                            <td>
                                 
                                <div class="approval-control">
                                    <label class="approval-switch">
                                        <input type="checkbox"
                                               class="approvalSlider"
                                               data-id="{{ $product->id }}"
                                               data-old-status="{{ $product->approval_status ?? 'pending' }}"
                                               data-approve-url="{{ route('admin.product.approve', $product->id) }}"
                                               data-reject-url="{{ route('admin.product.reject', $product->id) }}"
                                               {{ $product->approval_status == 'approved' ? 'checked' : '' }}>
                            
                                        <span class="approval-toggle"></span>
                                    </label>
                            
                                    <span class="approval-label
                                        {{ $product->approval_status == 'approved' ? 'text-success' :
                                           ($product->approval_status == 'rejected' ? 'text-danger' : 'text-warning') }}"
                                          id="approvalLabel{{ $product->id }}">
                                        {{ ucfirst($product->approval_status ?? 'pending') }}
                                    </span>
                                </div>
                                
                            </td>
                               @endif 
                            <td>
                                <div class="mt-2">
                                    @if(auth('admin')->user()->hasPermission('product.edit'))
                                        <a href="{{ route('product.edit', $product->id) }}"
                                           class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    @endif
                            
                                    @if(auth('admin')->user()->hasPermission('product.delete'))
                                        <button type="button"
                                                class="btn btn-danger btn-sm deleteProduct"
                                                data-id="{{ $product->id }}"
                                                data-name="{{ $product->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center">

                                No products found.

                            </td>

                        </tr>

                    @endforelse


                    </tbody>

                </table>
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <div>
                        Showing {{ $products->firstItem() ?? 0 }}
                        to {{ $products->lastItem() ?? 0 }}
                        of {{ $products->total() }} products
                    </div>
                
                    <div>
                        {{ $products->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>

<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.productStatusSwitch')
        .forEach(function (switchButton) {

        switchButton.addEventListener('change', function () {

            const id = this.dataset.id;

            const newStatus = this.checked ? 1 : 0;

            const oldStatus = this.checked ? 0 : 1;

            const statusText = document.getElementById(
                'productStatusText' + id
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
                "{{ url('/product') }}/" + id + "/status",
                {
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
                        status: newStatus
                    })
                }
            )


            .then(async function (response) {

                const data = await response.json();
                console.log(
                    'Product Status Response:',
                    data
                );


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

                } else {

                    throw {
                        data: data
                    };

                }

            })


            .catch(function (error) {

                console.error(
                    'Product Status Error:',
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

                            : 'Unable to update product status.'

                });

            });

        });

    });

});

</script>
<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.deleteProduct')
        .forEach(function (button) {

        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const deleteButton = this;

            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to delete "' +
                    name +
                    '"?',

                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText:
                    'Yes, delete it!',
                cancelButtonText:
                    'Cancel'

            })


            .then(function (result) {

                if (!result.isConfirmed) {
                    return;
                }


                deleteButton.disabled = true;
                deleteButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i>';
                fetch("{{ url('/product') }}/" + id,
                    {

                        method: 'DELETE',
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


                .then(async function (response) {

                    const data =await response.json();
                    console.log('Delete Response:',data);


                    if (!response.ok) {
                        throw {
                            status:response.status,
                            data:data
                        };
                    }

                    return data;
                })


                .then(function (data) {
                    if (data.status === true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            confirmButtonText: 'OK'
                        })


                        .then(function (result) {
                            if (result.isConfirmed) {
                                const row =deleteButton.closest('tr');

                                if (row) {
                                    row.remove();
                                }
                            }

                        });


                    } else {

                        throw {
                            data: data
                        };

                    }

                })


                .catch(function (error) {

                    console.error('Delete Error:',error);

                    deleteButton.disabled = false;
                    deleteButton.innerHTML =
                        '<i class="fas fa-trash"></i>';

                    Swal.fire({
                        icon: 'error',
                        title: 'Delete Failed',
                        text:
                            error.data &&
                            error.data.message
                                ? error.data.message
                                : 'Unable to delete product.'

                    });

                });

            });

        });

    });

});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const category = document.getElementById('filter_category_id');
    const subCategory = document.getElementById('filter_sub_category_id');
    const subSubCategory = document.getElementById('filter_sub_sub_category_id');

    function updateSubCategories(reset = false) {
        const categoryId = category.value;

        if (reset) {
            subCategory.value = '';
            subSubCategory.value = '';
        }

        Array.from(subCategory.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = !!categoryId &&
                option.dataset.category !== categoryId;
        });

        if (subCategory.selectedOptions[0]?.hidden) {
            subCategory.value = '';
        }

        updateSubSubCategories(reset);
    }

    function updateSubSubCategories(reset = false) {
        const categoryId = category.value;
        const subCategoryId = subCategory.value;

        if (reset) {
            subSubCategory.value = '';
        }

        Array.from(subSubCategory.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const matchesCategory = !categoryId ||
                option.dataset.category === categoryId;

            const matchesSubCategory = !subCategoryId ||
                option.dataset.subCategory === subCategoryId;

            option.hidden = !(matchesCategory && matchesSubCategory);
        });

        if (subSubCategory.selectedOptions[0]?.hidden) {
            subSubCategory.value = '';
        }
    }

    category.addEventListener('change', () => updateSubCategories(true));
    subCategory.addEventListener('change', () => updateSubSubCategories(true));

    updateSubCategories(false);
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.approvalSlider').forEach(function (slider) {

        slider.addEventListener('change', async function () {
            const oldStatus = slider.dataset.oldStatus || 'pending';

            const newStatus = slider.checked ? 'approved' : 'rejected';

            const url = newStatus === 'approved'
                ? slider.dataset.approveUrl
                : slider.dataset.rejectUrl;

            const productId = slider.dataset.id;
            const label = document.getElementById('approvalLabel' + productId);
            const messageBox = document.getElementById('approvalMessage');

            if (!confirm('Are you sure you want to ' + newStatus + ' this product?')) {
                slider.checked = oldStatus === 'approved';
                return;
            }

            slider.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok || data.success !== true) {
                    throw new Error(data.message || 'Unable to update status.');
                }

                slider.dataset.oldStatus = newStatus;

                if (label) {
                    label.textContent =
                        newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

                    label.classList.remove(
                        'text-success', 'text-danger', 'text-warning'
                    );

                    label.classList.add(
                        newStatus === 'approved' ? 'text-success' : 'text-danger'
                    );
                }

                messageBox.className = 'alert alert-success';
                messageBox.textContent = data.message;
                
                // Hide alert after 3 seconds
                setTimeout(function () {
                    messageBox.textContent = '';
                    messageBox.className = 'alert d-none';
                }, 3000);

            } catch (error) {
                slider.checked = oldStatus === 'approved';

                messageBox.className = 'alert alert-danger';
                messageBox.textContent = error.message;

                console.error('Approval error:', error);
            } finally {
                slider.disabled = false;
            }
        });
    });
});
</script>
@endsection