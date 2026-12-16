@extends('admin.layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>Add Products</h1>
            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ route('product.index') }}">
                            Product
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Add Product
                    </li>

                </ol>

            </div>

        </div>

    </div>

</section>


<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-10">

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Add Product</h3>
                    </div>
                    
                    <form id="productForm" action="{{ route('product.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">

                            <div class="form-group">

                                <label for="category_id">Category</label>

                                <select name="category_id" id="category_id"
                                    class="form-control" required>
    
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span
                                    class="text-danger error-category_id"
                                ></span>

                            </div>

                            <div class="form-group">

                                <label for="sub_category_id"> Sub Category
                                </label>

                                <select name="sub_category_id" id="sub_category_id" class="form-control"
                                    disabled required>

                                    <option value=""> Select Category First
                                    </option>

                                </select>

                                <span class="text-danger error-sub_category_id"
                                ></span>

                            </div>
                            
                            <div class="form-group">

                                <label for="sub_sub_category_id">
                                    Sub Sub Category
                                </label>
                            
                                <select name="sub_sub_category_id"
                                        id="sub_sub_category_id"
                                        class="form-control"
                                        disabled
                                        required>
                            
                                    <option value="">
                                        Select Sub Category First
                                    </option>
                            
                                </select>
                            
                                <span class="text-danger error-sub_sub_category_id"></span>
                            
                            </div>


                            <div class="form-group">

                                <label for="name"> Product Name </label>
    
                                <input type="text" name="name" id="name"
                                    class="form-control" placeholder="Enter product name" required>

                                <span class="text-danger error-name"
                                ></span>

                            </div>

                            <div class="form-group">

                                <label for="slug"> Slug </label>

                                <input type="text" name="slug" id="slug"
                                    class="form-control"
                                      placeholder="Slug will be generated automatically" required readonly>

                                <span class="text-danger error-slug"
                                ></span>

                            </div>


                            <div class="form-group">

                                <label for="description"> Description </label>

                                <textarea name="description" id="description"
                                    class="form-control" rows="5"
                                    placeholder="Enter product description"
                                    required ></textarea>

                                <span class="text-danger error-description"
                                ></span>

                            </div>
                            
                            <div class="row">

                                <!-- Price -->
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Price</label>
                                        <input 
                                            type="text"
                                            name="price"
                                            id="price"
                                            placeholder="Enter price"
                                            class="form-control"
                                        >
                                    </div>
                                </div>
                            
                                <!-- Quantity -->
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Quantity</label>
                                        <input type="number"
                                            name="quantity"
                                            maxlength="10"
                                            placeholder="Enter quantity"
                                            class="form-control">
                                    </div>
                                </div>
                                
                                 <div class="col-md-4">
                                    <div class="form-group mb-3">
                            
                                        <label for="slab_id">GST Slab
                                            <span class="text-danger">*</span>
                                        </label>
                            
                                        <select name="slab_id" id="slab_id"
                                            class="form-control">
                            
                                            <option value="">
                                                Select GST Slab
                                            </option>
                            
                                            @foreach($slabs as $slab)
                            
                                                <option value="{{ $slab->id }}">
                                                    {{ $slab->name }}
                                                    - CGST {{ number_format($slab->cgst, 2) }}%
                                                    - SGST {{ number_format($slab->sgst, 2) }}%
                                                    - IGST {{ number_format($slab->igst, 2) }}%
                                                </option>
                            
                                            @endforeach
                            
                                        </select>
                            
                                        <span class="text-danger error-slab_id"></span>
                            
                                    </div>
                                </div>
                            
                            </div>
                            
                            <div class="form-group">
                            
                                <label> Product Images </label>
                            
                                <div class="row">
                            
                                    <div class="col-md-6 mb-3">
                            
                                        <label for="image">
                                            Main Product Image
                                            <span class="text-danger">*</span>
                                        </label>
                            
                                        <div class="custom-file">
                            
                                            <input type="file"
                                                name="image"
                                                id="image"
                                                class="custom-file-input product-image" accept=".png,.jpg,.jpeg"
                                                required >
                            
                                            <label
                                                class="custom-file-label"
                                                for="image" >
                                                Choose main image
                                            </label>
                            
                                        </div>
                            
                                        <small class="form-text text-muted">
                                            PNG, JPG, JPEG | Maximum 5 MB
                                        </small>
                            
                                        <span class="text-danger error-image"></span>
                            
                                    </div>
                            
                            
                                    <div class="col-md-6 mb-3">
                            
                                        <label for="image2">
                                            Product Image 2
                                        </label>
                            
                                        <div class="custom-file">
                            
                                            <input type="file" name="image2"
                                                id="image2"
                                                class="custom-file-input product-image" accept=".png,.jpg,.jpeg" >
                            
                                            <label class="custom-file-label"
                                                for="image2" >
                                                Choose image 2
                                            </label>
                            
                                        </div>
                            
                                        <small class="form-text text-muted">
                                            Optional | Maximum 5 MB
                                        </small>
                            
                                        <span class="text-danger error-image2"></span>
                            
                                    </div>
                            
                            
                                    <div class="col-md-6 mb-3">
                            
                                        <label for="image3">
                                            Product Image 3
                                        </label>
                            
                                        <div class="custom-file">
                            
                                            <input type="file" name="image3"
                                                id="image3"
                                                class="custom-file-input product-image" accept=".png,.jpg,.jpeg">
                            
                                            <label class="custom-file-label"
                                                for="image3" >
                                                Choose image 3
                                            </label>
                            
                                        </div>
                            
                                        <small class="form-text text-muted">
                                            Optional | Maximum 5 MB
                                        </small>
                            
                                    </div>
                            
                                    <div class="col-md-6 mb-3">
                            
                                        <label for="image4">
                                            Product Image 4
                                        </label>
                            
                                        <div class="custom-file">
                            
                                            <input type="file"
                                                name="image4"
                                                id="image4"
                                                class="custom-file-input product-image" accept=".png,.jpg,.jpeg" >
                            
                                            <label  class="custom-file-label"
                                                for="image4" >
                                                Choose image 4
                                            </label>
                            
                                        </div>
                            
                                        <small class="form-text text-muted">
                                            Optional | Maximum 5 MB
                                        </small>
                            
                                    </div>

                            
                                    <div class="col-md-6 mb-3">
                            
                                        <label for="image5">
                                            Product Image 5
                                        </label>
                            
                                        <div class="custom-file">
                            
                                            <input type="file" name="image5"
                                                id="image5"
                                                class="custom-file-input product-image" accept=".png,.jpg,.jpeg" >
                            
                                            <label class="custom-file-label"
                                                for="image5" >
                                                Choose image 5
                                            </label>
                            
                                        </div>
                            
                                        <small class="form-text text-muted">
                                            Optional | Maximum 5 MB
                                        </small>
                            
                                    </div>
                            
                            
                                    <div class="col-md-6 mb-3">
                            
                                        <label for="image6">
                                            Product Image 6
                                        </label>
                            
                                        <div class="custom-file">
                            
                                            <input type="file" name="image6"
                                                id="image6"
                                                class="custom-file-input product-image" accept=".png,.jpg,.jpeg">
                            
                                            <label class="custom-file-label"
                                                for="image6" >
                                                Choose image 6
                                            </label>
                            
                                        </div>
                            
                                        <small class="form-text text-muted">
                                            Optional | Maximum 5 MB
                                        </small>
                            
                                    </div>
                            
                                </div>
                            
                            
                                <small class="form-text text-danger">
                                    Main image is required. You can upload up to 6 images.
                                    PNG, JPG, JPEG | Maximum 5 MB each.
                                </small>
                            
                            </div>
                            <div class="form-group">
                                <label for="youtube_link">YouTube Video Link</label>
                            
                                <input type="url" name="youtube_link" id="youtube_link"
                                    class="form-control" placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx">
                            
                                <small class="form-text text-muted">
                                    Paste the full YouTube video URL (optional)
                                </small>
                            
                                <span class="text-danger error-youtube_link"></span>
                            </div>
                            
                            <div class="form-group">
                                <label for="pdf">Product PDF (Datasheet / Brochure)</label>
                            
                                <div class="custom-file">
                                    <input type="file"
                                        name="pdf"
                                        id="pdf"
                                        class="custom-file-input"
                                        accept=".pdf,application/pdf">
                            
                                    <label class="custom-file-label" for="pdf">
                                        Choose PDF
                                    </label>
                                </div>
                            
                                <small class="form-text text-muted">
                                    PDF only | Maximum 10 MB
                                </small>
                            
                                <span class="text-danger error-pdf"></span>
                            
                                <!-- PDF Preview -->
                                <div id="pdfPreview" class="mt-3" style="display:none;">
                                    <div class="d-flex align-items-center p-3 border rounded bg-light">
                            
                                        <!-- PDF Icon -->
                                        <div class="mr-3">
                                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                        </div>
                            
                                        <!-- File Details -->
                                        <div class="flex-grow-1">
                                            <strong id="pdfName"></strong>
                                            <br>
                                            <small class="text-muted" id="pdfSize"></small>
                                        </div>
                            
                                        <!-- View Button -->
                                        <div class="mr-2">
                                            <button type="button"
                                                id="viewPdfBtn"
                                                class="btn btn-sm btn-danger">
                                                <i class="fas fa-eye"></i>
                                                View
                                            </button>
                                        </div>
                            
                                        <!-- Cross/Delete Button -->
                                        <div>
                                            <button
                                                type="button"
                                                id="removePdfBtn"
                                                class="btn btn-sm btn-outline               -danger"
                                                title="Remove PDF">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                            
                                    </div>
                                </div>
                            </div>
                         
                            <hr class="my-4">

                            <div class="card border-secondary shadow-sm">
                            
                                <div class="card-header bg-dark text-white">
                            
                                    <h5 class="mb-0">
                                        <i class="fas fa-list-ul mr-2"></i>
                                        Technical Specifications
                                    </h5>
                            
                                </div>
                            
                                <div class="card-body">
                            
                                    <div id="specificationContainer"></div>
                            
                                    <div class="text-left mt-3">
                                        <button type="button"
                                                class="btn btn-danger"
                                                id="addSpecification">
                            
                                            <i class="fas fa-plus mr-1"></i>
                                            Add Specification
                                        </button>
                                    </div>
                            
                            
                                    <div class="alert alert-light border mt-3 mb-0">
                            
                                        <i class="fas fa-info-circle text-danger mr-1"></i>
                                        Click "Add Specification" to add technical details
                                        such as Material, Thickness, Size, Finish, Adhesive,
                                        Printing, Security Feature, etc.
                                    </div>
                            
                                </div>
                            
                            </div>
                            
                            <hr>

                        <h4 class="mb-3">
                            <i class="fas fa-search mr-2"></i>
                            SEO / Meta Information
                        </h4>

                        <div class="form-group">
                            <label for="image_alt">Image Alt Text</label>
                        
                            <input type="text" name="image_alt" id="image_alt"
                                   class="form-control"
                                   placeholder="Enter image alt text">
                        
                            <span class="text-danger error-image_alt"></span>
                        </div>

                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                        
                            <input type="text" name="meta_title" id="meta_title"
                                   class="form-control" maxlength="255"
                                   placeholder="Enter meta title">
                        
                            <span class="text-danger error-meta_title"></span>
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Meta Description</label>
                        
                            <textarea name="meta_description"
                                      id="meta_description" class="form-control"
                                      rows="4" placeholder="Enter meta description"></textarea>
                        
                            <span class="text-danger error-meta_description"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords">Meta Keywords</label>
                        
                            <textarea name="meta_keywords" id="meta_keywords"
                                      class="form-control" rows="3"
                                      placeholder="hologram labels,security labels,holographic products"></textarea>
                        
                        <span class="text-danger error-meta_keywords"></span>
                        </div>

                        <div class="form-group">
                            <label for="canonical_url">Canonical URL</label>
                        
                            <input type="url" name="canonical_url"
                                   id="canonical_url" class="form-control"
                                   placeholder="https://example.com/product/product-name">
                        
                        <span class="text-danger error-canonical_url"></span>
                        </div>
                        
                        <hr>
                        
                        <h4 class="mb-3">
                            <i class="fab fa-facebook mr-2"></i>
                            Open Graph Information
                        </h4>
                        
                        <div class="form-group">
                            <label for="og_title">OG Title</label>
                        
                            <input type="text" name="og_title" id="og_title"
                                   class="form-control" maxlength="255"
                                   placeholder="Enter OG title">
                        
                            <span class="text-danger error-og_title"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="og_description">OG Description</label>
                        
                            <textarea name="og_description" id="og_description"
                                      class="form-control" rows="4"
                                      placeholder="Enter OG description"></textarea>
                        
                            <span class="text-danger error-og_description"></span>
                        </div>
                        <div class="form-group">
                            <label for="og_image">OG Image</label>
                        
                            <input type="file" name="og_image" id="og_image"
                                   class="form-control"
                                   accept=".png,.jpg,.jpeg,.webp">
                        
                            <small class="text-muted">
                                Maximum 5 MB.
                            </small>
                        
                            <span class="text-danger error-og_image"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="og_type">OG Type</label>
                        
                            <select name="og_type" id="og_type"
                                    class="form-control">
                                <option value="website">website</option>
                                <option value="product">product</option>
                                <option value="article">article</option>
                            </select>
                        
                            <span class="text-danger error-og_type"></span>
                        </div>

                        <div class="form-group">
                            <label for="robots">Robots</label>
                        
                            <select name="robots" id="robots" class="form-control">
                                <option value="index, follow">index, follow</option>
                                <option value="noindex, follow">noindex, follow</option>
                                <option value="index, nofollow">index, nofollow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                        
                            </select>
                        
                            <span class="text-danger error-robots"></span>
                        </div>
                          
                        <div class="form-group">

                            <label for="status">
                                Status
                                <span class="text-danger">*</span>
                            </label>
                        
                            <select name="status" id="status"
                                class="form-control" required>
                                <option value="1" selected> Active </option>
                                <option value="0"> Inactive </option>
                            </select>
                        
                            <span class="text-danger error-status"></span>
                        
                        </div>

                        </div>

                        <div class="card-footer">

                            <button type="submit" class="btn btn-primary"
                                id="saveProduct">
                                <i class="fas fa-save"></i>
                                Save Product
                            </button>
    
                            <a href="{{ route('product.index') }}"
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

    const category =document.getElementById('category_id');
    const subCategory =document.getElementById('sub_category_id');
    const subSubCategory = document.getElementById('sub_sub_category_id');
    
    subCategory.addEventListener('change', function () {

        const subCategoryId = this.value;
    
        subSubCategory.innerHTML =
            '<option value="">Loading...</option>';
    
        subSubCategory.disabled = true;
    
        if (!subCategoryId) {
    
            subSubCategory.innerHTML =
                '<option value="">Select Sub Category First</option>';
    
            return;
        }
    
        fetch("{{ url('/product/subsubcategories') }}/" + subCategoryId)
    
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
    
                subSubCategory.innerHTML =
                    '<option value="">Select Sub Sub Category</option>';
    
                if (data.status === true &&
                    data.data.length > 0) {
    
                    data.data.forEach(function (item) {
    
                        const option =
                            document.createElement('option');
    
                        option.value = item.id;
                        option.textContent = item.name;
    
                        subSubCategory.appendChild(option);
    
                    });
    
                    subSubCategory.disabled = false;
    
                } else {
    
                    subSubCategory.innerHTML =
                        '<option value="">No Sub Sub Category Found</option>';
    
                    subSubCategory.disabled = true;
    
                }
    
            })
    
            .catch(function (error) {
    
                console.error(error);
    
                subSubCategory.innerHTML =
                    '<option value="">Unable to load Sub Sub Categories</option>';
    
                subSubCategory.disabled = true;
    
            });
    
    });

    category.addEventListener('change', function () {
        const categoryId = this.value;
        subCategory.innerHTML ='<option value="">Loading...</option>';
        subCategory.disabled = true;


        if (!categoryId) {
            subCategory.innerHTML =
                '<option value="">Select Category First</option>';
            return;
        }


        fetch("{{ url('/product/subcategories') }}/" +categoryId)

        .then(async function (response) {
            const data =await response.json();

            if (!response.ok) {
                throw {
                    status: response.status,
                    data: data
                };
            }

            return data;

        })


        .then(function (data) {
            subCategory.innerHTML =
                '<option value="">Select Sub Category</option>';
            if (data.status === true &&
                data.data.length > 0) {

                data.data.forEach(function (item) {
                    const option =document.createElement('option');
                    option.value =item.id;
                    option.textContent =item.name;
                    subCategory.appendChild(option);

                });
                subCategory.disabled = false;

            } else {

                subCategory.innerHTML ='<option value="">No Sub Category Found</option>';
                subCategory.disabled = true;

            }

        })


        .catch(function (error) {
            console.error(error);
            subCategory.innerHTML ='<option value="">Unable to load Sub Categories</option>';
            subCategory.disabled = true;

        });

    });

    document
    .querySelectorAll('.product-image')
    .forEach(function (input) {

        input.addEventListener('change', function () {

            const label =this.nextElementSibling;
            if (this.files.length > 0) {
                label.textContent =this.files[0].name;
            } else {

                label.textContent ='Choose image';

            }

        });

    });

    const form =document.getElementById('productForm');
    const button =document.getElementById('saveProduct');

    form.addEventListener('submit', function (e) {

        e.preventDefault();


        if (!category.value) {

            Swal.fire({
                icon: 'warning',
                title: 'Category Required',
                text: 'Please select a category.'
            });

            return;
        }


        if (!subCategory.value) {

            Swal.fire({
                icon: 'warning',
                title: 'Sub Category Required',
                text: 'Please select a sub category.'
            });

            return;
        }
        
        if (!subSubCategory.value) {

            Swal.fire({
                icon: 'warning',
                title: 'Sub Sub Category Required',
                text: 'Please select a sub sub category.'
            });
        
            return;
        }

        const formData =new FormData(form);
        button.disabled = true;
        button.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Saving...';


        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {

                'X-Requested-With':
                    'XMLHttpRequest',

                'Accept':
                    'application/json'

            }

        })


        .then(async function (response) {

            const data =await response.json();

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
                    title: 'Product Added!',
                    text: data.message,
                    confirmButtonText: 'OK'

                }).then(function (result) {

                    if (result.isConfirmed) {

                        window.location.href =
                            "{{ route('product.index') }}";
                    }
                });

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text:data.message ||'Unable to add product.'

                });

            }

        })


        .catch(function (error) {

            console.error('Product Error:',error);
            if (error.status === 422 &&
                error.data &&
                error.data.errors) {
                let html = '';
                Object.values(error.data.errors
                ).forEach(function (errors) {

                    errors.forEach(function (message) {

                        html +='<div>' +message +'</div>';

                    });

                });


                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: html

                });

                return;
            }


            Swal.fire({
                icon: 'error',
                title: 'Error',
                text:
                    error.data &&
                    error.data.message
                        ? error.data.message
                        : 'Unable to add product.'

            });

        })


        .finally(function () {
            button.disabled = false;
            button.innerHTML ='<i class="fas fa-save"></i> Save Product';

        });

    });

});
document.addEventListener('DOMContentLoaded', function () {

    const nameInput =document.getElementById('name');
    const slugInput =document.getElementById('slug');

    if (!nameInput || !slugInput) {
        return;
    }


    nameInput.addEventListener('input', function () {

        let slug =
            this.value
                .toLowerCase()
                .trim()
                .replace(
                    /[^a-z0-9\s-]/g,
                    '')
                .replace(
                    /\s+/g,
                    '-')
                .replace(
                    /-+/g,
                    '-');


        slugInput.value = slug;

    });

});

