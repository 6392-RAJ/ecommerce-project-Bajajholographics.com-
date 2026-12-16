<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\AntiProduct;

class AntiProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | IMAGE FOLDER
    |--------------------------------------------------------------------------
    */

    private function imageFolder()
    {
        return '/home/ospacinc/public_html/image/solution/anticounter/products/';
    }


    /*
    |--------------------------------------------------------------------------
    | IMAGE URL
    |--------------------------------------------------------------------------
    */

    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/solution/anticounter/products/'
            . ltrim($image, '/');
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $antiProducts = AntiProduct::orderBy('id', 'desc')->get();

        return view(
            'admin.solutions.anti-product',
            compact('antiProducts')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SAVE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
      ///  dd("okkk");
        $validator = \Validator::make($request->all(), [

            'name' => 'required|string|max:255',

            'slug' => 'nullable|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'nullable|string',

            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',

            'meta_title' => 'nullable|string|max:255',

            'meta_description' => 'nullable|string',
            
            'meta_og' => 'nullable|string',

            'meta_keywords' => 'nullable|string',

            'canonical_url' => 'nullable|string|max:500',

            'status' => 'required|in:0,1',

        ]);


        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }


        try {

            /*
            |--------------------------------------------------------------------------
            | SLUG
            |--------------------------------------------------------------------------
            */

            $slug = $request->filled('slug')
                ? Str::slug($request->slug)
                : Str::slug($request->name);


            /*
            |--------------------------------------------------------------------------
            | CHECK DUPLICATE SLUG
            |--------------------------------------------------------------------------
            */

            if (AntiProduct::where('slug', $slug)->exists()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Slug already exists.'
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | IMAGE
            |--------------------------------------------------------------------------
            */

            $imageName = null;

            $imagePath = $this->imageFolder();


            if (!file_exists($imagePath)) {

                mkdir(
                    $imagePath,
                    0755,
                    true
                );
            }


            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $imageName =
                    time() . '_' .
                    uniqid() . '_' .
                    $image->getClientOriginalName();

                $image->move(
                    $imagePath,
                    $imageName
                );
            }


            /*
            |--------------------------------------------------------------------------
            | DATABASE SAVE
            |--------------------------------------------------------------------------
            */

            $product = AntiProduct::create([

                'name' => $request->name,

                'slug' => $slug,

                'short_description' =>
                    $request->short_description,

                'description' =>
                    $request->description,

                'image' =>
                    $imageName,

                'meta_title' =>
                    $request->meta_title,

                'meta_description' =>
                    $request->meta_description,
                    
                'meta_og' =>
                    $request->meta_og,

                'meta_keywords' =>
                    $request->meta_keywords,

                'canonical_url' =>
                    $request->canonical_url,

                'status' =>
                    $request->status,

            ]);


            return response()->json([

                'status' => true,

                'message' =>
                    'Anti Product added successfully.',

                'data' => $product

            ]);


        } catch (\Throwable $e) {

            return response()->json([

                'status' => false,

                'message' =>
                    $e->getMessage()

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $product = AntiProduct::find($id);


        if (!$product) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Anti Product not found.'

            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $product->id,

                'name' =>
                    $product->name,

                'slug' =>
                    $product->slug,

                'short_description' =>
                    $product->short_description,

                'description' =>
                    $product->description,

                'image' =>
                    $product->image,

                'image_url' =>
                    $this->imageUrl(
                        $product->image
                    ),

                'meta_title' =>
                    $product->meta_title,

                'meta_description' =>
                    $product->meta_description,
                    
                'meta_og' =>
                    $product->meta_og,

                'meta_keywords' =>
                    $product->meta_keywords,

                'canonical_url' =>
                    $product->canonical_url,

                'status' =>
                    $product->status,

            ]

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {

        $product =
            AntiProduct::find($id);


        if (!$product) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Anti Product not found.'

            ], 404);
        }


        $validator = \Validator::make(
            $request->all(),
            [

                'name' =>
                    'required|string|max:255',

                'slug' =>
                    'nullable|string|max:255',

                'short_description' =>
                    'nullable|string',

                'description' =>
                    'nullable|string',

                'image' =>
                    'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

                'meta_title' =>
                    'nullable|string|max:255',

                'meta_description' =>
                    'nullable|string',
                    
                'meta_og' =>
                    'nullable|string',

                'meta_keywords' =>
                    'nullable|string',

                'canonical_url' =>
                    'nullable|string|max:500',

                'status' =>
                    'required|in:0,1',

            ]
        );


        if ($validator->fails()) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Validation failed.',

                'errors' =>
                    $validator->errors()

            ], 422);
        }


        try {

            /*
            |--------------------------------------------------------------------------
            | SLUG
            |--------------------------------------------------------------------------
            */

            $slug = $request->filled('slug')
                ? Str::slug($request->slug)
                : Str::slug($request->name);


            /*
            |--------------------------------------------------------------------------
            | DUPLICATE SLUG
            |--------------------------------------------------------------------------
            */

            $duplicate =
                AntiProduct::where('slug', $slug)
                    ->where('id', '!=', $id)
                    ->exists();


            if ($duplicate) {

                return response()->json([

                    'status' => false,

                    'message' =>
                        'Slug already exists.'

                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | DATA
            |--------------------------------------------------------------------------
            */

            $data = [

                'name' =>
                    $request->name,

                'slug' =>
                    $slug,

                'short_description' =>
                    $request->short_description,

                'description' =>
                    $request->description,

                'meta_title' =>
                    $request->meta_title,

                'meta_description' =>
                    $request->meta_description,

                'meta_keywords' =>
                    $request->meta_keywords,
                    
                 'meta_og' =>
                    $request->meta_og,

                'canonical_url' =>
                    $request->canonical_url,

                'status' =>
                    $request->status,

            ];


            /*
            |--------------------------------------------------------------------------
            | NEW IMAGE
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('image')) {

                $imagePath =
                    $this->imageFolder();


                if (!file_exists($imagePath)) {

                    mkdir(
                        $imagePath,
                        0755,
                        true
                    );
                }


                /*
                | Delete old image
                */

                if (
                    $product->image &&
                    file_exists(
                        $imagePath .
                        $product->image
                    )
                ) {

                    unlink(
                        $imagePath .
                        $product->image
                    );
                }


                /*
                | Upload new image
                */

                $image =
                    $request->file('image');


                $imageName =
                    time() . '_' .
                    uniqid() . '_' .
                    $image->getClientOriginalName();


                $image->move(
                    $imagePath,
                    $imageName
                );


                $data['image'] =
                    $imageName;
            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE DATABASE
            |--------------------------------------------------------------------------
            */

            $product->update($data);


            return response()->json([

                'status' => true,

                'message' =>
                    'Anti Product updated successfully.',

                'data' =>
                    $product->fresh()

            ]);


        } catch (\Throwable $e) {

            return response()->json([

                'status' => false,

                'message' =>
                    $e->getMessage()

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        $id
    ) {

        $product =
            AntiProduct::find($id);


        if (!$product) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Product not found.'

            ], 404);
        }


        $product->status =
            $request->status;

        $product->save();


        return response()->json([

            'status' => true,

            'message' =>
                'Status updated successfully.'

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $product =
            AntiProduct::find($id);


        if (!$product) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Product not found.'

            ], 404);
        }


        /*
        | Delete image
        */

        if ($product->image) {

            $imagePath =
                $this->imageFolder() .
                $product->image;


            if (file_exists($imagePath)) {

                unlink($imagePath);
            }
        }


        $product->delete();


        return response()->json([

            'status' => true,

            'message' =>
                'Anti Product deleted successfully.'

        ]);
    }
}