@extends('admin.layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1>Dashboard</h1>

            </div>

        </div>

    </div>

</section>


<section class="content">

    <div class="container-fluid">

        <div class="row">


            <div class="col-lg-4 col-md-6">

                <div class="small-box bg-info">

                    <div class="inner">

                        <h3>
                            {{ $totalCategories }}
                        </h3>

                        <p>
                            Total Categories
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-layer-group"></i>

                    </div>

                    <a
                        href="{{ route('category.index') }}"
                        class="small-box-footer"
                    >

                        View Categories

                        <i class="fas fa-arrow-circle-right"></i>

                    </a>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="small-box bg-success">

                    <div class="inner">

                        <h3>
                            {{ $totalSubCategories }}
                        </h3>

                        <p>
                            Total Sub Categories
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-sitemap"></i>

                    </div>

                    <a
                        href="{{ route('subcategory.index') }}"
                        class="small-box-footer"
                    >

                        View Sub Categories

                        <i class="fas fa-arrow-circle-right"></i>

                    </a>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="small-box bg-warning">

                    <div class="inner">

                        <h3>
                            {{ $totalProducts }}
                        </h3>

                        <p>
                            Total Products
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-box"></i>

                    </div>

                    <a
                        href="{{ route('product.index') }}"
                        class="small-box-footer"
                    >

                        View Products

                        <i class="fas fa-arrow-circle-right"></i>

                    </a>

                </div>

            </div>


        </div>


        <div class="row">

            <div class="col-lg-6 col-md-6">

                <div class="small-box bg-secondary">

                    <div class="inner">

                        <h3>
                            {{ $activeProducts }}
                        </h3>

                        <p>
                            Active Products
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-check-circle"></i>

                    </div>

                    <a
                        href="{{ route('product.index') }}"
                        class="small-box-footer"
                    >

                        Manage Products

                        <i class="fas fa-arrow-circle-right"></i>

                    </a>

                </div>

            </div>


            <div class="col-lg-6 col-md-6">

                <div class="small-box bg-danger">

                    <div class="inner">

                        <h3>
                            {{ $inactiveProducts }}
                        </h3>

                        <p>
                            Inactive Products
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-times-circle"></i>

                    </div>

                    <a
                        href="{{ route('product.index') }}"
                        class="small-box-footer"
                    >

                        Manage Products

                        <i class="fas fa-arrow-circle-right"></i>

                    </a>

                </div>

            </div>


        </div>


        <div class="row">


            <div class="col-md-6">

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Category Status
                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row text-center">

                            <div class="col-6">

                                <h3 class="text-success">
                                    {{ $activeCategories }}
                                </h3>

                                <p>
                                    Active
                                </p>

                            </div>

                            <div class="col-6">

                                <h3 class="text-danger">
                                    {{ $inactiveCategories }}
                                </h3>

                                <p>
                                    Inactive
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer">

                        <a
                            href="{{ route('category.index') }}"
                            class="btn btn-primary btn-sm"
                        >

                            Check Categories

                        </a>

                    </div>

                </div>

            </div>


            <div class="col-md-6">

                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            Sub Category Status
                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row text-center">

                            <div class="col-6">

                                <h3 class="text-success">
                                    {{ $activeSubCategories }}
                                </h3>

                                <p>
                                    Active
                                </p>

                            </div>

                            <div class="col-6">

                                <h3 class="text-danger">
                                    {{ $inactiveSubCategories }}
                                </h3>

                                <p>
                                    Inactive
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer">

                        <a
                            href="{{ route('subcategory.index') }}"
                            class="btn btn-primary btn-sm"
                        >

                            Check Sub Categories

                        </a>

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>

@endsection