</script>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const container =document.getElementById('specificationContainer');
    const addButton =document.getElementById('addSpecification');

    let specificationIndex = 0;

    addButton.addEventListener('click', function () {

    const row = document.createElement('div');

    row.className =
        'specification-row border rounded p-3 mb-3 bg-light';

    row.innerHTML = `

        <div class="row align-items-end">

            <!-- VARIABLE -->

            <div class="col-md-5 mb-2">

                <label class="font-weight-bold">
                    Variable
                </label>

                <input type="text"
                       name="specifications[${specificationIndex}][variable]"
                       class="form-control specification-variable"
                       placeholder="Example: Material"
                       required>

            </div>


            <!-- VALUE -->

            <div class="col-md-5 mb-2">

                <label class="font-weight-bold">
                    Value
                </label>

                <input type="text"
                       name="specifications[${specificationIndex}][value]"
                       class="form-control specification-value"
                       placeholder="Example: PET"
                       required>

            </div>


            <!-- REMOVE -->

            <div class="col-md-2 mb-2">

                <button type="button"
                        class="btn btn-outline-danger removeSpecification w-100">

                    <i class="fas fa-trash"></i>
                    Remove

                </button>

            </div>

        </div>

    `;

    container.appendChild(row);

    specificationIndex++;

});

    container.addEventListener('click', function (event) {

        const removeButton =event.target.closest('.removeSpecification');


        if (!removeButton) {
            return;
        }


        const row =
            removeButton.closest('.specification-row');


        if (row) {

            row.remove();

        }

    });

});

