<?php

namespace App\Http\Controllers\Industry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndustryBannerController extends Controller
{


    private function bannerImagePath()
    {
        return '/home/ospacinc/public_html/image/industry/banner/';
    }


    private function bannerImageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/industry/banner/'
            . ltrim($image, '/');
    }

    public function index()
    {
        $industries = DB::table('industries')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        $banners = DB::table('industry_banners')
            ->leftJoin(
                'industries',
                'industry_banners.industry_id',
                '=',
                'industries.id'
            )
            ->select(
                'industry_banners.*',
                'industries.name as industry_name'
            )
            ->orderBy('industry_banners.id', 'desc')
            ->get();

        return view(
            'admin.industry.banner',
            compact('industries', 'banners')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'industry_id' => 'required|exists:industries,id',
            'heading' => 'nullable|string|max:255',
            'small_heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'og_type' => 'nullable|string|max:100',
            'robots' => 'nullable|string|max:100',
            'status' => 'required|in:0,1',
        ]);


        $industry = DB::table('industries')
            ->where('id', $request->industry_id)
            ->first();

        if (!$industry) {

            return response()->json([
                'message' => 'Selected industry not found.'
            ], 404);
        }

        $exists = DB::table('industry_banners')
            ->where('industry_id', $request->industry_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' =>
                    'A banner is already saved for this industry.'
            ], 409);
        }

        $imageName = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();
            $image->move($this->bannerImagePath(),$imageName);
        }


        $ogImageName = null;

        if ($request->hasFile('og_image')) {

            $ogImage = $request->file('og_image');

            $ogImageName =
                time()
                . '_'
                . uniqid()
                . '_og_'
                . $ogImage->getClientOriginalName();
            $ogImage->move($this->bannerImagePath(),$ogImageName);
        }

        DB::table('industry_banners')->insert([

            'industry_id' => $request->industry_id,
            'heading' => $request->heading,
            'small_heading' => $request->small_heading,
            'description' => $request->description,
            'image' => $imageName,
            'image_alt' => $request->image_alt,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'canonical_url' => $request->canonical_url,
            'og_title' => $request->og_title,
            'og_description' => $request->og_description,
            'og_image' => $ogImageName,
            'og_type' => $request->og_type ?? 'website',
            'robots' => $request->robots ?? 'index, follow',
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return response()->json([
            'message' =>
                'Industry banner added successfully.'
        ]);
    }

    public function edit($id)
    {
        $banner = DB::table('industry_banners')
            ->where('id', $id)
            ->first();

        if (!$banner) {

            return response()->json([
                'message' =>
                    'Industry banner not found.'
            ], 404);
        }


        return response()->json([

            'id' => $banner->id,
            'industry_id' => $banner->industry_id,
            'heading' => $banner->heading,
            'small_heading' => $banner->small_heading,
            'description' => $banner->description,
            'image' => $banner->image,
            'image_alt' => $banner->image_alt,
            'meta_title' => $banner->meta_title,
            'meta_description' => $banner->meta_description,
            'meta_keywords' => $banner->meta_keywords,
            'canonical_url' => $banner->canonical_url,
            'og_title' => $banner->og_title,
            'og_description' => $banner->og_description,
            'og_image' => $banner->og_image,
            'og_type' => $banner->og_type,
            'robots' => $banner->robots,
            'status' => $banner->status,
            'image_url' =>$this->bannerImageUrl($banner->image),
            'og_image_url' =>$this->bannerImageUrl($banner->og_image),
        ]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([

            'industry_id' => 'required|exists:industries,id',
            'heading' => 'nullable|string|max:255',
            'small_heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'og_type' => 'nullable|string|max:100',
            'robots' => 'nullable|string|max:100',
            'status' => 'required|in:0,1',
        ]);


        $banner = DB::table('industry_banners')
            ->where('id', $id)
            ->first();

        if (!$banner) {
            return response()->json([
                'message' =>
                    'Industry banner not found.'
            ], 404);
        }

        $exists = DB::table('industry_banners')
            ->where('industry_id', $request->industry_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' =>
                    'A banner is already saved for this industry.'
            ], 409);
        }


        $oldImage = $banner->image;
        $newImage = $oldImage;
        $oldOgImage = $banner->og_image;
        $newOgImage = $oldOgImage;


        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $newImage =
                time()
                . '_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();
            $image->move($this->bannerImagePath(),$newImage);
        }


        if ($request->hasFile('og_image')) {

            $ogImage = $request->file('og_image');
            $newOgImage =
                time()
                . '_'
                . uniqid()
                . '_og_'
                . $ogImage->getClientOriginalName();

            $ogImage->move($this->bannerImagePath(),$newOgImage);
        }


        DB::table('industry_banners')->where('id', $id)->update([

                'industry_id' =>$request->industry_id,
                'heading' =>$request->heading,
                'small_heading' =>$request->small_heading,
                'description' =>$request->description,
                'image' =>$newImage,
                'image_alt' =>$request->image_alt,
                'meta_title' =>$request->meta_title,
                'meta_description' =>$request->meta_description,
                'meta_keywords' =>$request->meta_keywords,
                'canonical_url' =>$request->canonical_url,
                'og_title' =>$request->og_title,
                'og_description' =>$request->og_description,
                'og_image' =>$newOgImage,
                'og_type' =>$request->og_type ?? 'website',
                'robots' =>$request->robots ?? 'index, follow',
                'status' =>$request->status,
                'updated_at' =>now(),
            ]);

        if ($request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $newImage) {
            $oldPath =$this->bannerImagePath(). $oldImage;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        if ($request->hasFile('og_image') &&
            $oldOgImage &&
            $oldOgImage !== $newOgImage) {
            $oldOgPath =$this->bannerImagePath() . $oldOgImage;

            if (file_exists($oldOgPath)) {
                unlink($oldOgPath);
            }
        }


        return response()->json([
            'message' =>'Industry banner updated successfully.'
        ]);
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1',
        ]);


        $banner = DB::table('industry_banners')
            ->where('id', $id)
            ->first();

        if (!$banner) {
            return response()->json([
                'message' =>
                    'Industry banner not found.'
            ], 404);
        }


        DB::table('industry_banners')
            ->where('id', $id)
            ->update([
                'status' =>$request->status,
                'updated_at' =>now(),
            ]);


        return response()->json([
            'message' =>'Banner status updated successfully.'
        ]);
    }


    public function destroy($id)
    {
        $banner = DB::table('industry_banners')
            ->where('id', $id)
            ->first();

        if (!$banner) {
            return response()->json([
                'message' =>
                    'Industry banner not found.'
            ], 404);
        }



        if ($banner->image) {
            $imagePath =$this->bannerImagePath() . $banner->image;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }


        if ($banner->og_image) {
            $ogImagePath =$this->bannerImagePath() . $banner->og_image;
            if (file_exists($ogImagePath)) {
                unlink($ogImagePath);
            }
        }

        DB::table('industry_banners')
            ->where('id', $id)
            ->delete();

        return response()->json([
            'message' =>'Industry banner deleted successfully.'
        ]);
    }
}