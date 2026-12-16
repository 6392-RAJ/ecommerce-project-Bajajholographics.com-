<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CertificationMembershipController extends Controller
{

    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/certifications-memberships/';
    }

    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/certifications-memberships/'
            . ltrim($image, '/');
    }

    public function index()
    {
        $items = DB::table('certifications_memberships')
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('id')->get();
        return view('admin.certifications-memberships.index',compact('items'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([

            'type' => 'required|in:certification,membership',

            'code' => 'nullable|string|max:100',

            'name' => 'required|string|max:255',

            'label' => 'nullable|string|max:255',

            'description' => 'nullable|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'image_alt' => 'nullable|string|max:255',

            'sort_order' => 'nullable|integer|min:0',

            'status' => 'required|in:0,1',

            'meta_title' => 'nullable|string|max:255',

            'meta_description' => 'nullable|string',

            'meta_keywords' => 'nullable|string',

            'canonical_url' => 'nullable|string|max:500',

            'og_title' => 'nullable|string|max:255',

            'og_description' => 'nullable|string',

            'og_type' => 'nullable|string|max:100',

            'robots' => 'nullable|string|max:100',

        ]);

        $duplicate =DB::table('certifications_memberships')
                ->where('type', $request->type)
                ->whereRaw(
                    'LOWER(TRIM(code)) = ?',
                    [strtolower(trim($request->code))])
                ->exists();


        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' => 'This code already exists.'
            ], 409);
        }


        $duplicateName =DB::table('certifications_memberships')
                ->where('type', $request->type)
                ->whereRaw('LOWER(TRIM(name)) = ?',
                    [strtolower(trim($request->name))]
                )->exists();


        if ($duplicateName) {
            return response()->json([
                'success' => false,
                'message' => 'This name already exists.'
            ], 409);
        }


        $slug = Str::slug($request->name);
        $baseSlug = $slug;
        $counter = 2;

        while (DB::table('certifications_memberships')
                ->where('slug', $slug)
                ->exists()) {

            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $imageName = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName =
                time()
                . '_'
                . Str::random(8)
                . '.'
                . $image->getClientOriginalExtension();
                
            $path = $this->imagePath();

            if (!File::exists($path)) {
                File::makeDirectory($path,0755,true);
            }

            $image->move($path,$imageName);
        }


        DB::table('certifications_memberships')
            ->insert([

                'type' =>
                    $request->type,

                'code' =>
                    trim($request->code),

                'name' =>
                    trim($request->name),

                'label' =>
                    $request->label
                    ? trim($request->label)
                    : null,

                'description' =>
                    $request->description,

                'image' =>
                    $imageName,

                'image_alt' =>
                    $request->image_alt,

                'slug' =>
                    $slug,

                'sort_order' =>
                    $request->sort_order ?? 0,

                'status' =>
                    $request->status,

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
                    $imageName,

                'og_type' =>
                    $request->og_type ?? 'website',

                'robots' =>
                    $request->robots ?? 'index, follow',

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),

            ]);


        return response()->json([

            'success' => true,

            'message' =>
                $request->type === 'certification'
                    ? 'Certification added successfully.'
                    : 'Membership added successfully.'

        ]);
    }

    public function edit($id)
    {
        $item =
            DB::table('certifications_memberships')
                ->where('id', $id)
                ->first();


        if (!$item) {

            return response()->json([

                'success' => false,

                'message' =>
                    'Record not found.'

            ], 404);
        }


        return response()->json([

            'success' => true,

            'data' => $item,

            'image_url' =>
                $this->imageUrl($item->image)

        ]);
    }



    public function update(Request $request,$id) {

        $item =DB::table('certifications_memberships')
                ->where('id', $id)
                ->first();


        if (!$item) {

            return response()->json([

                'success' => false,

                'message' =>
                    'Record not found.'

            ], 404);
        }


        $request->validate([

            'type' => 'required|in:certification,membership',

            'code' => 'required|string|max:100',

            'name' => 'required|string|max:255',

            'label' => 'nullable|string|max:255',

            'description' => 'nullable|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'image_alt' => 'nullable|string|max:255',

            'sort_order' => 'nullable|integer|min:0',

            'status' => 'required|in:0,1',

            'meta_title' => 'nullable|string|max:255',

            'meta_description' => 'nullable|string',

            'meta_keywords' => 'nullable|string',

            'canonical_url' => 'nullable|string|max:500',

            'og_title' => 'nullable|string|max:255',

            'og_description' => 'nullable|string',

            'og_type' => 'nullable|string|max:100',

            'robots' => 'nullable|string|max:100',

        ]);


        $duplicate =
            DB::table('certifications_memberships')
                ->where('type', $request->type)
                ->whereRaw(
                    'LOWER(TRIM(code)) = ?',
                    [strtolower(trim($request->code))]
                )
                ->where('id', '!=', $id)
                ->exists();


        if ($duplicate) {

            return response()->json([

                'success' => false,

                'message' =>
                    'This code already exists.'

            ], 409);
        }

        $duplicateName =DB::table('certifications_memberships')
                ->where('type', $request->type)
                ->whereRaw(
                    'LOWER(TRIM(name)) = ?',
                    [strtolower(trim($request->name))]
                )
                ->where('id', '!=', $id)
                ->exists();


        if ($duplicateName) {

            return response()->json([

                'success' => false,

                'message' =>
                    'This name already exists.'

            ], 409);
        }


        $slug = Str::slug($request->name);

        $baseSlug = $slug;

        $counter = 2;


        while (
            DB::table('certifications_memberships')
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()
        ) {

            $slug =
                $baseSlug
                . '-'
                . $counter;

            $counter++;
        }


        $imageName =
            $item->image;


        $oldImage =
            $item->image;


        if ($request->hasFile('image')) {

            $image =
                $request->file('image');


            $imageName =
                time()
                . '_'
                . Str::random(8)
                . '.'
                . $image->getClientOriginalExtension();


            $path =$this->imagePath();


            if (!File::exists($path)) {
                File::makeDirectory($path,0755,true);
            }

            $image->move($path,$imageName);
        }


        DB::table('certifications_memberships')
            ->where('id', $id)
            ->update([

                'type' =>
                    $request->type,

                'code' =>
                    trim($request->code),

                'name' =>
                    trim($request->name),

                'label' =>
                    $request->label
                    ? trim($request->label)
                    : null,

                'description' =>
                    $request->description,

                'image' =>
                    $imageName,

                'image_alt' =>
                    $request->image_alt,

                'slug' =>
                    $slug,

                'sort_order' =>
                    $request->sort_order ?? 0,

                'status' =>
                    $request->status,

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
                    $imageName,

                'og_type' =>
                    $request->og_type ?? 'website',

                'robots' =>
                    $request->robots ?? 'index, follow',

                'updated_at' =>
                    now(),

            ]);


        if ($request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $imageName) {

            $oldPath =$this->imagePath() . $oldImage;


            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }


        return response()->json([
            'success' => true,
            'message' =>'Record updated successfully.'

        ]);
    }


    public function updateStatus(Request $request,$id) {
        $request->validate([
            'status' =>'required|in:0,1'
        ]);


        $updated =DB::table('certifications_memberships')
                ->where('id', $id)
                ->update(['status' =>$request->status,
                    'updated_at' =>now()
                ]);


        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' =>'Record not found.'
            ], 404);
        }


        return response()->json([
            'success' => true,
            'message' =>$request->status == 1
                    ? 'Activated successfully.'
                    : 'Deactivated successfully.'
        ]);
    }

    public function destroy($id)
    {
        $item =DB::table('certifications_memberships')
                ->where('id', $id)
                ->first();


        if (!$item) {

            return response()->json([
                'success' => false,
                'message' =>'Record not found.'
            ], 404);
        }


        if ($item->image) {

            $imagePath =$this->imagePath(). $item->image;


            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }


        DB::table('certifications_memberships')
            ->where('id', $id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' =>'Record deleted successfully.'
        ]);
    }
}