</script>
<script>
    document.getElementById('name').addEventListener('input', function (e) {
        const input = e.target;
        const cursorPos = input.selectionStart;
    
        input.value = input.value.replace(/(^|\s)\S/g, function (letter) {
            return letter.toUpperCase();
        });
    
        input.setSelectionRange(cursorPos, cursorPos);
    });

    const pdfInput = document.getElementById('pdf');
    const pdfPreview = document.getElementById('pdfPreview');
    const pdfName = document.getElementById('pdfName');
    const pdfSize = document.getElementById('pdfSize');
    const viewPdfBtn = document.getElementById('viewPdfBtn');
    const removePdfBtn = document.getElementById('removePdfBtn');
    
    let selectedPdfUrl = null;
    
    
    pdfInput.addEventListener('change', function () {
    
        const file = this.files[0];
    
        if (!file) {
            pdfPreview.style.display = 'none';
            return;
        }
    
        if (file.type !== 'application/pdf') {
    
            Swal.fire({
                icon: 'warning',
                title: 'Invalid File',
                text: 'Please select a PDF file.'
            });
    
            this.value = '';
            pdfPreview.style.display = 'none';
            return;
        }
    
        if (file.size > 10 * 1024 * 1024) {
    
            Swal.fire({
                icon: 'warning',
                title: 'File Too Large',
                text: 'PDF size must be less than 10 MB.'
            });
    
            this.value = '';
            pdfPreview.style.display = 'none';
            return;
        }
    
        pdfName.textContent = file.name;

        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        pdfSize.textContent = sizeMB + ' MB';

        if (selectedPdfUrl) {
            URL.revokeObjectURL(selectedPdfUrl);
        }
    
        selectedPdfUrl = URL.createObjectURL(file);
    
        pdfPreview.style.display = 'block';
    
        const fileLabel = document.querySelector('label[for="pdf"]');
    
        if (fileLabel) {
            fileLabel.textContent = file.name;
        }
    });

    
    viewPdfBtn.addEventListener('click', function (e) {
    
        e.preventDefault();
    
        if (selectedPdfUrl) {
            window.open(selectedPdfUrl, '_blank');
        }
    });
    
    
    removePdfBtn.addEventListener('click', function (e) {
    
        e.preventDefault();
        e.stopPropagation();
    
        pdfInput.value = '';
    
        pdfPreview.style.display = 'none';

        pdfName.textContent = '';
        pdfSize.textContent = '';

        const fileLabel = document.querySelector('label[for="pdf"]');
    
        if (fileLabel) {
            fileLabel.textContent = 'Choose PDF';
        }
    
        if (selectedPdfUrl) {
            URL.revokeObjectURL(selectedPdfUrl);
            selectedPdfUrl = null;
        }
    });
</script>

@endsection