<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SubSubCategoryController extends Controller
{
    /**
     * Image upload path
     */
    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/sub_sub_category/';
    }


    /**
     * Image URL for frontend
     */
    private function imageUrl($image)
    {
        if (empty($image)) {
            return null;
        }
    
        return rtrim(env('FRONTEND_URL'), '/')
            . '/sub_sub_category/'
            . ltrim($image, '/');
    }

    private function generateUniqueSlug($name, $excludeId = null)
    {
        $originalSlug = Str::slug($name);

        // Fallback if name produces empty slug
        if (empty($originalSlug)) {
            $originalSlug = 'sub-sub-category';
        }

        $slug = $originalSlug;
        $counter = 2;

        while (true) {

            $query = DB::table('sub_sub_category')
                ->where('slug', $slug);

            // During update, don't compare with current record
            if ($excludeId !== null) {
                $query->where('id', '!=', $excludeId);
            }

            $exists = $query->exists();

            if (!$exists) {
                break;
            }

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }


    private function deleteImage($image)
    {
        if (empty($image)) {
            return;
        }
    
        $path = $this->imagePath() . $image;

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function index(Request $request)
    {
        $query = DB::table('sub_sub_category as ssc')
            ->leftJoin('category as c', 'c.id', '=', 'ssc.category_id')
            ->leftJoin('sub_category as sc', 'sc.id', '=', 'ssc.sub_category_id')->select('ssc.id','ssc.category_id','ssc.sub_category_id',
                'ssc.name','ssc.slug','ssc.image','ssc.status','ssc.created_at',
                'c.name as category_name','sc.name as sub_category_name');
    
        if ($request->filled('category_id')) {
            $query->where('ssc.category_id', $request->category_id);
        }
    
        if ($request->filled('sub_category_id')) {
            $query->where('ssc.sub_category_id', $request->sub_category_id);
        }
    
        if ($request->filled('search')) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                $q->where('c.name', 'like', "%{$search}%")
                  ->orWhere('sc.name', 'like', "%{$search}%")
                  ->orWhere('ssc.name', 'like', "%{$search}%")
                  ->orWhere('ssc.slug', 'like', "%{$search}%");
            });
        }
    
        // $subSubCategories = $query->orderBy('ssc.id', 'desc')->get();
        $subSubCategories = $query
                ->orderBy('ssc.id', 'desc')
                ->paginate(10)
                ->withQueryString();
    
        $categories = DB::table('category')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
    
        $filterSubCategories = DB::table('sub_category')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'category_id']);
    
        return view('admin.sub_sub_category.index', compact(
            'subSubCategories','categories','filterSubCategories'));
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

    public function store(Request $request)
    {

        $request->validate([
            'category_id' => 'required|integer|exists:category,id',
            'sub_category_id' => 'required|integer|exists:sub_category,id',

            'name' => 'required|string|max:225',

            'description' => 'nullable|string',

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:5120'
            ],

            'image_alt' => 'nullable|string|max:255',

            'youtube_link' => 'nullable|string|max:255',

            'pdf' => 'nullable|file|mimes:pdf|max:10240',

            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:500',

            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',

            'og_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],

            'og_type' => 'nullable|string|max:100',
            'robots' => 'nullable|string|max:100',

            'status' => 'required|in:0,1',
        ]);


        $categoryId = (int) $request->category_id;
        $subCategoryId = (int) $request->sub_category_id;

        $name = trim($request->name);


        $validSubCategory = DB::table('sub_category')
            ->where('id', $subCategoryId)
            ->where('category_id', $categoryId)
            ->exists();


        if (!$validSubCategory) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Selected Sub Category does not belong to the selected Category.'
            ], 422);
        }


        $alreadyExists = DB::table('sub_sub_category')
            ->where('category_id', $categoryId)
            ->where('sub_category_id', $subCategoryId)
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [strtolower($name)]
            )
            ->exists();


        if ($alreadyExists) {

            return response()->json([
                'status' => false,
                'message' =>
                    'This Sub Sub Category already exists under the selected Sub Category.'
            ], 409);
        }


        $slug = $this->generateUniqueSlug($name);

        $imageName = null;


        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName =
                time() .
                '_' .
                uniqid() .
                '.' .
                $image->getClientOriginalExtension();


            $image->move(
                $this->imagePath(),
                $imageName
            );
        }

        $ogImageName = null;


        if ($request->hasFile('og_image')) {

            $ogImage = $request->file('og_image');

            $ogImageName =
                time() .
                '_og_' .
                uniqid() .
                '.' .
                $ogImage->getClientOriginalExtension();


            $ogImage->move(
                $this->imagePath(),
                $ogImageName
            );
        }


        $pdfName = null;


        if ($request->hasFile('pdf')) {

            $pdf = $request->file('pdf');

            $pdfName =
                time() .
                '_pdf_' .
                uniqid() .
                '.' .
                $pdf->getClientOriginalExtension();


            $pdf->move(
                $this->imagePath(),
                $pdfName
            );
        }


        $id = DB::table('sub_sub_category')->insertGetId([

            'category_id' =>
                $categoryId,

            'sub_category_id' =>
                $subCategoryId,

            'name' =>
                $name,

            'slug' =>
                $slug,

            'description' =>
                $request->description,

            'image' =>
                $imageName,

            'image_alt' =>
                $request->image_alt,

            'youtube_link' =>
                $request->youtube_link,

            'pdf' =>
                $pdfName,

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
                $request->og_type ?? 'website',

            'robots' =>
                $request->robots ?? 'index, follow',

            'status' =>
                (int) $request->status,

            'created_at' =>
                now(),

            'updated_at' =>
                now(),
        ]);


        return response()->json([
            'status' => true,
            'message' =>
                'Sub Sub Category added successfully.',
            'id' => $id,
            'slug' => $slug
        ]);
    }
    
    public function edit($id)
    {
        $subSubCategory = DB::table('sub_sub_category')
            ->where('id', $id)
            ->first();


        if (!$subSubCategory) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Sub Sub Category not found.'
            ], 404);
        }


        $data = (array) $subSubCategory;

        if (!empty($subSubCategory->image)) {

            $data['image'] =$this->imageUrl($subSubCategory->image);
        } else {

            $data['image'] = null;
        }

        if (!empty($subSubCategory->og_image)) {

            $data['og_image'] =
                $this->imageUrl($subSubCategory->og_image);
        } else {

            $data['og_image'] = null;
        }


        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }


    public function update(Request $request, $id)
    {


        $request->validate([
            'category_id' => 'required|integer|exists:category,id',
            'sub_category_id' => 'required|integer|exists:sub_category,id',

            'name' => 'required|string|max:225',

            'description' => 'nullable|string',

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:5120'
            ],

            'image_alt' => 'nullable|string|max:255',

            'youtube_link' => 'nullable|string|max:255',

            'pdf' => 'nullable|file|mimes:pdf|max:10240',

            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],
            'og_type' => 'nullable|string|max:100',
            'robots' => 'nullable|string|max:100',

            'status' => 'required|in:0,1',
        ]);


        $subSubCategory = DB::table('sub_sub_category')
            ->where('id', $id)
            ->first();


        if (!$subSubCategory) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Sub Sub Category not found.'
            ], 404);
        }


        $categoryId = (int) $request->category_id;
        $subCategoryId = (int) $request->sub_category_id;
        $name = trim($request->name);


        $validSubCategory = DB::table('sub_category')
            ->where('id', $subCategoryId)
            ->where('category_id', $categoryId)
            ->exists();


        if (!$validSubCategory) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Selected Sub Category does not belong to the selected Category.'
            ], 422);
        }


        $alreadyExists = DB::table('sub_sub_category')
            ->where('category_id', $categoryId)
            ->where('sub_category_id', $subCategoryId)
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [strtolower($name)]
            )
            ->where('id', '!=', $id)
            ->exists();


        if ($alreadyExists) {

            return response()->json([
                'status' => false,
                'message' =>
                    'This Sub Sub Category already exists under the selected Sub Category.'
            ], 409);
        }



        $slug = $this->generateUniqueSlug($name,$id);
        $imageName =$subSubCategory->image;


        if ($request->hasFile('image')) {

            $this->deleteImage($subSubCategory->image);

            $image =$request->file('image');


            $imageName =
                time() .
                '_' .
                uniqid() .
                '.' .
                $image->getClientOriginalExtension();

            $image->move($this->imagePath(),$imageName);
        }


        $ogImageName =$subSubCategory->og_image;



        if ($request->hasFile('og_image')) {

            $this->deleteImage($subSubCategory->og_image);

            $ogImage =$request->file('og_image');


            $ogImageName =
                time() .
                '_og_' .
                uniqid() .
                '.' .
                $ogImage->getClientOriginalExtension();


            $ogImage->move($this->imagePath(),$ogImageName);
        }


        $pdfName =$subSubCategory->pdf;


        if ($request->hasFile('pdf')) {

            $this->deleteImage($subSubCategory->pdf);

            $pdf =$request->file('pdf');


            $pdfName =
                time() .
                '_pdf_' .
                uniqid() .
                '.' .
                $pdf->getClientOriginalExtension();


            $pdf->move($this->imagePath(),$pdfName);
        }

        DB::table('sub_sub_category')
            ->where('id', $id)
            ->update([

                'category_id' =>
                    $categoryId,

                'sub_category_id' =>
                    $subCategoryId,

                'name' =>
                    $name,

                'slug' =>
                    $slug,

                'description' =>
                    $request->description,

                'image' =>
                    $imageName,

                'image_alt' =>
                    $request->image_alt,

                'youtube_link' =>
                    $request->youtube_link,

                'pdf' =>
                    $pdfName,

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
                    $request->og_type ?? 'website',

                'robots' =>
                    $request->robots ?? 'index, follow',

                'status' =>
                    (int) $request->status,

                'updated_at' =>
                    now(),
            ]);


        return response()->json([
            'status' => true,
            'message' =>
                'Sub Sub Category updated successfully.',
            'slug' => $slug
        ]);
    }

    public function destroy($id)
    {
        $subSubCategory = DB::table('sub_sub_category')
            ->where('id', $id)
            ->first();


        if (!$subSubCategory) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Sub Sub Category not found.'
            ], 404);
        }

        $this->deleteImage($subSubCategory->image);
        $this->deleteImage($subSubCategory->og_image);
        $this->deleteImage($subSubCategory->pdf);

        DB::table('sub_sub_category')
            ->where('id', $id)
            ->delete();


        return response()->json([
            'status' => true,
            'message' =>
                'Sub Sub Category deleted successfully.'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1'
        ]);


        $subSubCategory = DB::table('sub_sub_category')
            ->where('id', $id)
            ->first();


        if (!$subSubCategory) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Sub Sub Category not found.'
            ], 404);
        }


        DB::table('sub_sub_category')
            ->where('id', $id)
            ->update([
                'status' =>
                    (int) $request->status,

                'updated_at' =>
                    now(),
            ]);


        return response()->json([
            'status' => true,
            'message' =>
                'Status updated successfully.'
        ]);
    }
    public function export(Request $request)
    {
        $query = DB::table('sub_sub_category as ssc')
            ->leftJoin('category as c', 'c.id', '=', 'ssc.category_id')
            ->leftJoin('sub_category as sc', 'sc.id', '=', 'ssc.sub_category_id')
            ->select(
                'ssc.id',
                'ssc.category_id',
                'ssc.sub_category_id',
                'ssc.name',
                'ssc.slug',
                'ssc.image',
                'ssc.status',
                'ssc.created_at',
                'c.name as category_name',
                'sc.name as sub_category_name'
            );
    
        if ($request->filled('category_id')) {
            $query->where('ssc.category_id', $request->category_id);
        }
    
        if ($request->filled('sub_category_id')) {
            $query->where('ssc.sub_category_id', $request->sub_category_id);
        }
    
        if ($request->filled('search')) {
            $search = trim($request->search);
    
            $query->where(function ($q) use ($search) {
                $q->where('c.name', 'like', "%{$search}%")
                    ->orWhere('sc.name', 'like', "%{$search}%")
                    ->orWhere('ssc.name', 'like', "%{$search}%")
                    ->orWhere('ssc.slug', 'like', "%{$search}%");
            });
        }
    
        $fileName = 'sub_sub_categories_' . now()->format('Y-m-d_H-i-s') . '.csv';
    
        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');
    
            // Support UTF-8 text in Excel
            fwrite($file, "\xEF\xBB\xBF");
    
            fputcsv($file, [
                'ID',
                'Category ID',
                'Category Name',
                'Sub Category ID',
                'Sub Category Name',
                'Sub Sub Category Name',
                'Slug',
                'Image',
                'Status',
                'Created At',
            ]);
    
            $query->orderBy('ssc.id', 'asc')
                ->chunk(500, function ($records) use ($file) {
                    foreach ($records as $record) {
                        fputcsv($file, [
                            $record->id,
                            $record->category_id,
                            $record->category_name ?? '',
                            $record->sub_category_id,
                            $record->sub_category_name ?? '',
                            $record->name,
                            $record->slug,
                            $record->image ?? '',
                            $record->status == 1 ? 'Active' : 'Inactive',
                            $record->created_at ?? '',
                        ]);
                    }
                });
    
            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}