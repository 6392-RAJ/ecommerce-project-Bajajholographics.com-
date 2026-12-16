<?php

namespace App\Http\Controllers\Industry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndustryContentController extends Controller
{


    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/industry/content/';
    }

    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/industry/content/'
            . ltrim($image, '/');
    }


    public function index()
    {

        $industries = DB::table('industries')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        $contents = DB::table('industry_contents')
            ->leftJoin(
                'industries',
                'industry_contents.industry_id',
                '=',
                'industries.id'
            )
            ->select(
                'industry_contents.*',
                'industries.name as industry_name'
            )
            ->orderBy(
                'industry_contents.id',
                'desc'
            )
            ->get();


        return view('admin.industry.content',compact('industries','contents'));
    }


    public function store(Request $request)
    {
        $request->validate([

            'industry_id' =>
                'required|exists:industries,id',

            'name' =>
                'required|string|max:255',

            'heading' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'image' =>
                'required|image|mimes:png,jpg,jpeg,webp|max:5120',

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
        ]);


        $industry = DB::table('industries')
            ->where('id', $request->industry_id)
            ->first();

        if (!$industry) {

            return response()->json([
                'message' =>
                    'Selected industry not found.'
            ], 404);
        }

        $exists = DB::table('industry_contents')
            ->where(
                'industry_id',
                $request->industry_id
            )
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [
                    strtolower(
                        trim($request->name)
                    )
                ]
            )
            ->exists();


        if ($exists) {

            return response()->json([
                'message' =>
                    'This content is already saved for this industry.'
            ], 409);
        }


        $imageName = null;
        if ($request->hasFile('image')) {

            $image =$request->file('image');
            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();

            $image->move($this->imagePath(),$imageName);
        }


        $ogImageName = null;


        if ($request->hasFile('og_image')) {
            $ogImage =$request->file('og_image');
            $ogImageName =
                time()
                . '_'
                . uniqid()
                . '_og_'
                . $ogImage->getClientOriginalName();

            $ogImage->move($this->imagePath(),$ogImageName);
        }


        DB::table('industry_contents')
            ->insert([

                'industry_id' =>
                    $request->industry_id,

                'name' =>
                    $request->name,

                'heading' =>
                    $request->heading,

                'description' =>
                    $request->description,

                'image' =>
                    $imageName,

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

                'og_image' =>
                    $ogImageName,

                'og_type' =>
                    $request->og_type ??
                    'website',

                'robots' =>
                    $request->robots ??
                    'index, follow',

                'status' =>
                    $request->status,

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),
            ]);


        return response()->json([

            'message' =>
                'Industry content added successfully.'

        ]);
    }


    public function edit($id)
    {
        $content =
            DB::table('industry_contents')
                ->where('id', $id)
                ->first();


        if (!$content) {

            return response()->json([
                'message' =>
                    'Industry content not found.'
            ], 404);
        }


        return response()->json([

            'id' =>
                $content->id,

            'industry_id' =>
                $content->industry_id,

            'name' =>
                $content->name,

            'heading' =>
                $content->heading,

            'description' =>
                $content->description,

            'image' =>
                $content->image,

            'image_alt' =>
                $content->image_alt,

            'meta_title' =>
                $content->meta_title,

            'meta_description' =>
                $content->meta_description,

            'meta_keywords' =>
                $content->meta_keywords,

            'canonical_url' =>
                $content->canonical_url,

            'og_title' =>
                $content->og_title,

            'og_description' =>
                $content->og_description,

            'og_image' =>
                $content->og_image,

            'og_type' =>
                $content->og_type,

            'robots' =>
                $content->robots,

            'status' =>
                $content->status,

            'image_url' =>
                $this->imageUrl(
                    $content->image
                ),

            'og_image_url' =>
                $this->imageUrl(
                    $content->og_image
                ),
        ]);
    }

    public function update(Request $request,$id) {

        $request->validate([

            'industry_id' =>
                'required|exists:industries,id',

            'name' =>
                'required|string|max:255',

            'heading' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'image' =>
                'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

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
        ]);


        $content =DB::table('industry_contents')
                ->where('id', $id)
                ->first();


        if (!$content) {

            return response()->json([
                'message' =>
                    'Industry content not found.'
            ], 404);
        }


        $exists =DB::table('industry_contents')
                ->where('industry_id',
                    $request->industry_id)
                ->where(
                    'id',
                    '!=',
                    $id
                )
                ->whereRaw(
                    'LOWER(TRIM(name)) = ?',
                    [
                        strtolower(
                            trim($request->name)
                        )
                    ]
                )
                ->exists();


        if ($exists) {

            return response()->json([
                'message' =>
                    'This content is already saved for this industry.'
            ], 409);
        }

        $oldImage =
            $content->image;

        $newImage =
            $oldImage;


        $oldOgImage =
            $content->og_image;

        $newOgImage =
            $oldOgImage;

        if ($request->hasFile('image')) {

            $image =
                $request->file('image');


            $newImage =
                time()
                . '_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();

            $image->move($this->imagePath(),$newImage);
        }


        if ($request->hasFile('og_image')) {

            $ogImage =$request->file('og_image');
            $newOgImage =
                time()
                . '_'
                . uniqid()
                . '_og_'
                . $ogImage->getClientOriginalName();

            $ogImage->move($this->imagePath(),$newOgImage);
        }

        DB::table('industry_contents')
            ->where('id', $id)
            ->update([

                'industry_id' =>
                    $request->industry_id,

                'name' =>
                    $request->name,

                'heading' =>
                    $request->heading,

                'description' =>
                    $request->description,

                'image' =>
                    $newImage,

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

                'og_image' =>
                    $newOgImage,

                'og_type' =>
                    $request->og_type ??
                    'website',

                'robots' =>
                    $request->robots ??
                    'index, follow',

                'status' =>
                    $request->status,

                'updated_at' =>
                    now(),
            ]);


        if ($request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $newImage) {

            $oldPath =$this->imagePath()
                . $oldImage;


            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }


        if ($request->hasFile('og_image') &&
            $oldOgImage &&
            $oldOgImage !== $newOgImage) {

            $oldOgPath =
                $this->imagePath()
                . $oldOgImage;


            if (file_exists($oldOgPath)) {
                unlink($oldOgPath);
            }
        }


        return response()->json([
            'message' =>'Industry content updated successfully.'
        ]);
    }

    public function updateStatus(Request $request,$id) {

        $request->validate([
            'status' =>
                'required|in:0,1',
        ]);


        $content =
            DB::table('industry_contents')
                ->where('id', $id)
                ->first();


        if (!$content) {

            return response()->json([
                'message' =>
                    'Industry content not found.'
            ], 404);
        }


        DB::table('industry_contents')
            ->where('id', $id)
            ->update([

                'status' =>
                    $request->status,

                'updated_at' =>
                    now(),
            ]);


        return response()->json([

            'message' =>
                'Status updated successfully.'

        ]);
    }

    public function destroy($id)
    {
        $content = DB::table('industry_contents')
                ->where('id', $id)
                ->first();


        if (!$content) {

            return response()->json([
                'message' =>
                    'Industry content not found.'
            ], 404);
        }

        if ($content->image) {

            $imagePath = $this->imagePath() . $content->image;


            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }


        if ($content->og_image) {

            $ogImagePath =
                $this->imagePath()
                . $content->og_image;


            if (file_exists($ogImagePath)) {
                unlink($ogImagePath);
            }
        }


        DB::table('industry_contents')
            ->where('id', $id)
            ->delete();


        return response()->json([
            'message' => 'Industry content deleted successfully.'
        ]);
    }
}