@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>Edit Category</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ route('category.index') }}">
                            Category
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Edit Category
                    </li>

                </ol>
            </div>

        </div>

    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <div class="row">

            <div class="col-md-8">

                <div class="card card-primary">

                    <div class="card-header">
                        <h3 class="card-title">
                            Admin Category
                        </h3>
                    </div>

                    <form id="categoryEditForm"
                        action="{{ route('category.update', $category->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">

                            <div id="message"></div>

                            <div class="form-group">

                                <label for="name">Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    placeholder="Enter name"
                                    value="{{ $category->name }}"
                                    required>

                                <span class="text-danger error-name"></span>

                            </div>

                            <div class="form-group">

                                <label for="slug">Slug</label>

                                <input
                                    type="text"
                                    name="slug"
                                    id="slug"
                                    class="form-control"
                                    placeholder="Enter slug"
                                    value="{{ $category->slug }}"
                                    required
                                    readonly
                                >

                                <span class="text-danger error-slug"></span>

                            </div>

                            <div class="form-group">

                                <label for="icon">Icon</label>

                                <input
                                    type="text"
                                    name="icon"
                                    id="icon"
                                    class="form-control"
                                    placeholder="Enter icon"
                                    value="{{ $category->icon }}"
                                    required
                                >

                                <span class="text-danger error-icon"></span>

                            </div>

                            <!--<div class="form-group">-->

                            <!--    <label>Current Image</label>-->

                            <!--    <div class="mt-2">-->

                            <!--        @if(!empty($category->image))-->

                            <!--            <img-->
                            <!--                src="{{ env('FRONTEND_URL') }}/category/{{ $category->image }}"-->
                            <!--                alt="{{ $category->name }}"-->
                            <!--                width="120"-->
                            <!--                height="120"-->
                            <!--                style="-->
                            <!--                    object-fit: cover;-->
                            <!--                    border: 1px solid #ddd;-->
                            <!--                    border-radius: 5px;-->
                            <!--                    padding: 3px;-->
                            <!--                "-->
                            <!--            >-->

                            <!--        @else-->

                            <!--            <div class="text-muted">-->
                            <!--                No Image Available-->
                            <!--            </div>-->

                            <!--        @endif-->

                            <!--    </div>-->

                            <!--</div>-->

                            <!--<div class="form-group">-->

                            <!--    <label for="image">-->
                            <!--        Change Image-->
                            <!--    </label>-->

                            <!--    <div class="custom-file">-->

                            <!--        <input type="file"-->
                            <!--            name="image"-->
                            <!--            id="image"-->
                            <!--            class="custom-file-input"-->
                            <!--            accept=".png,.jpg,.jpeg">-->

                            <!--        <label class="custom-file-label"-->
                            <!--            for="image">-->
                            <!--            Choose new image-->
                            <!--        </label>-->
                            <!--    </div>-->

                            <!--    <small class="form-text text-danger">-->
                            <!--        Allowed: PNG, JPG, JPEG | Maximum 5 MB-->
                            <!--    </small>-->
                            <!--    <span class="text-danger error-image"></span>-->

                            <!--</div>-->

                        </div>


                        <div class="card-footer text-left">

                            <button type="submit" class="btn btn-primary"
                                id="updateCategory">
                                <i class="fas fa-save"></i>
                                Update Category
                            </button>

                            <a href="{{ route('category.index') }}"
                                class="btn btn-secondary">
                                Back
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('categoryEditForm');
    const button = document.getElementById('updateCategory');

    form.addEventListener('submit', function (e) {

        e.preventDefault();

        const formData = new FormData(form);

        button.disabled = true;
        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }

        })

        .then(response => response.json())

        .then(data => {

            console.log(data);

            if (data.status === true) {

                   Swal.fire({
                    icon: 'success',
                    title: 'Updated Successfully!',
                    text: data.message,
                    confirmButtonText: 'OK'
                }).then(function (result) {
                
                    if (result.isConfirmed) {
                        window.location.reload();
                    }
                
                });

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: data.message || 'Category could not be updated.'
                });

            }

        })

        .catch(error => {

            console.error(error);

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong while updating the category.'
            });
        })

        .finally(() => {

            button.disabled = false;
            button.innerHTML =
                '<i class="fas fa-save"></i> Update Category';
            
        });

    });

});

</script>
@endsection
