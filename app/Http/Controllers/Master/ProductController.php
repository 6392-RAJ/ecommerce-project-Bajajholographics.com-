<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{


    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/products/';
    }
    private function pdfPath($subCategoryName)
    {
        $folder = Str::slug($subCategoryName) ?: 'misc';
        return '/home/ospacinc/public_html/pdf/' . $folder . '/';
    }

    public function index(Request $request)
    {
        $query = DB::table('products')
            ->leftJoin('category', 'category.id', '=', 'products.category_id')
            ->leftJoin('sub_category', 'sub_category.id', '=', 'products.sub_category_id')
            ->leftJoin('sub_sub_category', 'sub_sub_category.id', '=', 'products.sub_sub_category_id')
            ->select(
                'products.*',
                'category.name as category_name',
                'sub_category.name as sub_category_name',
                'sub_sub_category.name as sub_sub_category_name'
            );

        if ($request->filled('category_id')) {
            $query->where('products.category_id', $request->category_id);
        }
    
        if ($request->filled('sub_category_id')) {
            $query->where('products.sub_category_id', $request->sub_category_id);
        }

        if ($request->filled('sub_sub_category_id')) {
            $query->where(
                'products.sub_sub_category_id',
                $request->sub_sub_category_id
            );
        }
    
        if ($request->filled('search')) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.slug', 'like', "%{$search}%")
                    ->orWhere('category.name', 'like', "%{$search}%")
                    ->orWhere('sub_category.name', 'like', "%{$search}%")
                    ->orWhere('sub_sub_category.name', 'like', "%{$search}%");
            });
        }
    
        // $products = $query->orderBy('products.id', 'desc')->get();
        $products = $query->orderBy('products.id', 'desc')->paginate(10)
                    ->withQueryString();
        $categories = DB::table('category')->orderBy('name')->get();
        $subCategories = DB::table('sub_category')->orderBy('name')->get();
        $subSubCategories = DB::table('sub_sub_category')->orderBy('name')->get();
    
        return view('admin.product.index', compact('products','categories',
            'subCategories','subSubCategories'));
    }
    
    public function getSubSubCategories($sub_category_id)
    {
        $subSubCategories = DB::table('sub_sub_category')
            ->where('sub_category_id', $sub_category_id)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
    
        return response()->json([
            'status' => true,
            'data' => $subSubCategories
        ]);
    }

    public function getSubCategories($category_id)
    {
        $subCategories = DB::table('sub_category')
            ->where('category_id', $category_id)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $subCategories
        ]);
    }

    public function create()
    {
        $categories = DB::table('category')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
        // $product=DB::table('products')->get();
        // dd($product);
         $slabs = DB::table('tax_slab_master')
                ->where('status', 1)
                 ->orderByRaw("CASE name WHEN 'GST 5%' THEN 1 WHEN 'GST 12%' THEN 2 WHEN 'GST 18%' THEN 3 WHEN 'GST 28%' THEN 4 ELSE 5 END ASC")
                ->get();
        
        return view('admin.product.create',compact('categories', 'slabs'));
    }

    public function store(Request $request)
    {
         ///dd($request->all());
    
        $request->validate([
    
            'category_id' => [
                'required',
                'integer',
                'exists:category,id'
            ],
            'sub_sub_category_id' => 'required|integer|exists:sub_sub_category,id',
    
            'sub_category_id' => [
                'required',
                'integer',
                'exists:sub_category,id'
            ],
    
            'name' => [
                'required',
                'string',
                'max:255'
            ],
    
            'description' => [
                'required',
                'string'
            ],
    
            'price' => [
                'nullable',
                'numeric',
                'min:0'
            ],
    
            'image' => [
                'required',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],

    
            'image2' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],
    
            'image3' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],
    
            'image4' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],
    
            'image5' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],
    
            'image6' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],
            'youtube_link' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w-]+/'
            ],
            
            'pdf' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240'
            ],
    
            'image_alt' => [
                'nullable',
                'string',
                'max:255'
            ],
    
            'meta_title' => [
                'nullable',
                'string',
                'max:255'
            ],
    
            'meta_description' => [
                'nullable',
                'string'
            ],
    
            'meta_keywords' => [
                'nullable',
                'string'
            ],
    
            'canonical_url' => [
                'nullable',
                'string',
                'max:500'
            ],
    
            'og_title' => [
                'nullable',
                'string',
                'max:255'
            ],
    
            'og_description' => [
                'nullable',
                'string'
            ],
    
            'og_image' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120'
            ],
    
            'og_type' => [
                'nullable',
                'string',
                'max:100'
            ],
    
            'robots' => [
                'nullable',
                'string',
                'max:100'
            ],
    
            'status' => [
                'required',
                'in:0,1'
            ],
            'specifications' => [
                'nullable',
                'array'
            ],
            
            'specifications.*.variable' => [
                'nullable',
                'string',
                'max:255'
            ],
            
            'specifications.*.value' => [
                'nullable',
                'string',
                'max:5000'
            ]
            
        ]);
    
        $category = DB::table('category')
            ->where('id', $request->category_id)
            ->where('status', 1)
            ->first();
    
    
        if (!$category) {
    
            return response()->json([
                'status' => false,
                'message' => 'Selected category is inactive.'
            ], 422);
        }
    
    
        $subCategory = DB::table('sub_category')
                ->where('id',$request->sub_category_id)
                ->where('category_id',$request->category_id)
                ->where( 'status', 1 )->first();
    
    
        if (!$subCategory) {
            return response()->json([
                'status' => false,
                'message' =>'Selected sub category does not belong to the selected category.'
            ], 422);
        }
        
        $subSubCategory = DB::table('sub_sub_category')
            ->where('id', $request->sub_sub_category_id)
            ->where('sub_category_id', $request->sub_category_id)
            ->where('category_id', $request->category_id)
            ->where('status', 1)
            ->first();
        
        if (!$subSubCategory) {
        
            return response()->json([
                'status' => false,
                'message' => 'Invalid Category, Sub Category and Sub Sub Category combination.'
            ], 422);
        }
    
    
        $alreadyExists = DB::table('products')
            ->where('category_id',$request->category_id)
            ->where('sub_category_id',$request->sub_category_id)
            ->whereRaw('LOWER(TRIM(name)) = ?',[strtolower(trim($request->name))])->exists();
    
    
        if ($alreadyExists) {
            return response()->json([
                'status' => false,
                'message' =>'This product is already saved under this category and sub category.'
            ], 409);
        }
    
    
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 2;
    
    
        while (DB::table('products')
                ->where('slug', $slug)
                ->exists()) {
            $slug =$originalSlug .'-' . $counter;
            $counter++;
        }
    
        $imagePath = $this->imagePath();
        if (!file_exists($imagePath)) {
            mkdir($imagePath,0755,true);
        }
    
    
        $imageData = [];
    
        if ($request->hasFile('image')) {
    
            $image =$request->file('image');
            $imageName =
                time() .
                '_' .
                uniqid() .
                '_' .
                $image->getClientOriginalName();
    
            $image->move($imagePath,$imageName);
            $imageData['image'] =$imageName;
        }
    
 
        for ($i = 2;$i <= 6;$i++) {
    
            $fieldName ='image' . $i;
    
    
            if ($request->hasFile($fieldName)) {
                $image =$request->file($fieldName);
    
                $imageName =
                    time() .
                    '_' .
                    uniqid() .
                    '_' .
                    $image->getClientOriginalName();
                $image->move($imagePath,$imageName);
                $imageData[$fieldName] =$imageName;
            }
        }

    
        $ogImageName = null;
    
        $pdfRelativePath = null;

        if ($request->hasFile('pdf')) {
        
            $pdfDir = $this->pdfPath($subCategory->name);
        
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
        
            $pdfFile = $request->file('pdf');
            $pdfName =time() . '_' . uniqid() . '_' . $pdfFile->getClientOriginalName();
        
            $pdfFile->move($pdfDir, $pdfName);
        
            $pdfRelativePath = Str::slug($subCategory->name) . '/' . $pdfName;
        }
    
        if ($request->hasFile('og_image')) {
    
            $ogImage =$request->file('og_image');
            $ogImageName =
                time() .
                '_og_' .
                uniqid() .
                '_' .
                $ogImage->getClientOriginalName();
            $ogImage->move($imagePath,$ogImageName);
        }
    
    
        $productId = DB::table('products')->insertGetId([
    
            'category_id' =>$request->category_id,
            'sub_category_id' =>$request->sub_category_id,
            'sub_sub_category_id' => $request->sub_sub_category_id,
            'name' =>trim($request->name),
            'slab_id' => $request->slab_id,
            'slug' =>$slug,
            'description' =>$request->description,
            'price' =>$request->price,
            'quantity' =>$request->quantity,
            'image' =>$imageData['image'] ?? null,
            'image2' =>$imageData['image2'] ?? null,
            'image3' =>$imageData['image3'] ?? null,
            'image4' =>$imageData['image4'] ?? null,
            'image5' =>$imageData['image5'] ?? null,
            'image6' =>$imageData['image6'] ?? null,
            'youtube_link' => $request->youtube_link,
            'pdf' => $pdfRelativePath,
            'image_alt' =>$request->image_alt,
            'meta_title' =>$request->meta_title,
            'meta_description' =>$request->meta_description,
            'meta_keywords' =>$request->meta_keywords,
            'canonical_url' =>$request->canonical_url,
            'og_title' =>$request->og_title,
            'og_description' =>$request->og_description,
            'og_image' =>$ogImageName,
            'og_type' =>$request->og_type ?: 'website',
            'robots' =>$request->robots ?: 'index, follow',
            'status' =>$request->status,
            'approval_status' => 'pending',
            'created_at' =>now(),
            'updated_at' =>now()
    
        ]);
        
       // dd($productId);
    
        
        if ($request->has('specifications')) {

        foreach ($request->specifications as $index => $specification) {
    
            $variable = trim($specification['variable'] ?? '');
            $value = trim($specification['value'] ?? '');

            if ($variable === '' || $value === '') {
                continue;
            }
    
            DB::table('product_specifications')->insert([
    
                'product_id' => $productId,
                'variable' => $variable,
                'value' => $value,
                'sort_order' => $index + 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
    
            ]);
    
        }
    
    }
    return response()->json([
    
            'status' =>true,
            'message' =>'Product added successfully.'
    
        ]);
    }

    public function edit($id)
    {
       //dd($id);
        $product = DB::table('products')
            ->where('id', $id)
            ->first();
        //dd($product->youtube_link, $product->pdf);
        if (!$product) {
            abort(404,'Product not found.');
        }


        $categories = DB::table('category')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();


        $subCategories = DB::table('sub_category')
            ->where('category_id',$product->category_id)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
            
        $subSubCategories = DB::table('sub_sub_category')
            ->where('sub_category_id', $product->sub_category_id)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
        
        $specifications = DB::table('product_specifications')
            ->where('product_id', $id)
            ->where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
       
        $gst_tax=DB::table('tax_slab_master')
        ->where('status', 1)
        ->orderBy('name', 'asc')
        ->get();
        //dd($gst);
        
        return view('admin.product.edit',compact('product','categories','subCategories','subSubCategories','specifications','gst_tax'));
    }


    public function update(Request $request, $id)
    {
        $product = DB::table('products')->where('id', $id)->first();
    
        $request->validate([
    
            'category_id' =>
                'required|integer|exists:category,id',
    
            'sub_category_id' =>
                'required|integer|exists:sub_category,id',
                
            'sub_sub_category_id' => 'required|integer|exists:sub_sub_category,id',
    
            'name' =>
                'required|string|max:255',
    
            'slug' =>
                'required|string|max:255',
    
            'description' =>
                'required|string',
    
            'price' =>
                'nullable|numeric|min:0',

            'slab_id' =>
                'nullable|integer|exists:tax_slab_master,id',
    
            'image' =>
                'nullable|image|mimes:png,jpg,jpeg|max:5120',
    
            'image2' =>
                'nullable|image|mimes:png,jpg,jpeg|max:5120',
    
            'image3' =>
                'nullable|image|mimes:png,jpg,jpeg|max:5120',
    
            'image4' =>
                'nullable|image|mimes:png,jpg,jpeg|max:5120',
    
            'image5' =>
                'nullable|image|mimes:png,jpg,jpeg|max:5120',
    
            'image6' =>
                'nullable|image|mimes:png,jpg,jpeg|max:5120',
            
            'youtube_link' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w-]+/'
            ],
            
            'pdf' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240'
            ],

            'image_alt' =>
                'nullable|string|max:255',
    
            'meta_title' =>
                'nullable|string|max:255',
    
            'meta_description' =>
                'nullable|string',
    
            'meta_keywords' =>
                'nullable|string',
    
            'canonical_url' =>
                'nullable|string|max:500',
    
            'og_title' =>
                'nullable|string|max:255',
    
            'og_description' =>
                'nullable|string',
    
            'og_image' =>
                'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
    
            'og_type' =>
                'nullable|string|max:100',
    
            'robots' =>
                'nullable|string|max:100',
    
            'status' =>
                'required|in:0,1',
                
            'specifications' =>
                'nullable|array',
            
            'specifications.*.variable' =>
                'nullable|string|max:255',
            
            'specifications.*.value' =>
                'nullable|string|max:5000',
        ]);
    
    
        $category = DB::table('category')
            ->where('id', $request->category_id)
            ->where('status', 1)
            ->first();
    
        if (!$category) {
    
            return response()->json([
                'status' => false,
                'message' => 'Selected category is inactive.'
            ], 422);
        }

        $subCategory = DB::table('sub_category')
            ->where('id', $request->sub_category_id)
            ->where('category_id', $request->category_id)
            ->where('status', 1)
            ->first();
    
        if (!$subCategory) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Selected sub category does not belong to the selected category.'
            ], 422);
        }
    
        $imagePath = $this->imagePath();
    
        if (!file_exists($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        $oldPdf = $product->pdf ?? null;
    
        $data = [
    
            'category_id' =>
                $request->category_id,
    
            'sub_category_id' =>
                $request->sub_category_id,
                
            'sub_sub_category_id' => $request->sub_sub_category_id,
                
    
            'name' =>
                $request->name,
    
            'slug' =>
                $request->slug,
    
            'description' =>
                $request->description,
    
            'price' =>
                $request->price,
            
            'quantity' =>
                    $request->quantity,
            
            'slab_id' =>
                    $request->slab_id,
            
            'youtube_link' => $request->youtube_link,
    
            'image_alt' =>
                $request->image_alt,
    
            'meta_title' =>
                $request->meta_title,
    
            'meta_description' =>
                $request->meta_description,
    
            'meta_keywords' =>
                $request->meta_keywords,
    
            'canonical_url' =>
                $request->canonical_url,
    
            'og_title' =>
                $request->og_title,
    
            'og_description' =>
                $request->og_description,
    
            'og_type' =>
                $request->og_type,
    
            'robots' =>
                $request->robots,

            'status' =>
                $request->status,
    
            'updated_at' =>
                now()
        ];

    
        $oldImages = [];
    
        for ($i = 1; $i <= 6; $i++) {
    
            $fieldName =$i === 1
                    ? 'image'
                    : 'image' . $i;
    
    
            $oldImages[$fieldName] = $product->{$fieldName} ?? null;
            if ($request->hasFile($fieldName)) {
    
                $image =$request->file($fieldName);
                $imageName =
                    time()
                    . '_'
                    . uniqid()
                    . '_'
                    . $image->getClientOriginalName();
                $image->move($imagePath,$imageName);
                $data[$fieldName] =$imageName;
            }
        }
        
        $oldOgImage =$product->og_image ?? null;
        if ($request->hasFile('og_image')) {
    
            $ogImage =$request->file('og_image');

            $ogImageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $ogImage->getClientOriginalName();
    
    
            $ogImage->move($imagePath,$ogImageName);
            $data['og_image'] =$ogImageName;
            
            
        }
        
        if ($request->hasFile('pdf')) {

            $pdfDir = $this->pdfPath($subCategory->name);
        
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
        
            $pdfFile = $request->file('pdf');
            $pdfName =
                time() . '_' . uniqid() . '_' . $pdfFile->getClientOriginalName();
        
            $pdfFile->move($pdfDir, $pdfName);
        
            $data['pdf'] = Str::slug($subCategory->name) . '/' . $pdfName;
        }
    
        DB::table('products')->where('id', $id)->update($data);
        
        if ($request->hasFile('pdf') && !empty($oldPdf)) {
            $oldPdfFullPath = '/home/ospacinc/public_html/pdf/' . $oldPdf;
            if (file_exists($oldPdfFullPath)) {
                unlink($oldPdfFullPath);
            }
        }
        
        DB::table('product_specifications')
            ->where('product_id', $id)
            ->delete();
    
    
        if ($request->has('specifications')) {
        
            foreach ($request->specifications as $index => $specification) {
        
                $variable = trim($specification['variable'] ?? '');
                $value = trim($specification['value'] ?? '');
        
                if ($variable === '' || $value === '') {
                    continue;
                }
        
                DB::table('product_specifications')->insert([
                    'product_id' => $id,
                    'variable' => $variable,
                    'value' => $value,
                    'sort_order' => $index + 1,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
        
                ]);
        
            }
        
        }

    
        for ($i = 1; $i <= 6; $i++) {
    
            $fieldName =$i === 1
                    ? 'image'
                    : 'image' . $i;
    
    
            if ($request->hasFile($fieldName) &&
                !empty($oldImages[$fieldName])) {
    
                $oldImagePath =$imagePath .$oldImages[$fieldName];
    
                if (file_exists($oldImagePath) &&
                    $oldImages[$fieldName] !=
                        ($data[$fieldName] ?? '')) {
    
                    unlink($oldImagePath);
                }
            }
        }
    
    
        if ($request->hasFile('og_image') &&
            !empty($oldOgImage)) {
    
            $oldOgImagePath =$imagePath . $oldOgImage;
    
            if (file_exists($oldOgImagePath) &&
                $oldOgImage !=
                    ($data['og_image'] ?? '')) {
    
                unlink($oldOgImagePath);
            }
        }

    
        return response()->json([
            'status' => true,
            'message' =>'Product updated successfully.'
        ]);
    }


    public function updateStatus(Request $request,$id) {

        $product = DB::table('products')
            ->where('id', $id)
            ->first();


        if (!$product) {

            return response()->json([
                'status' => false,
                'message' =>'Product not found.'
            ], 404);
        }


        $request->validate([
            'status' =>'required|in:0,1'
        ]);


        DB::table('products')
            ->where('id', $id)
            ->update([
                'status' =>(int) $request->status,
                'updated_at' =>now()
            ]);


        return response()->json([
            'status' => true,
            'message' => $request->status == 1
                    ? 'Product activated successfully.'
                    : 'Product deactivated successfully.'
        ]);
    }


    public function destroy($id){
        
        $product = DB::table('products')
            ->where('id', $id)
            ->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Product not found.'
            ], 404);
        }

        $deleted = DB::table('products')
            ->where('id', $id)
            ->delete();


        if (!$deleted) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Product could not be deleted.'
            ], 500);
        }

        $imagePath = $this->imagePath();

        for ($i = 1; $i <= 6; $i++) {
            $fieldName = $i === 1 ? 'image' : 'image' . $i;
            $imageName = $product->{$fieldName} ?? null;

            if (!empty($imageName)) {
                $filePath = $imagePath . $imageName;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }
        
        if (!empty($product->pdf)) {
            $pdfFullPath = '/home/ospacinc/public_html/pdf/' . $product->pdf;
            if (file_exists($pdfFullPath)) {
                unlink($pdfFullPath);
            }
        }

        return response()->json([
            'status' => true,
            'message' =>'Product deleted successfully.'
        ]);
    }
    
    public function export(Request $request)
    {
        $query = DB::table('products')
            ->leftJoin('category', 'category.id', '=', 'products.category_id')
            ->leftJoin('sub_category', 'sub_category.id', '=', 'products.sub_category_id')
            ->leftJoin('sub_sub_category', 'sub_sub_category.id', '=', 'products.sub_sub_category_id')
            ->select(
                'products.*',
                'category.name as category_name',
                'sub_category.name as sub_category_name',
                'sub_sub_category.name as sub_sub_category_name'
            );
    
        if ($request->filled('category_id')) {
            $query->where('products.category_id', $request->category_id);
        }
    
        if ($request->filled('sub_category_id')) {
            $query->where('products.sub_category_id', $request->sub_category_id);
        }
    
        if ($request->filled('sub_sub_category_id')) {
            $query->where(
                'products.sub_sub_category_id',
                $request->sub_sub_category_id
            );
        }
    
        if ($request->filled('search')) {
            $search = trim($request->search);
    
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.slug', 'like', "%{$search}%")
                    ->orWhere('category.name', 'like', "%{$search}%")
                    ->orWhere('sub_category.name', 'like', "%{$search}%")
                    ->orWhere('sub_sub_category.name', 'like', "%{$search}%");
            });
        }
    
        $fileName = 'products_' . date('Y-m-d_H-i-s') . '.csv';
    
        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');
    
            fwrite($file, "\xEF\xBB\xBF");
    
            fputcsv($file, [
                'ID',
                'Category',
                'Sub Category',
                'Sub Sub Category',
                'Product Name',
                'Slug',
                'Description',
                'Price',
                'Quantity',
                'Image',
                'Status',
                'Created At',
                'Updated At'
            ]);
    
            $query->orderBy('products.id')
                ->chunk(500, function ($products) use ($file) {
                    foreach ($products as $product) {
                        fputcsv($file, [
                            $product->id,
                            $product->category_name,
                            $product->sub_category_name,
                            $product->sub_sub_category_name,
                            $product->name,
                            $product->slug,
                            $product->description ?? '',
                            $product->price ?? '',
                            $product->quantity ?? '',
                            $product->image ?? '',
                            $product->status == 1 ? 'Active' : 'Inactive',
                            $product->created_at ?? '',
                            $product->updated_at ?? ''
                        ]);
                    }
                });
    
            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
    
    public function approve($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
    
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }
    
        DB::table('products')
            ->where('id', $id)
            ->update([
                'approval_status' => 'approved',
                'updated_at' => now(),
            ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Product approved successfully.'
        ]);
    }
    
    public function reject($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
    
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }
    
        DB::table('products')
            ->where('id', $id)
            ->update([
                'approval_status' => 'rejected',
                'updated_at' => now(),
            ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Product rejected successfully.'
        ]);
    }
}