@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Add Category</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('category.index') }}">Category</a>
                    </li>
                    <li class="breadcrumb-item active">Add Category</li>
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
                        <h3 class="card-title">Admin Category</h3>
                    </div>

                    <form id="categoryForm"
                          action="{{ route('category.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                    
                        @csrf
                    
                        <div class="card-body">
                    
                            <div id="message"></div>
                    
                            <div class="form-group">
                                <label for="name">Name</label>
                    
                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control"
                                       required>
                            </div>
                    
                            <div class="form-group">
                                <label for="slug">Slug</label>
                    
                                <input type="text"
                                       name="slug"
                                       id="slug"
                                       class="form-control"
                                       placeholder="Slug will be generated automatically"
                                       required readonly>
                            </div>
                    
                            <div class="form-group">
                                <label for="icon">Icon</label>
                    
                                <input type="text"
                                       name="icon"
                                       id="icon"
                                       class="form-control"
                                       required>
                            </div>
                    
                            <!--<div class="form-group">-->
                            <!--    <label for="image">Category Image</label>-->
                    
                            <!--    <div class="custom-file">-->
                            <!--        <input type="file"-->
                            <!--               name="image"-->
                            <!--               id="image"-->
                            <!--               class="custom-file-input"-->
                            <!--               accept=".png,.jpg,.jpeg"-->
                            <!--               >-->
                    
                            <!--        <label class="custom-file-label" for="image">-->
                            <!--            Choose file-->
                            <!--        </label>-->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                    
                        <div class="card-footer">
                    
                            <button type="submit"
                                    class="btn btn-primary"
                                    id="saveCategory">
                                <i class="fas fa-save"></i>
                                Add Category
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

    console.log('Category JS loaded');

    const form = document.getElementById('categoryForm');
    const button = document.getElementById('saveCategory');
    const message = document.getElementById('message');

    if (!form) {
        console.log('categoryForm not found');
        return;
    }

    form.addEventListener('submit', function (e) {

        e.preventDefault();

        console.log('FORM SUBMIT CAUGHT');

        message.innerHTML = '';

        button.disabled = true;
        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Saving...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })

        .then(async function (response) {

            const data = await response.json();

            if (!response.ok) {
                throw {
                    status: response.status,
                    data: data
                };
            }

            return data;
        })

        .then(function (data) {

            console.log('SERVER RESPONSE:', data);
        
            if (data.status === true) {
        
                 Swal.fire({
                    icon: 'success',
                    title: 'Added Successfully!',
                    text: data.message,
                    confirmButtonText: 'OK'
                }).then(function (result) {
                
                    if (result.isConfirmed) {
                        window.location.reload();
                    }
                
                });
        
                form.reset();
        
                const fileLabel =
                    document.querySelector('.custom-file-label');
        
                if (fileLabel) {
                    fileLabel.textContent = 'Choose file';
                }
            }
        
        })

        .catch(function (error) {

            console.log('ERROR:', error);

            if (error.status === 422 && error.data.errors) {

                let html = '';

                Object.values(error.data.errors).forEach(function (errors) {

                    errors.forEach(function (errorMessage) {
                        html += `<div>${errorMessage}</div>`;
                    });

                });

                message.innerHTML = `
                    <div class="alert alert-danger">
                        ${html}
                    </div>
                `;

            } else {

                let errorMessage = 'Something went wrong.';

                if (error.data && error.data.message) {
                    errorMessage = error.data.message;
                }

                message.innerHTML = `
                    <div class="alert alert-danger">
                        ${errorMessage}
                    </div>
                `;
            }

        })

        .finally(function () {

            button.disabled = false;

            button.innerHTML =
                '<i class="fas fa-save"></i> Add Category';

        });

    });


    document.getElementById('image').addEventListener('change', function () {

        const fileName = this.files.length
            ? this.files[0].name
            : 'Choose file';

        this.nextElementSibling.textContent = fileName;

    });

});

document.addEventListener('DOMContentLoaded', function () {

    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    if (!nameInput || !slugInput) {
        return;
    }

    nameInput.addEventListener('input', function () {

        let slug = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        slugInput.value = slug;
    });

});
</script>
@endsection