<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\ProductAuthenticationBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductAuthenticationBannerController extends Controller
{

    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/solution/product-authentication/';
    }

    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/') . '/solution/product-authentication/' . ltrim($image, '/');
    }

    public function index()
    {
        $banners = ProductAuthenticationBanner::latest()->get();
        return view('admin.solutions.product-authentication',compact('banners'));
    }


    public function store(Request $request)
    {
       // dd($request->all());
        $validator = Validator::make($request->all(), [

            'small_heading' =>
                'nullable|string|max:255',

            'heading' =>
                'required|string|max:255',

            'highlight_text' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'banner' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:5120',

            'image_alt' =>
                'nullable|string|max:255',

            'cta_text' =>
                'nullable|string|max:255',

            'cta_subtext' =>
                'nullable|string|max:255',

            'cta_url' =>
                'nullable|string|max:500',


            'meta_title' =>
                'nullable|string|max:255',

            'meta_description' =>
                'nullable|string',

            'meta_keywords' =>
                'nullable|string',

            'canonical_url' =>
                'nullable|url|max:500',


            'og_title' =>
                'nullable|string|max:255',

            'og_description' =>
                'nullable|string',


            'robots' =>
                'nullable|string|max:100',

            'status' =>
                'required|in:0,1',
        ]);


        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => 'Please correct the errors.',
                'errors' => $validator->errors()
            ], 422);
        }


        $folder = $this->imagePath();
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755,true);
        }



        $imageName = null;


        if ($request->hasFile('banner')) {

            $file = $request->file('banner');
            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $file->getClientOriginalName();

            $file->move($folder,$imageName);
        }


        $banner =
            ProductAuthenticationBanner::create([

                'small_heading' =>
                    $request->small_heading,

                'heading' =>
                    $request->heading,

                'highlight_text' =>
                    $request->highlight_text,

                'description' =>
                    $request->description,

                'banner' =>
                    $imageName,

                'image_alt' =>
                    $request->image_alt,


                'cta_text' =>
                    $request->cta_text,

                'cta_subtext' =>
                    $request->cta_subtext,

                'cta_url' =>
                    $request->cta_url,

                'meta_title' =>
                    $request->meta_title,

                'meta_description' =>
                    $request->meta_description,

                'meta_keywords' =>
                    $request->meta_keywords,

                'canonical_url' =>
                    $request->canonical_url,


                'og_title' =>
                    $request->og_title
                    ?: $request->meta_title,

                'og_description' =>
                    $request->og_description
                    ?: $request->meta_description,

                'og_image' =>
                    $imageName,

                'og_type' =>
                    'website',


                'robots' =>
                    $request->robots
                    ?: 'index, follow',

                'status' =>
                    $request->status,
            ]);


        return response()->json([

            'status' => true,

            'message' =>
                'Product Authentication banner added successfully.',

            'data' =>
                $banner
        ]);
    }


    public function show($id)
    {
        $banner =
            ProductAuthenticationBanner::find($id);


        if (!$banner) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Product Authentication banner not found.'

            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $banner->id,

                'small_heading' =>
                    $banner->small_heading,

                'heading' =>
                    $banner->heading,

                'highlight_text' =>
                    $banner->highlight_text,

                'description' =>
                    $banner->description,

                'banner' =>
                    $banner->banner,

                'banner_url' =>
                    $this->imageUrl(
                        $banner->banner
                    ),

                'image_alt' =>
                    $banner->image_alt,

               

                'cta_text' =>
                    $banner->cta_text,

                'cta_subtext' =>
                    $banner->cta_subtext,

                'cta_url' =>
                    $banner->cta_url,


                'meta_title' =>
                    $banner->meta_title,

                'meta_description' =>
                    $banner->meta_description,

                'meta_keywords' =>
                    $banner->meta_keywords,

                'canonical_url' =>
                    $banner->canonical_url,

                'og_title' =>
                    $banner->og_title,

                'og_description' =>
                    $banner->og_description,

                'og_image' =>
                    $banner->og_image,

                'og_type' =>
                    $banner->og_type,


                'robots' =>
                    $banner->robots,

                'status' =>
                    $banner->status,
            ]
        ]);
    }


    public function update(Request $request,$id) {

        $banner =ProductAuthenticationBanner::find($id);
        if (!$banner) {

            return response()->json([
                'status' => false,
                'message' =>'Product Authentication banner not found.'
            ], 404);
        }


        $validator = Validator::make($request->all(), [

            'small_heading' =>
                'nullable|string|max:255',

            'heading' =>
                'required|string|max:255',

            'highlight_text' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'banner' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'image_alt' =>
                'nullable|string|max:255',

            'cta_text' =>
                'nullable|string|max:255',

            'cta_subtext' =>
                'nullable|string|max:255',

            'cta_url' =>
                'nullable|string|max:500',

            'meta_title' =>
                'nullable|string|max:255',

            'meta_description' =>
                'nullable|string',

            'meta_keywords' =>
                'nullable|string',

            'canonical_url' =>
                'nullable|url|max:500',

            'og_title' =>
                'nullable|string|max:255',

            'og_description' =>
                'nullable|string',

            'robots' =>
                'nullable|string|max:100',

            'status' =>
                'required|in:0,1',
        ]);


        if ($validator->fails()) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Please correct the errors.',

                'errors' =>
                    $validator->errors()

            ], 422);
        }

        $data = [

            'small_heading' =>
                $request->small_heading,

            'heading' =>
                $request->heading,

            'highlight_text' =>
                $request->highlight_text,

            'description' =>
                $request->description,

            'image_alt' =>
                $request->image_alt,

            'cta_text' =>
                $request->cta_text,

            'cta_subtext' =>
                $request->cta_subtext,

            'cta_url' =>
                $request->cta_url,

            'meta_title' =>
                $request->meta_title,

            'meta_description' =>
                $request->meta_description,

            'meta_keywords' =>
                $request->meta_keywords,

            'canonical_url' =>
                $request->canonical_url,

            'og_title' =>
                $request->og_title
                ?: $request->meta_title,

            'og_description' =>
                $request->og_description
                ?: $request->meta_description,

            'robots' =>
                $request->robots
                ?: 'index, follow',

            'status' =>
                $request->status,
        ];


        if ($request->hasFile('banner')) {

            $folder =$this->imagePath();
            if (!File::exists($folder)) {
                File::makeDirectory($folder,0755,true);
            }


            if ($banner->banner &&
                File::exists($folder . $banner->banner)) {
                File::delete($folder . $banner->banner);
            }


            $file =$request->file('banner');


            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $file->getClientOriginalName();


            $file->move($folder, $imageName);


            $data['banner'] =
                $imageName;


            $data['og_image'] =
                $imageName;
        }

        $banner->update($data);
        return response()->json([

            'status' => true,

            'message' =>
                'Product Authentication banner updated successfully.'

        ]);
    }


    public function status(Request $request,$id) {

        $banner = ProductAuthenticationBanner::find($id);
        $request->validate([
            'status' =>'required|in:0,1'
        ]);

        $banner->status =$request->status;
        $banner->save();
        return response()->json([
            'status' => true,
            'message' =>'Status updated successfully.'

        ]);
    }


    public function destroy($id)
    {
        $banner =ProductAuthenticationBanner::find($id);

        if ($banner->banner) {
            $image =$this->imagePath() . $banner->banner;

            if (File::exists($image)) {
                File::delete($image);
            }
        }

        $banner->delete();

        return response()->json([

            'status' => true,

            'message' =>
                'Product Authentication banner deleted successfully.'

        ]);
    }
}