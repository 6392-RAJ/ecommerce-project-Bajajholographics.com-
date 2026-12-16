@extends('admin.layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>Edit Product</h1>
            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ route('product.index') }}">
                            Product
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Edit Product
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

                        <h3 class="card-title">
                            Edit Product
                        </h3>

                    </div>


                    <form id="productEditForm"
                        action="{{ route('product.update', $product->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="card-body">

                            <div class="form-group">

                                <label for="category_id">Category</label>

                                <select name="category_id"
                                    id="category_id"
                                    class="form-control"
                                    required>

                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">

                                <label for="sub_category_id">
                                    Sub Category
                                </label>

                                <select name="sub_category_id"
                                    id="sub_category_id"
                                    class="form-control"
                                    required>

                                    <option value="">
                                        Select Sub Category
                                    </option>

                                    @foreach($subCategories as $subCategory)

                                        <option
                                            value="{{ $subCategory->id }}"
                                            {{ $product->sub_category_id == $subCategory->id ? 'selected' : '' }}
                                        >

                                            {{ $subCategory->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>
                            
                            <div class="form-group">

                                <label for="sub_sub_category_id">
                                    Sub Sub Category
                                </label>
                            
                                <select name="sub_sub_category_id"
                                        id="sub_sub_category_id"
                                        class="form-control"
                                        required>
                            
                                    <option value="">
                                        Select Sub Sub Category
                                    </option>
                            
                                    @foreach($subSubCategories as $subSubCategory)
                            
                                        <option value="{{ $subSubCategory->id }}"
                                            {{ $product->sub_sub_category_id == $subSubCategory->id ? 'selected' : '' }}>
                            
                                            {{ $subSubCategory->name }}
                            
                                        </option>
                            
                                    @endforeach
                            
                                </select>
                            
                                <span class="text-danger error-sub_sub_category_id"></span>
                            
                            </div>

                            <div class="form-group">

                                <label for="name">
                                    Product Name
                                </label>

                                <input type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    value="{{ $product->name }}"
                                    required>

                            </div>


                            <div class="form-group">

                                <label for="slug">
                                    Slug
                                </label>

                                <input
                                    type="text"
                                    name="slug"
                                    id="slug"
                                    class="form-control"
                                    value="{{ $product->slug }}"
                                    required
                                    readonly
                                >

                            </div>

                            <div class="form-group">

                                <label for="description">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    class="form-control"
                                    rows="5"
                                    required
                                >{{ $product->description }}</textarea>

                            </div>
                            
                            <div class="row">

                                <!-- Price -->
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Price</label>
                                        <input type="text" name="price"
                                            placeholder="Enter price"
                                            class="form-control"
                                            value="{{ $product->price }}">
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
                                            class="form-control"  value="{{ $product->quantity }}">
                                    </div>
                                </div>
                                
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                            
                                    <label for="slab_id">
                                        GST Slab
                                        <span class="text-danger">*</span>
                                    </label>
                            
                                    <select name="slab_id" id="slab_id"
                                        class="form-control">
                                        <option value="">
                                            Select GST Tax Rate Slab
                                        </option>
                            
                                        @foreach($gst_tax as $tax)
                                            <option
                                                value="{{ $tax->id }}"
                                                {{ $product->slab_id == $tax->id ? 'selected' : '' }}
                                            >
                                                {{ $tax->name }}
                                                (CGST {{ $tax->cgst }}% +
                                                 SGST {{ $tax->sgst }}% +
                                                 IGST {{ $tax->igst }}%)
                                            </option>
                                        @endforeach
                            
                                    </select>
                            
                                    <span class="text-danger error-slab_id"></span>
                            
                                </div>
                            </div>
                            
                            </div>

                          <div class="form-group">

                            <label>
                                Current Product Images
                            </label>
                        
                           <div class="d-flex flex-wrap mt-2" style="gap: 15px;">

    @php
        $imageFields = [
            'image'  => 'Main Image',
            'image2' => 'Image 2',
            'image3' => 'Image 3',
            'image4' => 'Image 4',
            'image5' => 'Image 5',
            'image6' => 'Image 6',
        ];
    @endphp

    @foreach($imageFields as $field => $label)
        @if(!empty($product->$field))
            <div class="text-center position-relative js-image-wrap"
                 data-field="{{ $field }}"
                 style="width:130px;">

                <button type="button"
                        class="btn btn-danger btn-sm position-absolute js-remove-image"
                        title="Remove image"
                        style="top:-8px; right:-8px; width:26px; height:26px; border-radius:50%; padding:0; line-height:24px; z-index:2;">
                    &times;
                </button>

                <img src="{{ env('FRONTEND_URL') }}/products/{{ $product->$field }}"
                     width="120"
                     height="120"
                     style="object-fit:cover; border:{{ $field === 'image' ? '2px solid #dc3545' : '1px solid #ddd' }}; border-radius:8px; padding:3px; background:#fff;"
                     alt="{{ $product->name }}">

                <small class="d-block mt-1 {{ $field === 'image' ? 'text-danger font-weight-bold' : 'text-muted' }}">
                    {{ $label }}
                </small>
            </div>
        @endif
    @endforeach

    @if(empty($product->image) && empty($product->image2) && empty($product->image3) &&
        empty($product->image4) && empty($product->image5) && empty($product->image6))
        <div class="text-muted">No Image Available</div>
    @endif

</div>
                        
                        </div>
                        
                    
                        <div class="form-group">
                        
                            <label>
                                Change Product Images
                            </label>
                        
                        
                            <!-- IMAGE 1 -->
                        
                            <div class="mb-3">
                        
                                <label class="font-weight-normal">
                                    Main Image
                                </label>
                        
                                <div class="custom-file">
                        
                                    <input
                                        type="file"
                                        name="image"
                                        id="image"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg"
                                    >
                        
                                    <label
                                        class="custom-file-label"
                                        for="image"
                                    >
                                        Choose main image
                                    </label>
                        
                                </div>
                        
                            </div>
                        
                        
                            <!-- IMAGE 2 -->
                        
                            <div class="mb-3">
                        
                                <label class="font-weight-normal">
                                    Image 2
                                </label>
                        
                                <div class="custom-file">
                        
                                    <input
                                        type="file"
                                        name="image2"
                                        id="image2"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg"
                                    >
                        
                                    <label
                                        class="custom-file-label"
                                        for="image2"
                                    >
                                        Choose image 2
                                    </label>
                        
                                </div>
                        
                            </div>
                        
                        
                            <!-- IMAGE 3 -->
                        
                            <div class="mb-3">
                        
                                <label class="font-weight-normal">
                                    Image 3
                                </label>
                        
                                <div class="custom-file">
                        
                                    <input
                                        type="file"
                                        name="image3"
                                        id="image3"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg"
                                    >
                        
                                    <label
                                        class="custom-file-label"
                                        for="image3"
                                    >
                                        Choose image 3
                                    </label>
                        
                                </div>
                        
                            </div>
                        
                        
                            <!-- IMAGE 4 -->
                        
                            <div class="mb-3">
                        
                                <label class="font-weight-normal">
                                    Image 4
                                </label>
                        
                                <div class="custom-file">
                        
                                    <input
                                        type="file"
                                        name="image4"
                                        id="image4"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg"
                                    >
                        
                                    <label
                                        class="custom-file-label"
                                        for="image4"
                                    >
                                        Choose image 4
                                    </label>
                        
                                </div>
                        
                            </div>
                        
                        
                            <!-- IMAGE 5 -->
                        
                            <div class="mb-3">
                        
                                <label class="font-weight-normal">
                                    Image 5
                                </label>
                        
                                <div class="custom-file">
                        
                                    <input
                                        type="file"
                                        name="image5"
                                        id="image5"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg"
                                    >
                        
                                    <label
                                        class="custom-file-label"
                                        for="image5"
                                    >
                                        Choose image 5
                                    </label>
                        
                                </div>
                        
                            </div>
                        
                        
                            <!-- IMAGE 6 -->
                        
                            <div class="mb-3">
                        
                                <label class="font-weight-normal">
                                    Image 6
                                </label>
                        
                                <div class="custom-file">
                        
                                    <input
                                        type="file"
                                        name="image6"
                                        id="image6"
                                        class="custom-file-input"
                                        accept=".png,.jpg,.jpeg"
                                    >
                        
                                    <label
                                        class="custom-file-label"
                                        for="image6"
                                    >
                                        Choose image 6
                                    </label>
                        
                                </div>
                        
                            </div>
                        
                        
                            <small class="form-text text-danger">
                        
                                Allowed: PNG, JPG, JPEG |
                                Maximum 5 MB per image
                        
                            </small>
                        
                        
                            <span
                                class="text-danger error-image"
                            ></span>
                         
                        </div>
                       
                       <div class="form-group">
                        <label for="youtube_link">YouTube Video Link</label>
                    
                        <input type="url" name="youtube_link" id="youtube_link"
                            class="form-control" placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx"
                            value="{{ old('youtube_link', $product->youtube_link) }}">
                    
                        <small class="form-text text-muted">
                            Paste the full YouTube video URL (optional)
                        </small>
                    
                        <span class="text-danger error-youtube_link"></span>
                    
                        @if(!empty($product->youtube_link))
                            <div class="mt-2 p-2 border rounded bg-light">
                                <small class="text-muted d-block mb-1">
                                    <i class="fab fa-youtube text-danger"></i>
                                    Current video:
                                </small>
                                <a href="{{ $product->youtube_link }}" target="_blank" rel="noopener">
                                    {{ $product->youtube_link }}
                                </a>
                            </div>
                        @endif
                    </div>
                    
                    <div class="form-group">
                        <label for="pdf">Product PDF (Datasheet / Brochure)</label>
                    
                        <div class="custom-file">
                            <input type="file" name="pdf" id="pdf"
                                class="custom-file-input" accept=".pdf">
                            <label class="custom-file-label" for="pdf">Choose PDF</label>
                        </div>
                    
                        <small class="form-text text-muted">
                            PDF only | Maximum 10 MB. Leave empty to keep the current file.
                        </small>
                    
                        <span class="text-danger error-pdf"></span>
                    
                        @if(!empty($product->pdf))
                            <div class="mt-2 p-2 border rounded bg-light">
                                <small class="text-muted d-block mb-1">Current PDF:</small>
                                <a href="/test_holographic/pdf/{{ $product->pdf }}" target="_blank" rel="noopener">
                                    <i class="fas fa-file-pdf text-danger"></i>
                                    View current PDF
                                </a>
                            </div>
                        @endif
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
                        
                                <div id="specificationContainer">
                        
                                    @if(isset($specifications) && $specifications->count() > 0)
                        
                                        @foreach($specifications as $index => $specification)
                        
                                            <div class="specification-row border rounded p-3 mb-3 bg-light">
                        
                                                <div class="row align-items-end">
                    
                                                    <div class="col-md-5 mb-2">
                                                        <label class="font-weight-bold">
                                                            Variable
                                                        </label>
                        
                                                        <input type="text"
                                                               name="specifications[{{ $index }}][variable]"
                                                               class="form-control"
                                                               value="{{ $specification->variable }}"
                                                               placeholder="Example: Material"
                                                               required>
                                                    </div>
                                                    
                                                    <div class="col-md-5 mb-2">
                                                        <label class="font-weight-bold">
                                                            Value
                                                        </label>
                        
                                                        <input type="text"
                                                               name="specifications[{{ $index }}][value]"
                                                               class="form-control"
                                                               value="{{ $specification->value }}"
                                                               placeholder="Example: PET"
                                                               required>
                                                    </div>
                        
                                                    <div class="col-md-2 mb-2">
                                                        <button type="button"
                                                                class="btn btn-outline-danger removeSpecification w-100">
                                                            <i class="fas fa-trash"></i>
                                                            Remove
                                                        </button>
                                                    </div>
                        
                                                </div>
                        
                                            </div>
                        
                                        @endforeach
                        
                                    @endif
                        
                                </div>
                        
                    
                                <div class="text-center mt-3">
                        
                                    <button type="button"
                                            class="btn btn-danger"
                                            id="addSpecification">
                        
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Specification
                        
                                    </button>
                        
                                </div>
                        
                                <div class="alert alert-light border mt-3 mb-0">
                        
                                    <i class="fas fa-info-circle text-danger mr-1"></i>
                        
                                    Add technical details such as
                                    Material, Thickness, Size, Finish, Adhesive,
                                    Printing, Security Feature, etc.
                        
                                </div>
                        
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h4 class="mb-3">
                            <i class="fas fa-search mr-2"></i>
                            SEO / Meta Information
                        </h4>
                        
                        
                        <!-- Image Alt -->
                        <div class="form-group">
                        
                            <label for="image_alt">
                                Image Alt Text
                            </label>
                        
                            <input
                                type="text"
                                name="image_alt"
                                id="image_alt"
                                class="form-control"
                                value="{{ $product->image_alt ?? '' }}"
                                maxlength="255"
                                placeholder="Enter image alt text">
                        
                            <span class="text-danger error-image_alt"></span>
                        
                        </div>
                        
                        
                        <!-- Meta Title -->
                        <div class="form-group">
                        
                            <label for="meta_title">
                                Meta Title
                            </label>
                        
                            <input
                                type="text"
                                name="meta_title"
                                id="meta_title"
                                class="form-control"
                                value="{{ $product->meta_title ?? '' }}"
                                maxlength="255"
                                placeholder="Enter meta title">
                        
                            <small class="form-text text-muted">
                                Recommended around 50–60 characters.
                            </small>
                        
                            <span class="text-danger error-meta_title"></span>
                        
                        </div>
                        
                        
                        <!-- Meta Description -->
                        <div class="form-group">
                        
                            <label for="meta_description">
                                Meta Description
                            </label>
                        
                            <textarea
                                name="meta_description"
                                id="meta_description"
                                class="form-control"
                                rows="4"
                                placeholder="Enter meta description">{{ $product->meta_description ?? '' }}</textarea>
                        
                            <small class="form-text text-muted">
                                Recommended around 150–160 characters.
                            </small>
                        
                            <span class="text-danger error-meta_description"></span>
                        
                        </div>
                        
                        
                        <!-- Meta Keywords -->
                        <div class="form-group">
                        
                            <label for="meta_keywords">
                                Meta Keywords
                            </label>
                        
                            <textarea
                                name="meta_keywords"
                                id="meta_keywords"
                                class="form-control"
                                rows="3"
                                placeholder="hologram labels, security labels, holographic products">{{ $product->meta_keywords ?? '' }}</textarea>
                        
                            <small class="form-text text-muted">
                                Separate keywords with commas.
                            </small>
                        
                            <span class="text-danger error-meta_keywords"></span>
                        
                        </div>
                        
                        
                        <!-- Canonical URL -->
                        <div class="form-group">
                        
                            <label for="canonical_url">
                                Canonical URL
                            </label>
                        
                            <input
                                type="text"
                                name="canonical_url"
                                id="canonical_url"
                                class="form-control"
                                value="{{ $product->canonical_url ?? '' }}"
                                maxlength="500"
                                placeholder="https://example.com/product/product-name">
                        
                            <span class="text-danger error-canonical_url"></span>
                        
                        </div>
                        
                        
                        <!-- ========================= -->
                        <!-- OPEN GRAPH -->
                        <!-- ========================= -->
                        
                        <hr>
                        
                        <h4 class="mb-3">
                            <i class="fab fa-facebook mr-2"></i>
                            Open Graph Information
                        </h4>
                        
                        
                        <!-- OG Title -->
                        <div class="form-group">
                        
                            <label for="og_title">
                                OG Title
                            </label>
                        
                            <input
                                type="text"
                                name="og_title"
                                id="og_title"
                                class="form-control"
                                value="{{ $product->og_title ?? '' }}"
                                maxlength="255"
                                placeholder="Enter OG title">
                        
                            <span class="text-danger error-og_title"></span>
                        
                        </div>
                        
                        
                        <!-- OG Description -->
                        <div class="form-group">
                        
                            <label for="og_description">
                                OG Description
                            </label>
                        
                            <textarea
                                name="og_description"
                                id="og_description"
                                class="form-control"
                                rows="4"
                                placeholder="Enter OG description">{{ $product->og_description ?? '' }}</textarea>
                        
                            <span class="text-danger error-og_description"></span>
                        
                        </div>
                        
                        
                        <!-- Current OG Image -->
                        @if(!empty($product->og_image))
                        
                            <div class="form-group">
                        
                                <label>
                                    Current OG Image
                                </label>
                        
                                <div class="mb-2">
                        
                                    <img
                                        src="{{ env('FRONTEND_URL') }}/products/{{ $product->og_image }}"
                                        width="150"
                                        height="100"
                                        style="
                                            object-fit: cover;
                                            border: 1px solid #ddd;
                                            border-radius: 8px;
                                            padding: 3px;
                                            background: #fff;
                                        "
                                        alt="{{ $product->og_title ?? $product->name }}">
                        
                                </div>
                        
                            </div>
                        
                        @endif
                        
                        
                        <!-- Change OG Image -->
                        <div class="form-group">
                        
                            <label for="og_image">
                                Change OG Image
                            </label>
                        
                            <div class="custom-file">
                        
                                <input
                                    type="file"
                                    name="og_image"
                                    id="og_image"
                                    class="custom-file-input"
                                    accept=".png,.jpg,.jpeg,.webp">
                        
                                <label
                                    class="custom-file-label"
                                    for="og_image">
                        
                                    Choose OG image
                        
                                </label>
                        
                            </div>
                        
                            <small class="form-text text-muted">
                                PNG, JPG, JPEG, WEBP | Maximum 5 MB
                            </small>
                        
                            <span class="text-danger error-og_image"></span>
                        
                        </div>
                        
                        
                        <!-- OG Type -->
                        <div class="form-group">
                        
                            <label for="og_type">
                                OG Type
                            </label>
                        
                            <select
                                name="og_type"
                                id="og_type"
                                class="form-control">
                        
                                <option
                                    value="website"
                                    {{ ($product->og_type ?? 'website') == 'website' ? 'selected' : '' }}>
                                    website
                                </option>
                        
                                <option
                                    value="product"
                                    {{ ($product->og_type ?? '') == 'product' ? 'selected' : '' }}>
                                    product
                                </option>
                        
                                <option
                                    value="article"
                                    {{ ($product->og_type ?? '') == 'article' ? 'selected' : '' }}>
                                    article
                                </option>
                        
                            </select>
                        
                            <span class="text-danger error-og_type"></span>
                        
                        </div>
                        
                        
                        <!-- Robots -->
                        <div class="form-group">
                        
                            <label for="robots">
                                Robots
                            </label>
                        
                            <select
                                name="robots"
                                id="robots"
                                class="form-control">
                        
                                <option
                                    value="index, follow"
                                    {{ ($product->robots ?? 'index, follow') == 'index, follow' ? 'selected' : '' }}>
                                    index, follow
                                </option>
                        
                                <option
                                    value="noindex, follow"
                                    {{ ($product->robots ?? '') == 'noindex, follow' ? 'selected' : '' }}>
                                    noindex, follow
                                </option>
                        
                                <option
                                    value="index, nofollow"
                                    {{ ($product->robots ?? '') == 'index, nofollow' ? 'selected' : '' }}>
                                    index, nofollow
                                </option>
                        
                                <option
                                    value="noindex, nofollow"
                                    {{ ($product->robots ?? '') == 'noindex, nofollow' ? 'selected' : '' }}>
                                    noindex, nofollow
                                </option>
                        
                            </select>
                        
                            <span class="text-danger error-robots"></span>
                        
                        </div>

                        <div class="form-group">

                            <label for="status">
                                Status
                                <span class="text-danger">*</span>
                            </label>
                        
                            <select
                                name="status"
                                id="status"
                                class="form-control"
                                required>
                        
                                <option value="1"
                                    {{ $product->status == 1 ? 'selected' : '' }}>
                                    Active
                                </option>
                        
                                <option value="0"
                                    {{ $product->status == 0 ? 'selected' : '' }}>
                                    Inactive
                                </option>
                        
                            </select>
                        
                            <span class="text-danger error-status"></span>
                        
                        </div>


                        </div>


                        <div class="card-footer">

                            <button type="submit"
                                class="btn btn-primary"
                                id="updateProduct">
                                <i class="fas fa-save"></i>Update Product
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

    const form = document.getElementById('productEditForm');
    const button = document.getElementById('updateProduct');
    const category = document.getElementById('category_id');
    const subCategory = document.getElementById('sub_category_id');
    const subSubCategory = document.getElementById('sub_sub_category_id');

    // Browser ki native validation band, hum khud check karenge
    form.setAttribute('novalidate', 'novalidate');

    function showMessage(icon, title, text) {
        if (typeof Swal !== 'undefined') {
            return Swal.fire({ icon: icon, title: title, text: text });
        }
        alert(title + '\n' + text);
    }

    function fillSelect(select, items, placeholder, selectedId = null) {
        select.innerHTML = '<option value="">' + placeholder + '</option>';
        (items || []).forEach(function (item) {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            if (selectedId && String(item.id) === String(selectedId)) {
                option.selected = true;
            }
            select.appendChild(option);
        });
    }

    function loadSubCategories(categoryId, selectedId = null) {
        subCategory.disabled = true;
        if (!categoryId) {
            fillSelect(subCategory, [], 'Select Category First');
            fillSelect(subSubCategory, [], 'Select Sub Sub Category');
            return;
        }
        fillSelect(subCategory, [], 'Loading...');
        fillSelect(subSubCategory, [], 'Select Sub Sub Category');

        fetch("{{ url('/product/subcategories') }}/" + categoryId)
            .then(r => r.json())
            .then(data => {
                fillSelect(subCategory, data.data, 'Select Sub Category', selectedId);
                subCategory.disabled = false;
            })
            .catch(err => {
                console.error(err);
                fillSelect(subCategory, [], 'Unable to load Sub Categories');
                subCategory.disabled = false;
            });
    }

    function loadSubSubCategories(subCategoryId, selectedId = null) {
        if (!subCategoryId) {
            fillSelect(subSubCategory, [], 'Select Sub Sub Category');
            return;
        }
        fetch("{{ url('/product/subsubcategories') }}/" + subCategoryId)
            .then(r => r.json())
            .then(data => {
                fillSelect(subSubCategory, data.data, 'Select Sub Sub Category', selectedId);
            })
            .catch(err => {
                console.error(err);
                fillSelect(subSubCategory, [], 'Unable to load Sub Sub Categories');
            });
    }

    category.addEventListener('change', function () {
        loadSubCategories(this.value);
    });

    subCategory.addEventListener('change', function () {
        loadSubSubCategories(this.value);
    });

    // Image file name label update (sab custom file inputs ke liye)
    document.querySelectorAll('.custom-file-input').forEach(function (input) {
        input.addEventListener('change', function () {
            const label = this.nextElementSibling;
            if (this.files.length > 0 && label) {
                label.textContent = this.files[0].name;
            }
        });
    });

    // Submit handler
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Required fields check
        for (const field of form.querySelectorAll('[required]')) {
            if (!field.value || !field.value.trim()) {
                const group = field.closest('.form-group, .col-md-5, .col-md-4');
                const label = group ? group.querySelector('label') : null;
                const name = label ? label.innerText.trim() : field.name;
                showMessage('warning', 'Required Field', name + ' bharein.');
                field.focus();
                return;
            }
        }

        const formData = new FormData(form);
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async function (response) {
            const text = await response.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (err) {
                console.error('Server response:', text);
                throw { status: response.status, data: { message: 'Server error (' + response.status + ').' } };
            }
            if (!response.ok) {
                throw { status: response.status, data: data };
            }
            return data;
        })
        .then(function (data) {
            if (data.status === true) {
                showMessage('success', 'Updated Successfully!', data.message);
                setTimeout(function () {
                    window.location.href = "{{ route('product.index') }}";
                }, 1500);
            } else {
                showMessage('error', 'Update Failed', data.message || 'Unable to update product.');
            }
        })
        .catch(function (error) {
            console.error('Update Error:', error);
            if (error.status === 422 && error.data && error.data.errors) {
                const messages = Object.values(error.data.errors).flat().join('\n');
                showMessage('error', 'Validation Error', messages);
                return;
            }
            showMessage('error', 'Error',
                (error.data && error.data.message) || 'Unable to update product.');
        })
        .finally(function () {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-save"></i> Update Product';
        });
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('specificationContainer');
    const addButton = document.getElementById('addSpecification');

    if (!container || !addButton) {
        return;
    }

    let specificationIndex = {{ isset($specifications) ? $specifications->count() : 0 }};


    addButton.addEventListener('click', function () {

        const row = document.createElement('div');

        row.className =
            'specification-row border rounded p-3 mb-3 bg-light';

        row.innerHTML = `
            <div class="row align-items-end">

                <div class="col-md-5 mb-2">

                    <label class="font-weight-bold">
                        Variable
                    </label>

                    <input type="text"
                           name="specifications[${specificationIndex}][variable]"
                           class="form-control"
                           placeholder="Example: Material"
                           required>

                </div>


                <div class="col-md-5 mb-2">

                    <label class="font-weight-bold">
                        Value
                    </label>

                    <input type="text"
                           name="specifications[${specificationIndex}][value]"
                           class="form-control"
                           placeholder="Example: PET"
                           required>

                </div>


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

        const removeButton =
            event.target.closest('.removeSpecification');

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
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('productEditForm');
    const container = document.getElementById('currentImages');

    if (!form) {
        console.error('Form #productEditForm not found');
        return;
    }

    // Event delegation: X button ke liye click har waqt pakda jayega
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-remove-image');
        if (!btn) return;

        e.preventDefault();

        const wrap = btn.closest('.js-image-wrap');
        if (!wrap) return;

        const field = wrap.dataset.field;

        // Hidden input add karo (duplicate nahi banega)
        const exists = form.querySelector(
            'input[name="remove_images[]"][value="' + field + '"]'
        );
        if (!exists) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'remove_images[]';
            hidden.value = field;
            form.appendChild(hidden);
        }

        // Preview se image hata do
        wrap.remove();

        // Message
        const msg = 'Image removed. Click "Update Product" to save changes.';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: msg,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        } else {
            alert(msg);
        }

        // Agar koi image nahi bachi to "No Image Available" dikhao
        if (container && document.querySelectorAll('.js-image-wrap').length === 0) {
            if (!container.querySelector('.js-no-image')) {
                const noImg = document.createElement('div');
                noImg.className = 'text-muted js-no-image';
                noImg.textContent = 'No Image Available';
                container.appendChild(noImg);
            }
        }
    });

});
</script>
@endsection