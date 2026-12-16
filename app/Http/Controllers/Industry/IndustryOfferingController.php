<?php

namespace App\Http\Controllers\Industry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IndustryOfferingController extends Controller
{
    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/industry/product-solutions/';
    }


    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/industry/product-solutions/'
            . ltrim($image, '/');
    }

    public function index()
    {
        $industries = DB::table('industries')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        $offerings = DB::table('industry_offerings as io')
            ->leftJoin(
                'industries as i',
                'i.id',
                '=',
                'io.industry_id'
            )
            ->select('io.*','i.name as industry_name')
            ->orderBy('io.industry_id', 'asc')
            ->orderBy('io.sort_order', 'asc')
            ->orderBy('io.id', 'asc')
            ->get();

        return view('admin.industry.industry-product-solution',compact('industries', 'offerings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'industry_id' => 'required|integer|exists:industries,id',
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'required|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'image_alt' =>
                'nullable|string|max:255',

            'sort_order' =>
                'nullable|integer|min:0',

            'status' =>
                'required|in:0,1',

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
                'nullable|string|max:100',

            'robots' =>
                'nullable|string|max:100',
        ]);

        $count = DB::table('industry_offerings')
            ->where('industry_id',
                $request->industry_id
            )->count();

        if ($count >= 10) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Maximum 10 Product and Solution are allowed for one industry.'
            ], 422);
        }

        $duplicate = DB::table('industry_offerings')
            ->where('industry_id',
                $request->industry_id
            )->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [
                    strtolower(
                        trim($request->name)
                    )
                ]
            )
            ->exists();

        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' =>
                    'This Product and Solution already exists for this industry.'
            ], 409);
        }
        
        $baseSlug = Str::slug($request->name);
        if (!$baseSlug) {
            $baseSlug = 'offering';
        }

        $slug = $baseSlug;
        $number = 2;

        while (DB::table('industry_offerings')
                ->where('slug', $slug)
                ->exists()) {
            $slug =$baseSlug .'-' .$number;
            $number++;
        }


        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName =time() .'_' .
                preg_replace(
                    '/[^A-Za-z0-9_\.-]/',
                    '_',
                    $image->getClientOriginalName());
            $image->move($this->imagePath(),$imageName);
        }


        $id = DB::table('industry_offerings')
            ->insertGetId([

                'industry_id' =>$request->industry_id,
                'name' =>trim($request->name),
                'category' =>
                    $request->category
                        ? trim($request->category)
                        : null,

                'description' =>trim($request->description),
                'image' =>$imageName,
                'image_alt' =>
                    $request->image_alt
                        ? trim($request->image_alt)
                        : null,

                'slug' =>$slug,
                'status' =>$request->status,
                'sort_order' =>$request->sort_order ?? 0,
                'meta_title' =>
                    $request->meta_title
                        ? trim($request->meta_title)
                        : null,

                'meta_description' =>
                    $request->meta_description
                        ? trim($request->meta_description)
                        : null,

                'meta_keywords' =>
                    $request->meta_keywords
                        ? trim($request->meta_keywords)
                        : null,

                'canonical_url' =>
                    $request->canonical_url
                        ? trim($request->canonical_url)
                        : null,

                'og_title' =>
                    $request->og_title
                        ? trim($request->og_title)
                        : null,

                'og_description' =>
                    $request->og_description
                        ? trim($request->og_description)
                        : null,

                'og_image' =>
                    $imageName,

                'og_type' =>
                    $request->og_type
                        ?: 'website',

                'robots' =>
                    $request->robots
                        ?: 'index, follow',

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),
            ]);


        return response()->json([
            'success' => true,
            'message' =>
                'Industry Product and Solution added successfully.',
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        
        $offering = DB::table('industry_offerings')
            ->where('id', $id)
            ->first();

        if (!$offering) {
            return response()->json([
                'success' => false,
                'message' => 'Product and Solution not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $offering,
            'image_url' =>
                $this->imageUrl(
                    $offering->image
                )
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'industry_id' => 'required|integer|exists:industries,id',
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'required|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'image_alt' =>
                'nullable|string|max:255',

            'sort_order' =>
                'nullable|integer|min:0',

            'status' =>
                'required|in:0,1',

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
                'nullable|string|max:100',

            'robots' =>
                'nullable|string|max:100',
        ]);


        $old = DB::table('industry_offerings')
            ->where('id', $id)
            ->first();

        if (!$old) {
            return response()->json([
                'success' => false,
                'message' => 'Product and Solution not found.'
            ], 404);
        }

        if ((int)$old->industry_id !==
            (int)$request->industry_id) {

            $count = DB::table('industry_offerings')
                ->where(
                    'industry_id',
                    $request->industry_id
                )
                ->where(
                    'id',
                    '!=',
                    $id
                )
                ->count();

            if ($count >= 10) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Maximum 10 Product and Solution are allowed for this industry.'
                ], 422);
            }
        }

        $duplicate = DB::table('industry_offerings')
            ->where(
                'industry_id',
                $request->industry_id
            )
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

        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' =>
                    'This Product and Solution already exists for this industry.'
            ], 409);
        }

        $baseSlug =
            Str::slug(
                $request->name
            );

        if (!$baseSlug) {
            $baseSlug = 'offering';
        }

        $slug = $baseSlug;
        $number = 2;

        while (
            DB::table('industry_offerings')
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()
        ) {
            $slug =
                $baseSlug .
                '-' .
                $number;

            $number++;
        }
        
        $imageName = $old->image;

        if ($request->hasFile('image')) {

            $image =
                $request->file('image');

            $imageName =
                time() .
                '_' .
                preg_replace(
                    '/[^A-Za-z0-9_\.-]/',
                    '_',
                    $image->getClientOriginalName()
                );

            $image->move(
                $this->imagePath(),
                $imageName
            );


            if ($old->image &&
                file_exists(
                    $this->imagePath() .
                    $old->image)) {
                @unlink(
                    $this->imagePath() .
                    $old->image
                );
            }
        }

        DB::table('industry_offerings')
            ->where('id', $id)
            ->update([

                'industry_id' =>
                    $request->industry_id,

                'name' =>
                    trim($request->name),

                'category' =>
                    $request->category
                        ? trim($request->category)
                        : null,

                'description' =>
                    trim($request->description),

                'image' =>
                    $imageName,

                'image_alt' =>
                    $request->image_alt
                        ? trim($request->image_alt)
                        : null,

                'slug' =>
                    $slug,

                'status' =>
                    $request->status,

                'sort_order' =>
                    $request->sort_order ?? 0,

                'meta_title' =>
                    $request->meta_title
                        ? trim($request->meta_title)
                        : null,

                'meta_description' =>
                    $request->meta_description
                        ? trim($request->meta_description)
                        : null,

                'meta_keywords' =>
                    $request->meta_keywords
                        ? trim($request->meta_keywords)
                        : null,

                'canonical_url' =>
                    $request->canonical_url
                        ? trim($request->canonical_url)
                        : null,

                'og_title' =>
                    $request->og_title
                        ? trim($request->og_title)
                        : null,

                'og_description' =>
                    $request->og_description
                        ? trim($request->og_description)
                        : null,

                'og_image' =>
                    $imageName,

                'og_type' =>
                    $request->og_type
                        ?: 'website',

                'robots' =>
                    $request->robots
                        ?: 'index, follow',

                'updated_at' =>
                    now(),
            ]);


        return response()->json([
            'success' => true,
            'message' =>
                'Industry Product and Solution updated successfully.'
        ]);
    }

    public function updateStatus(Request $request,$id) {
        $request->validate([
            'status' => 'required|in:0,1'
        ]);


        $updated = DB::table('industry_offerings')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);


        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Unable to update status.'
            ], 404);
        }


        return response()->json([
            'success' => true,
            'message' =>
                $request->status == 1
                    ? 'Offering activated.'
                    : 'Offering deactivated.'
        ]);
    }

    public function destroy($id)
    {
        $offering = DB::table('industry_offerings')
            ->where('id', $id)
            ->first();


        if (!$offering) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Offering not found.'
            ], 404);
        }

        if ($offering->image &&
            file_exists(
                $this->imagePath() .
                $offering->image)
        ) {
            @unlink(
                $this->imagePath() .
                $offering->image
            );
        }


        DB::table('industry_offerings')
            ->where('id', $id)
            ->delete();


        return response()->json([
            'success' => true,
            'message' =>
                'Industry Product and Solution deleted successfully.'
        ]);
    }
}