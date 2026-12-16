<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!--<a href="#" class="brand-link">-->
    <!--  <img src="{{asset('adminlte/dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">-->
    <!--  <span class="brand-text font-weight-light">Admin</span>-->
    <!--</a>-->

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img
                    src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}"
                    class="img-circle elevation-2"
                    alt="User Image">
            </div>
        
            <div class="info">
                <a href="{{ route('dashboard') }}" class="d-block">
                    {{ auth()->user()->name ?? auth()->user()->email }}
                </a>
            </div>
        </div>

      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

    @php
        $currentAdmin = auth('admin')->user();
    
        $isSuperAdmin = $currentAdmin
            && $currentAdmin->hasRole('super_admin');
    @endphp

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
          
            @php
                $isSuperAdmin = auth('admin')->check()
                    && auth('admin')->user()->hasRole('super_admin');
            @endphp
            @if($isSuperAdmin)
                @php
                    $companyProfileActive = request()->routeIs('admin.company-profile*');
                @endphp
              
                <li class="nav-item">
                    <a href="{{ route('admin.company-profile') }}"
                       class="nav-link {{ $companyProfileActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Company Profile</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.management.index') }}"
                       class="nav-link {{ request()->routeIs('admin.management.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>Admin Management</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}"
                       class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>User List</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.enquiries.index') }}"
                       class="nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope-open-text"></i>
                        <p>Enquiries List</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.contacts.index') }}"
                       class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope-open-text"></i>
                        <p>Contact List</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.quotations.index') }}"
                       class="nav-link {{ request()->routeIs('admin.quotations.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope-open-text"></i>
                        <p>Quotation</p>
                    </a>
                </li>
            @endif
            
        @php
        $canViewCategory = $currentAdmin->hasPermission('category.view');
        $canViewSubCategory = $currentAdmin->hasPermission('subcategory.view');
        $canViewSubSubCategory = $currentAdmin->hasPermission('subsub_category.view');
            $masterActive =
                request()->routeIs('category.*') ||
                request()->routeIs('subcategory.*') ||
                request()->routeIs('product.*') ||
                request()->routeIs('subsub_category.*') ||
                request()->routeIs('slab.*');
        
            $showMaster = $canViewCategory
                || $canViewSubCategory
                || $canViewSubSubCategory
                || $currentAdmin->hasPermission('product.view')
                || $currentAdmin->hasPermission('slab.view');
        @endphp
        
        @if($showMaster)
        <li class="nav-item {{ $masterActive ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ $masterActive ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                    Master
                    <i class="fas fa-angle-left right"></i>
                </p>
            </a>
        
            <ul class="nav nav-treeview">
                @if($canViewCategory)
                <li class="nav-item">
                    <a href="{{ route('category.index') }}"
                       class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Category</p>
                    </a>
                </li>
                @endif
        
                @if($canViewSubCategory)
                <li class="nav-item">
                    <a href="{{ route('subcategory.index') }}"
                       class="nav-link {{ request()->routeIs('subcategory.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Sub Category</p>
                    </a>
                </li>
                @endif
        
                @if($canViewSubSubCategory)
                <li class="nav-item">
                    <a href="{{ route('subsub_category.index') }}"
                       class="nav-link {{ request()->routeIs('subsub_category.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Sub Sub Category</p>
                    </a>
                </li>
                @endif
        
                @if($currentAdmin->hasPermission('product.view'))
                <li class="nav-item">
                    <a href="{{ route('product.index') }}"
                       class="nav-link {{ request()->routeIs('product.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Product</p>
                    </a>
                </li>
                @endif
        
                @if($currentAdmin->hasPermission('slab.view'))
                <li class="nav-item">
                    <a href="{{ route('slab.index') }}"
                       class="nav-link {{ request()->routeIs('slab.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Tax Slab Master</p>
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        
        @php
            $currentAdmin = auth('admin')->user();
        
            $homeActive = request()->routeIs('home-banner.*','infrastructure.*',
                'certification.membership.*');
        
            $showHome =
                $currentAdmin?->hasPermission('home-banner.view') ||
                $currentAdmin?->hasPermission('infrastructure.view') ||
                $currentAdmin?->hasPermission('certification.membership.view');
        @endphp
        
        @if($showHome)
            <li class="nav-item {{ $homeActive ? 'menu-open' : '' }}">
        
                <a href="#"
                   class="nav-link {{ $homeActive ? 'active' : '' }}">
                    <i class="nav-icon fas fa-home"></i>
                    <p>Home <i class="fas fa-angle-left right"></i></p>
                </a>
        
                <ul class="nav nav-treeview">
        
                    @if($currentAdmin?->hasPermission('home-banner.view'))
                        <li class="nav-item">
                            <a href="{{ route('home-banner.index') }}"
                               class="nav-link {{ request()->routeIs('home-banner.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Top Slider</p>
                            </a>
                        </li>
                    @endif
        
                    @if($currentAdmin?->hasPermission('infrastructure.view'))
                        <li class="nav-item">
                            <a href="{{ route('infrastructure.index') }}"
                               class="nav-link {{ request()->routeIs('infrastructure.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Infrastructure Slider</p>
                            </a>
                        </li>
                    @endif
        
                    @if($currentAdmin?->hasPermission('certification.membership.view'))
                        <li class="nav-item">
                            <a href="{{ route('certification.membership.index') }}"
                               class="nav-link {{ request()->routeIs('certification.membership.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Certificate & Membership</p>
                            </a>
                        </li>
                    @endif
        
                </ul>
            </li>
        @endif
          
        @php
            $currentAdmin = auth('admin')->user();
        
            $solutionsActive = request()->routeIs('solutions.*');
        
            $showSolutions =
                $currentAdmin?->hasPermission('solutions.view') ||
                $currentAdmin?->hasPermission('solutions.banners.view') ||
                $currentAdmin?->hasPermission('solutions.hologram-products.view') ||
                $currentAdmin?->hasPermission('solutions.products.view');
        @endphp
        
        @if($showSolutions)
            <li class="nav-item {{ $solutionsActive ? 'menu-open' : '' }}">
        
                <a href="#"
                   class="nav-link {{ $solutionsActive ? 'active' : '' }}">
                    <i class="nav-icon fas fa-layer-group"></i>
                    <p>
                        Solutions
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
        
                <ul class="nav nav-treeview">
        
                    @if($currentAdmin?->hasPermission('solutions.view'))
                        <li class="nav-item">
                            <a href="{{ route('solutions.index') }}"
                               class="nav-link {{ request()->routeIs('solutions.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Solutions</p>
                            </a>
                        </li>
                    @endif
        
                    @if($currentAdmin?->hasPermission('solutions.banners.view'))
                        <li class="nav-item">
                            <a href="{{ route('solutions.banners') }}"
                               class="nav-link {{ request()->routeIs('solutions.banners*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Banner</p>
                            </a>
                        </li>
                    @endif
        
                    @if($currentAdmin?->hasPermission('solutions.hologram-products.view'))
                        <li class="nav-item">
                            <a href="{{ route('solutions.hologram-products') }}"
                               class="nav-link {{ request()->routeIs('solutions.hologram-products*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>After Slider</p>
                            </a>
                        </li>
                    @endif

                    @if($currentAdmin?->hasPermission('solutions.products.view'))
                        <li class="nav-item">
                            <a href="{{ route('solutions.products') }}"
                               class="nav-link {{ request()->routeIs('solutions.products*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Products</p>
                            </a>
                        </li>
                    @endif
        
                </ul>
            </li>
        @endif
      
        @php
            $currentAdmin = auth('admin')->user();
        
            $IndustryActive = request()->routeIs('industries.*', 'industry.*');
        
            $showIndustry =
                $currentAdmin?->hasPermission('industries.view') ||
                $currentAdmin?->hasPermission('industry.banner.view') ||
                $currentAdmin?->hasPermission('industry.content.view') ||
                $currentAdmin?->hasPermission('industry.success.view') ||
                $currentAdmin?->hasPermission('industry.offering.view');
        @endphp
        
        @if($showIndustry)
            <li class="nav-item {{ $IndustryActive ? 'menu-open' : '' }}">
                <a href="#"
                   class="nav-link {{ $IndustryActive ? 'active' : '' }}">
                    <i class="nav-icon fas fa-columns"></i>
                    <p>Industry <i class="fas fa-angle-left right"></i></p>
                </a>
        
                <ul class="nav nav-treeview">
        
                    @if($currentAdmin?->hasPermission('industries.view'))
                        <li class="nav-item">
                            <a href="{{ route('industries.index') }}"
                               class="nav-link {{ request()->routeIs('industries.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Type Industry</p>
                            </a>
                        </li>
                    @endif
    
                    @if($currentAdmin?->hasPermission('industry.banner.view'))
                        <li class="nav-item">
                            <a href="{{ route('industry.banner.index') }}"
                               class="nav-link {{ request()->routeIs('industry.banner.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Banner</p>
                            </a>
                        </li>
                    @endif

                    @if($currentAdmin?->hasPermission('industry.content.view'))
                        <li class="nav-item">
                            <a href="{{ route('industry.content.index') }}"
                               class="nav-link {{ request()->routeIs('industry.content.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>After Slider</p>
                            </a>
                        </li>
                    @endif
        
                    @if($currentAdmin?->hasPermission('industry.success.view'))
                        <li class="nav-item">
                            <a href="{{ route('industry.success.index') }}"
                               class="nav-link {{ request()->routeIs('industry.success.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Success Story</p>
                            </a>
                        </li>
                    @endif
        
                    @if($currentAdmin?->hasPermission('industry.offering.view'))
                        <li class="nav-item">
                            <a href="{{ route('industry.offering.index') }}"
                               class="nav-link {{ request()->routeIs('industry.offering.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Industry Products <span style="margin-left:40px;">& Solutions</span></p>
                            </a>
                        </li>
                    @endif
        
                </ul>
            </li>
        @endif
         
        @if(auth('admin')->user()?->hasPermission('orders.view'))
        @php
            $OrdersActive = request()->routeIs('admin.orders.*');
        @endphp
        
        <li class="nav-item {{ $OrdersActive ? 'menu-open' : '' }}">
            <a href="{{ route('admin.orders.index') }}"
               class="nav-link {{ $OrdersActive ? 'active' : '' }}">
                <i class="nav-icon fas fa-shopping-cart"></i>
                <p>Orders</p>
            </a>
        </li>
        @endif
        
        
        {{-- Transactions: Individual View Permission --}}
    @if(auth('admin')->user()?->hasPermission('transactions.view'))
    
        @php
            $Transaction = request()->routeIs('transactions.index*');
        @endphp
    
        <li class="nav-item {{ $Transaction ? 'menu-open' : '' }}">
            <a href="{{ route('transactions.index') }}"
               class="nav-link {{ request()->routeIs('transactions.index') ? 'active' : '' }}">
                <i class="nav-icon fas fa-money-bill-wave"></i>
                <p>Transactions</p>
            </a>
        </li>
    
    @endif
    
    
    {{-- Overview Transactions: Individual View Permission --}}
    @if(auth('admin')->user()?->hasPermission('payment-analytics.view'))
    
        <li class="nav-item">
            <a href="{{ route('admin.payment-analytics') }}"
               class="nav-link {{ request()->routeIs('admin.payment-analytics') ? 'active' : '' }}">
                <i class="nav-icon fas fa-money-bill-wave"></i>
                <p>Overview Transactions</p>
            </a>
        </li>
    
    @endif
        
          
          
          
        </ul>
      </nav>
    </div>
  </aside>