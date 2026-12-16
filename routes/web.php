<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\SubCategoryController;
use App\Http\Controllers\Master\SubSubCategoryController;
use App\Http\Controllers\Master\SlabController;
use App\Http\Controllers\Solutions\SolutionHologramController;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Solutions\AntiCounterController;
use App\Http\Controllers\Solutions\AntiProductController;
use App\Http\Controllers\Solutions\SolutionController;
use App\Http\Controllers\Industry\IndustryController;
use App\Http\Controllers\Industry\IndustryContentController;
use App\Http\Controllers\Industry\SuccessStoryController;
use App\Http\Controllers\Industry\IndustryBannerController;
use App\Http\Controllers\Industry\IndustryOfferingController;
use App\Http\Controllers\Solutions\SolutionProductController;
use App\Http\Controllers\Solutions\HologramProductController;
use App\Http\Controllers\Company\CertificationMembershipController;
use App\Http\Controllers\Master\OrderController;
use App\Http\Controllers\Master\CompanyProfileController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\PaymentAnalyticsController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\QuotationController;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/admin', function () {
//     return view('admin.index');
// });

Route::get('/admin', function () {

    $totalCategories = DB::table('category')->count();
    $activeCategories = DB::table('category')->where('status', 1)->count();
    $inactiveCategories = DB::table('category')->where('status', 0)->count();
    $totalSubCategories = DB::table('sub_category')->count();
    $activeSubCategories = DB::table('sub_category')
                            ->where('status', 1)->count();
    $inactiveSubCategories = DB::table('sub_category')->where('status', 0)
        ->count();
    $totalProducts = DB::table('products')->count();
    $activeProducts = DB::table('products')->where('status', 1)->count();
    $inactiveProducts = DB::table('products')->where('status', 0)->count();

    return view('admin.index', compact('totalCategories','activeCategories',
        'inactiveCategories','totalSubCategories','activeSubCategories',
        'inactiveSubCategories','totalProducts','activeProducts',
        'inactiveProducts'));})->middleware('auth:admin')->name('dashboard');

