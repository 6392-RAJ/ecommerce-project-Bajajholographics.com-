<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\SolutionPage;
use App\Models\SolutionProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SolutionProductController extends Controller
{
    private function productImagePath()
    {
        return '/home/ospacinc/public_html/image/solution/products/';
    }

    private function productImageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/solution/products/'
            . ltrim($image, '/');
    }

    private function deleteProductImage($image)
    {
        if (!$image) {
            return;
        }

        $path =
            $this->productImagePath()
            . ltrim($image, '/');

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function index()
    {
        $solutions = SolutionPage::orderBy('id')->get();
        $products = SolutionProduct::with('solution')
            ->orderBy('id')->get();

        $products->transform(function ($product) {

            $product->image_url =$this->productImageUrl(
                    $product->image);

            $product->og_image_url =$this->productImageUrl(
                    $product->og_image);

            return $product;
        });

        return view('admin.solutions.products',compact('solutions','products'));
    }

    public function show($id)
    {
        $product =SolutionProduct::with('solution')->findOrFail($id);

        return response()->json([

            'success' => true,

            'product' => [

                'id' =>$product->id,
                'solution_page_id' =>$product->solution_page_id,
                'solution_name' =>$product->solution->name,
                'solution_slug' =>$product->solution->slug,
                'name' =>$product->name,
                'small_heading' =>$product->small_heading,
                'short_name' =>$product->short_name,
                'type' =>$product->type,
                'description' =>$product->description,
                'image_alt' =>$product->image_alt,
                'image_url' =>$this->productImageUrl($product->image),
                'meta_title' =>$product->meta_title,
                'meta_description' =>$product->meta_description,
                'meta_keywords' =>$product->meta_keywords,
                'canonical_url' =>$product->canonical_url,
                'og_title' =>$product->og_title,
                'og_description' =>$product->og_description,
                'og_type' =>$product->og_type,
                'og_image_url' =>$this->productImageUrl($product->og_image),
                'robots' =>$product->robots,
                'status' =>(bool) $product->status,
            ]
        ]);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([

            'solution_page_id' =>
                'required|exists:solution_pages,id',

            'name' =>
                'required|string|max:255',

            'small_heading' =>
                'nullable|string|max:255',
                
            'short_name' =>
                'required|string|max:255',
                
            'type' =>
                'required|string|max:255',

            'description' =>
                'nullable|string',

            'image' =>
                'nullable|image|max:5120',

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
                'nullable|image|max:5120',

            'og_type' =>
                'nullable|string|max:100',

            'robots' =>
                'nullable|string|max:100',

            'status' =>
                'required|boolean'
        ]);


        $data = [

            'solution_page_id' =>
                $request->solution_page_id,

            'name' =>
                $request->name,

            'small_heading' =>
                $request->small_heading,
            
            'short_name' =>
                $request->short_name,
                
            'type' =>
                $request->type,   

            'description' =>
                $request->description,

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
                $request->og_type ?: 'website',

            'robots' =>
                $request->robots ?: 'index, follow',

            'status' =>
                (int) $request->status,
        ];

        if ($request->hasFile('image')) {

            $image =
                $request->file('image');

            $imageName =
                time()
                . '_product_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();

            $image->move(
                $this->productImagePath(),
                $imageName
            );

            $data['image'] =
                $imageName;
        }

        if ($request->hasFile('og_image')) {

            $image =
                $request->file('og_image');

            $imageName =
                time()
                . '_og_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();

            $image->move(
                $this->productImagePath(),
                $imageName
            );

            $data['og_image'] =
                $imageName;
        }

        $product =
            SolutionProduct::create($data);
       ///rint_r($product);
        return response()->json([

            'success' => true,

            'message' =>
                'Product added successfully.',

            'id' =>
                $product->id
        ]);
    }

    public function update(Request $request,$id) {
        $product =
            SolutionProduct::findOrFail($id);

        $request->validate([

            'name' =>
                'required|string|max:255',

            'small_heading' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'image' =>
                'nullable|image|max:5120',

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
                'nullable|image|max:5120',

            'og_type' =>
                'nullable|string|max:100',

            'robots' =>
                'nullable|string|max:100',

            'status' =>
                'required|boolean'
        ]);


        $data = [

            'name' =>
                $request->name,

            'small_heading' =>
                $request->small_heading,

            'description' =>
                $request->description,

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
                $request->og_type ?: 'website',

            'robots' =>
                $request->robots ?: 'index, follow',

            'status' =>
                (int) $request->status,
        ];

        if ($request->hasFile('image')) {

            $this->deleteProductImage(
                $product->image
            );

            $image =
                $request->file('image');

            $imageName =
                time()
                . '_product_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();

            $image->move(
                $this->productImagePath(),
                $imageName
            );

            $data['image'] =
                $imageName;
        }

        if ($request->hasFile('og_image')) {

            $this->deleteProductImage(
                $product->og_image
            );

            $image =
                $request->file('og_image');

            $imageName =
                time()
                . '_og_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();

            $image->move(
                $this->productImagePath(),
                $imageName
            );

            $data['og_image'] =
                $imageName;
        }

        $product->update($data);

        return response()->json([

            'success' => true,

            'message' =>
                'Product updated successfully.'
        ]);
    }

    public function status(Request $request,$id) {
        $product =
            SolutionProduct::findOrFail($id);

        $request->validate([
            'status' =>
                'required|boolean'
        ]);

        $product->update([

            'status' =>
                $request->status
        ]);

        return response()->json([

            'success' => true,

            'message' =>
                'Product status updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        $product =
            SolutionProduct::findOrFail($id);

        $this->deleteProductImage(
            $product->image
        );

        $this->deleteProductImage(
            $product->og_image
        );

        $product->delete();

        return response()->json([

            'success' => true,

            'message' =>
                'Product deleted successfully.'
        ]);
    }
}