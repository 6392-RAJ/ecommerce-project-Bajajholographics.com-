<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\BrandBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BrandBannerController extends Controller
{
    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/solution/brand-banner/';
    }

    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/solution/brand-banner/' . ltrim($image, '/');
    }


    public function index()
    {
        $banners = BrandBanner::latest()->get();

        return view(
            'admin.solutions.brand-banner',
            compact('banners')
        );
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'heading' =>
                'required|string|max:255',

            'slug' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'banner' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:5120',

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

            'og_type' =>
                'nullable|in:website,article',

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


        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->heading);


        if (
            BrandBanner::where('slug', $slug)->exists()
        ) {

            return response()->json([
                'status' => false,
                'message' => 'This slug already exists.'
            ], 422);
        }


        $imageName = null;

        $folder = $this->imagePath();


        if (!File::exists($folder)) {

            File::makeDirectory(
                $folder,
                0755,
                true
            );
        }


        if ($request->hasFile('banner')) {

            $file = $request->file('banner');

            $imageName =
                time() . '_' .
                uniqid() . '_' .
                $file->getClientOriginalName();

            $file->move(
                $folder,
                $imageName
            );
        }


        $banner = BrandBanner::create([

            'heading' =>
                $request->heading,

            'slug' =>
                $slug,

            'description' =>
                $request->description,

            'banner' =>
                $imageName,

            'image_alt' =>
                $request->image_alt
                ?: $request->heading,

            // SEO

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
                $request->og_type
                ?: 'website',

            'robots' =>
                $request->robots
                ?: 'index, follow',

            'status' =>
                $request->status,
        ]);


        return response()->json([
            'status' => true,
            'message' => 'Brand banner added successfully.',
            'data' => $banner
        ]);
    }


    public function show($id)
    {
        $banner = BrandBanner::find($id);


        if (!$banner) {

            return response()->json([
                'status' => false,
                'message' => 'Banner not found.'
            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $banner->id,

                'heading' =>
                    $banner->heading,

                'slug' =>
                    $banner->slug,

                'description' =>
                    $banner->description,

                'banner' =>
                    $banner->banner,

                'banner_url' =>
                    $this->imageUrl($banner->banner),

                'image_alt' =>
                    $banner->image_alt,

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

    public function update(Request $request, $id)
    {
        $banner = BrandBanner::find($id);


        if (!$banner) {

            return response()->json([
                'status' => false,
                'message' => 'Banner not found.'
            ], 404);
        }


        $validator = Validator::make($request->all(), [

            'heading' =>
                'required|string|max:255',

            'slug' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'banner' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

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

            'og_type' =>
                'nullable|in:website,article',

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


        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->heading);


        if (
            BrandBanner::where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()
        ) {

            return response()->json([
                'status' => false,
                'message' => 'This slug already exists.'
            ], 422);
        }


        $data = [

            'heading' =>
                $request->heading,

            'slug' =>
                $slug,

            'description' =>
                $request->description,

            'image_alt' =>
                $request->image_alt
                ?: $request->heading,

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

            'og_type' =>
                $request->og_type
                ?: 'website',

            'robots' =>
                $request->robots
                ?: 'index, follow',

            'status' =>
                $request->status,
        ];


        if ($request->hasFile('banner')) {

            $folder = $this->imagePath();


            if (!File::exists($folder)) {

                File::makeDirectory(
                    $folder,
                    0755,
                    true
                );
            }


            if (
                $banner->banner &&
                File::exists(
                    $folder . $banner->banner
                )
            ) {

                File::delete(
                    $folder . $banner->banner
                );
            }

            $file =
                $request->file('banner');


            $imageName =
                time() . '_' .
                uniqid() . '_' .
                $file->getClientOriginalName();


            $file->move(
                $folder,
                $imageName
            );


            $data['banner'] =
                $imageName;

            $data['og_image'] =
                $imageName;
        }


        $banner->update($data);


        return response()->json([
            'status' => true,
            'message' => 'Brand banner updated successfully.'
        ]);
    }

    public function status(Request $request, $id)
    {
        $banner = BrandBanner::find($id);


        if (!$banner) {

            return response()->json([
                'status' => false,
                'message' => 'Banner not found.'
            ], 404);
        }


        $request->validate([
            'status' => 'required|in:0,1'
        ]);


        $banner->status =
            $request->status;

        $banner->save();


        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully.'
        ]);
    }


    public function destroy($id)
    {
        $banner = BrandBanner::find($id);


        if (!$banner) {

            return response()->json([
                'status' => false,
                'message' => 'Banner not found.'
            ], 404);
        }


        if ($banner->banner) {

            $image =
                $this->imagePath() .
                $banner->banner;


            if (File::exists($image)) {

                File::delete($image);
            }
        }


        $banner->delete();


        return response()->json([
            'status' => true,
            'message' => 'Brand banner deleted successfully.'
        ]);
    }
}