Route::middleware('auth:admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/category', [CategoryController::class, 'index'])
        ->name('category.index');
    Route::get('/category-add', [CategoryController::class, 'create'])
        ->name('category.create');
    Route::POST('/category/store', [CategoryController::class, 'store'])
        ->name('category.store');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])
        ->name('category.edit');
    Route::post('/category/{id}/update', [CategoryController::class, 'update'])
        ->name('category.update');    
    Route::delete('/admin/category/{id}',[CategoryController::class, 'destroy']
            )->name('category.destroy');
    Route::post('/category/{id}/status',[CategoryController::class,'updateStatus'])->name('category.status');
    
    // subcategory route section
    Route::get('/subcategory', [SubCategoryController::class, 'index'])
     ->name('subcategory.index');
    Route::get('/subcategory/add', [SubCategoryController::class, 'create'])
     ->name('subcategory.create');
    Route::POST('/subcategory/store', [SubCategoryController::class, 'store'])
     ->name('subcategory.store');
    Route::get('/subcategory/{id}/edit', [SubCategoryController::class, 'edit'])
        ->name('subcategory.edit');    
    Route::POST('/subcategory/{id}/update', [SubCategoryController::class, 'update'])
        ->name('subcategory.update'); 
    Route::delete('/subcategory/{id}',[SubCategoryController::class, 'destroy']
            )->name('subcategory.destroy');
    Route::post('/subcategory/{id}/status',[SubCategoryController::class, 'updateStatus'])->name('subcategory.status');
    Route::get('/subcategory/export', [SubCategoryController::class,'export'
        ])->name('subcategory.export');
    
    
    
    Route::get('/sub-sub-category', [SubSubCategoryController::class, 'index'])
        ->name('subsub_category.index');
    Route::post('/sub-sub-category/store', [SubSubCategoryController::class, 'store'])->name('subsub_category.store');
    Route::get('/sub-sub-category/{id}/edit', [SubSubCategoryController::class, 'edit'])->name('subsub_category.edit');
    Route::post('/sub-sub-category/{id}/update', [SubSubCategoryController::class, 'update'])->name('subsub_category.update');
    Route::delete('/sub-sub-category/{id}', [SubSubCategoryController::class, 'destroy'])->name('subsub_category.destroy');
    Route::post('/sub-sub-category/{id}/status', [SubSubCategoryController::class, 'updateStatus'])->name('subsub_category.status');
    Route::get('/sub-sub-category/subcategories/{category_id}',
        [SubSubCategoryController::class, 'getSubCategories']
        )->name('subsub_category.subcategories');
    Route::get('/sub-sub-category/export', [SubSubCategoryController::class,
            'export'])->name('subsub_category.export');


    // Product Route section
    Route::get('/product', [ProductController::class, 'index'])
     ->name('product.index');
    Route::get('/product/create', [ProductController::class, 'create'])
     ->name('product.create');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])
     ->name('product.edit');     
    Route::post('/product/{id}/status',[ProductController::class,'updateStatus'])->name('product.status');
    Route::get('/product/subcategories/{category_id}',
        [ProductController::class, 'getSubCategories'])
        ->name('product.subcategories');
    Route::post('/product',[ProductController::class, 'store'])
        ->name('product.store');
    // Route::get('/product/{id}/edit',[ProductController::class, 'edit'])
    //     ->name('product.edit');
    Route::post('/product/{id}/update',[ProductController::class, 'update']
        )->name('product.update');
    Route::delete('/product/{id}',[ProductController::class, 'destroy']
        )->name('product.destroy');
    Route::get('/product/subsubcategories/{sub_category_id}',
            [ProductController::class, 'getSubSubCategories']
            )->name('product.subsubcategories');
    Route::get('/product/export', [ProductController::class,
            'export'])->name('product.export');
    
    Route::patch('/admin/product/{id}/approve',[ProductController::class, 'approve'])->name('admin.product.approve');
    Route::patch('/admin/product/{id}/reject',[ProductController::class, 'reject'])->name('admin.product.reject');
        
        
        // solutions section
    Route::get('/anti/banner',[AntiCounterController::class,'index'])
            ->name('anti.banner');
    Route::post('/anti-banner/store', [AntiCounterController::class, 'store'])
                ->name('anti.banner.store');
    Route::put('/anti-banner/update/{id}', [AntiCounterController::class,                'update'])->name('anti.banner.update');
    Route::delete('/anti-banner/delete/{id}', [AntiCounterController::class,                 'destroy'])->name('anti.banner.delete');
    
            
    Route::get('/admin/anti-product',[AntiProductController::class, 'index']
                )->name('anti.product');
                
    Route::post('/admin/anti-product/store',[AntiProductController::class, 'store'])->name('anti-product.store');
    
    Route::get('/admin/anti-product/{id}',[AntiProductController::class, 'show']
            )->name('anti-product.show');
    Route::post('/admin/anti-product/{id}/update',[AntiProductController::class, 'update'])->name('anti-product.update');
    Route::post('/admin/anti-product/{id}/status',
        [AntiProductController::class, 'updateStatus'])->name('anti-product.status');
    Route::delete('/admin/anti-product/{id}',[AntiProductController::class, 'destroy'])->name('anti-product.destroy');
    
    
     Route::get('/admin/solution-hologram',[SolutionHologramController::class,         'index'])->name('solution-hologram.index');
    Route::post('/admin/solution-hologram/store',[SolutionHologramController::class, 'store'])->name('solution-hologram.store');
    Route::get('/admin/solution-hologram/{id}',[SolutionHologramController::class, 'show'])->name('solution-hologram.show');
    Route::post('/admin/solution-hologram/{id}/update',[SolutionHologramController::class, 'update'])->name('solution-hologram.update');
    Route::post('/admin/solution-hologram/{id}/status',
        [SolutionHologramController::class, 'status'])->name('solution-hologram.status');
    Route::delete('/admin/solution-hologram/{id}',
        [SolutionHologramController::class, 'destroy'])->name('solution-hologram.destroy');
        
        
    // Route::get('/admin/brand-banner',[BrandBannerController::class, 'index']
    //         )->name('brand-banner.index');
    // Route::post('/admin/brand-banner/store',[BrandBannerController::class, 'store'])->name('brand-banner.store');
    // Route::get('/admin/brand-banner/{id}',[BrandBannerController::class, 'show']    )->name('brand-banner.show');
    // Route::post('/admin/brand-banner/{id}/update',[BrandBannerController::class, 'update'])->name('brand-banner.update');
    // Route::post('/admin/brand-banner/{id}/status',[BrandBannerController::class, 'status'])->name('brand-banner.status');
    // Route::delete('/admin/brand-banner/{id}',[BrandBannerController::class, 'destroy'])->name('brand-banner.destroy');    
    
    //  Route::get('/admin/solution-authentication',[SolutionAuthenticationController::class, 'index']
    //         )->name('solution-authentication.index');
    // Route::post('/admin/solution-authentication/store',
    //     [SolutionAuthenticationController::class, 'store']
    //         )->name('solution-authentication.store');
    // Route::get('/admin/solution-authentication/{id}',
    //     [SolutionAuthenticationController::class, 'show']
    //         )->name('solution-authentication.show');
    // Route::post('/admin/solution-authentication/{id}/update',
    //     [SolutionAuthenticationController::class, 'update']
    //         )->name('solution-authentication.update');
    // Route::post('/admin/solution-authentication/{id}/status',
    //     [SolutionAuthenticationController::class, 'status']
    //         )->name('solution-authentication.status');
    // Route::delete('/admin/solution-authentication/{id}',
    //     [SolutionAuthenticationController::class, 'destroy']
    //     )->name('solution-authentication.destroy');
        
        
        
    // Route::get('/admin/product-authentication',
    //     [ProductAuthenticationBannerController::class, 'index']
    //             )->name('product-authentication.index');
    // Route::post('/admin/product-authentication/store',
    //     [ProductAuthenticationBannerController::class, 'store']
    //         )->name('product-authentication.store');
    // Route::get('/admin/product-authentication/{id}',
    //     [ProductAuthenticationBannerController::class, 'show']
    //     )->name('product-authentication.show');
    // Route::post('/admin/product-authentication/{id}/update',
    //     [ProductAuthenticationBannerController::class, 'update']
    //     )->name('product-authentication.update');
    // Route::post('/admin/product-authentication/{id}/status',
    //     [ProductAuthenticationBannerController::class, 'status']
    //         )->name('product-authentication.status');
    // Route::delete('/admin/product-authentication/{id}',
    //     [ProductAuthenticationBannerController::class, 'destroy']
    //         )->name('product-authentication.destroy');
            
            
            
            
    Route::get('/solutions', [SolutionController::class,'index'
          ])->name('solutions.index');
    Route::post('/solutions/store', [SolutionController::class, 'store'])
    ->name('solutions.store');
    Route::get('/solutions/{id}/edit', [SolutionController::class,
        'edit'])->name('solutions.edit');
    Route::post('/solutions/{id}/update', [SolutionController::class,
        'update'])->name('solutions.update');
    Route::post('/solutions/{id}/status', [SolutionController::class,
        'status'])->name('solutions.status');
    Route::delete('/solutions/{id}', [SolutionController::class, 'destroysolution'])->name('solutions.destroy');
    
    
    Route::get('/solutions/banners', [SolutionController::class,
        'banners'])->name('solutions.banners');
    Route::get('/solution-banners/{id}', [SolutionController::class,
        'bannerShow'])->name('solutions.banners.show');
    Route::post('/solution-banners/store', [SolutionController::class,
        'bannerStore'])->name('solutions.banners.store');
    Route::post('/solution-banners/{id}/update', [SolutionController::class,
        'bannerUpdate'])->name('solutions.banners.update');
    Route::post('/solution-banners/{id}/status', [SolutionController::class,
        'bannerStatus'])->name('solutions.banners.status');
    Route::delete('/solution-banners/{id}', [SolutionController::class,
        'bannerDestroy'])->name('solutions.banners.destroy');


    ////product
    Route::get('/solutions/products', [SolutionProductController::class,
        'index'])->name('solutions.products');
    Route::get('/solution-products/{id}', [SolutionProductController::class,
        'show'])->name('solutions.products.show');
    Route::post('/solution-products/store', [SolutionProductController::class,'store'])->name('solutions.products.store');
    Route::post('/solution-products/{id}/update', [SolutionProductController::class,'update'])->name('solutions.products.update');
    Route::post('/solution-products/{id}/status', [SolutionProductController::class,'status'])->name('solutions.products.status');
    Route::delete('/solution-products/{id}', [SolutionProductController::class,'destroy'])->name('solutions.products.destroy');

    
    // holohram product
    
    Route::get('/solutions/hologram-products', [HologramProductController::class,'index'])->name('solutions.hologram-products');
    Route::get('/solution-hologram-products/{id}', [HologramProductController::class,'show'])->name('solutions.hologram-products.show');
    Route::post('/solution-hologram-products/store', [HologramProductController::class,'store'])->name('solutions.hologram-products.store');
    Route::post('/solution-hologram-products/{id}/update', [HologramProductController::class,'update'])->name('solutions.hologram-products.update');
    Route::post('/solution-hologram-products/{id}/status', [HologramProductController::class,'status'
    ])->name('solutions.hologram-products.status');
    Route::delete('/solution-hologram-products/{id}', [HologramProductController::class,'destroy'
    ])->name('solutions.hologram-products.destroy');


    
    
    // fRONTEND wEBSITE INDEX PAGE


    // slider of tp page section
    Route::get('/admin/home-banner',[HomeController::class, 'index']
            )->name('home-banner.index');
    Route::post('/admin/home-banner/store',[HomeController::class, 'store'])->name('home-banner.store');
    Route::get('/admin/home-banner/{id}',[HomeController::class, 'show']
        )->name('home-banner.show');
    Route::post('/admin/home-banner/{id}/update',[HomeController::class, 'update'])->name('home-banner.update');
    Route::post('/admin/home-banner/{id}/status',[HomeController::class, 'status'])->name('home-banner.status');
    Route::delete('/admin/home-banner/{id}',[HomeController::class, 'destroy'])->name('home-banner.destroy');
    
    // Infrastructure of home page section
     Route::get('/admin/infrastructure',[HomeController::class, 'infrastructureIndex'])->name('infrastructure.index');
    Route::post('/admin/infrastructure/store',[HomeController::class, 'infrastructureStore'])->name('infrastructure.store');
    Route::get('/admin/infrastructure/{id}',[HomeController::class, 'infrastructureShow'])->name('infrastructure.show');
    Route::post('/admin/infrastructure/{id}/update',[HomeController::class, 'infrastructureUpdate'])->name('infrastructure.update');
    Route::post('/admin/infrastructure/{id}/status',[HomeController::class, 'infrastructureStatus'])->name('infrastructure.status');
    Route::delete('/admin/infrastructure/{id}',[HomeController::class, 'infrastructureDestroy'])->name('infrastructure.destroy');
    
    // Industry section
    
    Route::get('/industries',[IndustryController::class,'index'])->name('industries.index');
    Route::post('/industry/store', [IndustryController::class, 'store'])
        ->name('industry.store');
    Route::get('/industry/edit/{id}', [IndustryController::class, 'edit'])
        ->name('industry.edit');
    Route::post('/industry/update/{id}', [IndustryController::class, 'update'])
        ->name('industry.update');
    Route::post('/industry/status/{id}', [IndustryController::class, 'updateStatus'])->name('industry.status');
    Route::delete('/industry/delete/{id}', [IndustryController::class, 'destroy'])->name('industry.delete');
    
    Route::get('/industry/banner',[IndustryBannerController::class, 'index']
        )->name('industry.banner.index');
    Route::post('/industry/banner/store',[IndustryBannerController::class, 'store'])->name('industry.banner.store');
    Route::get('/industry/banner/edit/{id}',[IndustryBannerController::class, 'edit'])->name('industry.banner.edit');
    Route::post('/industry/banner/update/{id}',[IndustryBannerController::class, 'update'])->name('industry.banner.update');
    Route::post('/industry/banner/status/{id}',[IndustryBannerController::class, 'updateStatus'])->name('industry.banner.status');
    Route::delete('/industry/banner/delete/{id}',[IndustryBannerController::class, 'destroy'])->name('industry.banner.delete');
    
    
    Route::get('/industry/content',[IndustryContentController::class, 'index']
            )->name('industry.content.index');
    Route::post('/industry/content/store',[IndustryContentController::class, 'store'])->name('industry.content.store');
    Route::get('/industry/content/edit/{id}',[IndustryContentController::class, 'edit'])->name('industry.content.edit');
    Route::post('/industry/content/update/{id}',[IndustryContentController::class, 'update'])->name('industry.content.update');
    Route::post('/industry/content/status/{id}',[IndustryContentController::class, 'updateStatus'])->name('industry.content.status');
    Route::delete('/industry/content/delete/{id}',[IndustryContentController::class, 'destroy'])->name('industry.content.delete');
    
    

    Route::get('/industry/success-story',[SuccessStoryController::class, 'index'])->name('industry.success.index');
    Route::post('/industry/success-story/store',[SuccessStoryController::class, 'store'])->name('industry.success.store');
    Route::get('/industry/success-story/edit/{id}',[SuccessStoryController::class, 'edit'])->name('industry.success.edit');
    Route::post('/industry/success-story/update/{id}',[SuccessStoryController::class, 'update'])->name('industry.success.update');
    Route::post('/industry/success-story/status/{id}',[SuccessStoryController::class, 'updateStatus'])->name('industry.success.status');
    Route::delete('/industry/success-story/delete/{id}',[SuccessStoryController::class, 'destroy'])->name('industry.success.delete');
    
    Route::get('/industry/offerings',[IndustryOfferingController::class, 'index'])->name('industry.offering.index');
    Route::post('/industry/offerings/store',[IndustryOfferingController::class, 'store'])->name('industry.offering.store');
    Route::get('/industry/offerings/edit/{id}',[IndustryOfferingController::class, 'edit'])->name('industry.offering.edit');
    Route::post('/industry/offerings/update/{id}',[IndustryOfferingController::class, 'update'])->name('industry.offering.update');
    Route::post('/industry/offerings/status/{id}',[IndustryOfferingController::class, 'updateStatus'])->name('industry.offering.status');
    Route::delete('/industry/offerings/delete/{id}',[IndustryOfferingController::class, 'destroy'])->name('industry.offering.delete');
    
    
    Route::get('/certifications-memberships',[CertificationMembershipController::class, 'index'])->name('certification.membership.index');
    Route::post('/certifications-memberships/store',[CertificationMembershipController::class, 'store'])->name('certification.membership.store');
    Route::get('/certifications-memberships/edit/{id}',[CertificationMembershipController::class, 'edit']
    )->name('certification.membership.edit');
    Route::post('/certifications-memberships/update/{id}',
        [CertificationMembershipController::class, 'update'])->name('certification.membership.update');
    Route::post('/certifications-memberships/status/{id}',
        [CertificationMembershipController::class, 'updateStatus'])->name('certification.membership.status');
    Route::delete('/certifications-memberships/delete/{id}',
        [CertificationMembershipController::class, 'destroy'])->name('certification.membership.delete');
    
    
    Route::get('/slab', [SlabController::class, 'index'])
    ->name('slab.index');
    Route::post('/slab/store', [SlabController::class, 'store'])
        ->name('slab.store');
    Route::get('slab/{id}/edit', [SlabController::class, 'edit'])
        ->name('slab.edit');
    Route::post('/slab/{id}/update', [SlabController::class, 'update'])
        ->name('slab.update');
    Route::delete('/slab/{id}', [SlabController::class, 'destroy'])
        ->name('slab.destroy');
    Route::post('/slab/{id}/status', [SlabController::class, 'updateStatus'])
        ->name('slab.status');
        
    
    // Order Management
    Route::get('/admin/orders', [OrderController::class, 'index'])
        ->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [OrderController::class, 'show'])
        ->whereNumber('id')->name('admin.orders.show');
    Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->whereNumber('id')->name('admin.orders.status');
    Route::get('/orders/export', [OrderController::class,
        'export'])->name('admin.orders.export');
  
    
    Route::get('/transactions', [TransactionController::class, 'index'])
    ->name('transactions.index');
    Route::get('/admin/payment-analytics', [PaymentAnalyticsController::class,
    'index'])->name('admin.payment-analytics');
    Route::get('/transactions/qr-export', [TransactionController::class,
        'exportQrTransactions'])->name('admin.transactions.qr-export');
    // Route::get('/transactions/payment-export', [TransactionController::class,
    //     'exportOrderTransactions'])->name('admin.transactions.payment-export');
    Route::get('/transactions/payment-export', [TransactionController::class,
    'exportOrderTransactions'])->name('admin.transactions.payment-export');
    
    
   
    
    // Admin Management - uses admins table
    Route::middleware('superadmin')->group(function () {
        Route::get('/admin/company-profile', [CompanyProfileController::class, 'index'])->name('admin.company-profile');
        Route::post('/admin/company-profile', [CompanyProfileController::class, 'update'])->name('admin.company-profile.update');
        
        Route::get('/permissions', [PermissionController::class,
        'index'])->name('admin.permissions.index');
        Route::put('/permissions/{role}', [PermissionController::class,
        'update'])->name('admin.permissions.update');
        
        // permission controller
        Route::get('/admin/users', [UserManagementController::class,
            'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [UserManagementController::class,
            'create'])->name('admin.users.create');
        Route::post('/admin/users', [UserManagementController::class,
            'store'])->name('admin.users.store');
        Route::get('/users/export', [UserManagementController::class, 'export'])
            ->name('admin.users.export');
        
    
        Route::get('/admin-management', [
            AdminManagementController::class, 'index'
        ])->name('admin.management.index');

        Route::get('/admin-management/create', [
            AdminManagementController::class, 'create'
        ])->name('admin.management.create');

        Route::post('/admin-management', [
            AdminManagementController::class, 'store'
        ])->name('admin.management.store');
        
        Route::patch('/admin-management/{id}/status',[AdminManagementController::class, 'toggleStatus'])->name('admin.management.status');
        
        Route::get('/admin-management/{id}/permissions',
        [AdminManagementController::class, 'editPermissions']
        )->name('admin.management.permissions.edit');

        Route::put('/admin-management/{id}/permissions',
        [AdminManagementController::class, 'updatePermissions']
        )->name('admin.management.permissions.update');
        
        Route::get('/admin/enquiries', [UserManagementController::class, 'enquiries'])->name('admin.enquiries.index');
        Route::get('/admin/contacts', [UserManagementController::class, 'contacts'])->name('admin.contacts.index');
        
        
        // /quotatation 
        Route::get('/admin/quotations', [QuotationController::class, 'index'])->name('admin.quotations.index');
        Route::get('/admin/quotations/create', [QuotationController::class, 'create'])->name('admin.quotations.create');
        Route::post('/admin/quotations', [QuotationController::class, 'store'])->name('admin.quotations.store');
    
        Route::get('/admin/quotations/{quotation}', [QuotationController::class, 'show'])->name('admin.quotations.show');
        Route::get('/admin/quotations/{quotation}/edit', [QuotationController::class, 'edit'])->name('admin.quotations.edit');
        Route::put('/admin/quotations/{quotation}', [QuotationController::class, 'update'])->name('admin.quotations.update');
        Route::delete('/admin/quotations/{quotation}', [QuotationController::class, 'destroy'])->name('admin.quotations.destroy');
    
        Route::get('/admin/quotations/{quotation}/template', [QuotationController::class, 'template'])->name('admin.quotations.template');
        Route::get('/admin/quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('admin.quotations.pdf');
        
        // Route::get('quotations/{quotation}/share-pdf', [QuotationController::class, 'sharePdf'])->name('quotations.share-pdf')
        //     ->middleware('signed');
         
    });

    

});

        Route::get('quotations/{quotation}/share-pdf', [QuotationController::class, 'sharePdf'])
            ->name('quotations.share-pdf')
            ->middleware('signed');

require __DIR__.'/auth.php';
