<?php

namespace App\Http\Controllers\Master;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class SubCategoryController extends Controller
{
    
    public function index(Request $request)
    {
        $query = DB::table('sub_category')
            ->join('category', 'category.id', '=', 'sub_category.category_id')
            ->select(
                'sub_category.*',
                'category.name as category_name'
            );

        if ($request->filled('category_id')) {
            $query->where('sub_category.category_id', $request->category_id);
        }

        if ($request->filled('sub_category_id')) {
            $query->where('sub_category.id', $request->sub_category_id);
        }
    
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
    
            $query->where(function ($q) use ($search) {
                $q->where('category.name', 'like', '%' . $search . '%')
                  ->orWhere('sub_category.name', 'like', '%' . $search . '%')
                  ->orWhere('sub_category.slug', 'like', '%' . $search . '%');
            });
        }
    
        $subCategories = $query
            ->orderBy('sub_category.id', 'desc')
            ->paginate(10)
            ->withQueryString();
    
        $categories = DB::table('category')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);
    
        $filterSubCategories = DB::table('sub_category')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'category_id']);
    
        return view('admin.sub-category.index', compact(
            'subCategories',
            'categories',
            'filterSubCategories'
        ));
    }

    
    public function create()
    {
        $categories = DB::table('category')->where('status', 1)
                    ->orderBy('name', 'asc')->get();
        return view('admin.sub-category.create',compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
    
            'category_id' =>
                'required|exists:category,id',
    
            'name' =>
                'required|string|max:255',
    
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

    
        $alreadyExists = DB::table('sub_category')
            ->where('category_id', $request->category_id)
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [strtolower(trim($request->name))]
            )
            ->exists();
    
    
        if ($alreadyExists) {
    
            return response()->json([
                'status' => false,
                'message' =>
                    'This sub category is already saved under this category.'
            ], 409);
        }

    
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 2;
    
        
        while (DB::table('sub_category')
                ->where('slug', $slug)
                ->exists()) {
    
            $slug = $originalSlug . '-' . $counter;
    
            $counter++;
        }
    
        $data = [
            'category_id' =>$request->category_id,
            'name' =>trim($request->name),
            'slug' =>$slug,
            'description' =>$request->description,
            'image_alt' =>$request->image_alt,
            'meta_title' =>$request->meta_title,
            'youtube_link' => $request->youtube_link ?? '',
            'pdf' => null,
            'meta_description' =>$request->meta_description,
            'meta_keywords' =>$request->meta_keywords,
            'canonical_url' =>$request->canonical_url,
            'og_title' =>$request->og_title,
            'og_description' =>$request->og_description,
            'og_type' =>$request->og_type ?: 'website',
            'robots' =>$request->robots ?: 'index, follow',
            'status' =>$request->status,
            'created_at' =>now(),
            'updated_at' =>now(),
        ];
    
        $imagePath ='/home/ospacinc/public_html/image/sub_category/';

    
        if ($request->hasFile('image')) {
    
            $image =$request->file('image');
            $imageName =
                time() . '_' .
                Str::slug(pathinfo($image->getClientOriginalName(),
                        PATHINFO_FILENAME)) .'.' .$image->getClientOriginalExtension();
    
            $image->move($imagePath,$imageName);
            $data['image'] =$imageName;
        }
    
    
        if ($request->hasFile('og_image')) {
    
            $ogImage =$request->file('og_image');
    
            $ogImageName =
                time() . '_og_' .
                Str::slug(
                    pathinfo(
                        $ogImage->getClientOriginalName(),
                        PATHINFO_FILENAME
                    )
                ) .
                '.' .
                $ogImage->getClientOriginalExtension();
    
            $ogImage->move($imagePath,$ogImageName);
            $data['og_image'] =$ogImageName;
        }
    
        DB::table('sub_category')->insert($data);
    
        return response()->json([
            'status' =>true,
            'message' =>'Sub Category added successfully.',
    
        ]);
    }
    
    
    public function edit($id)
    {
        $subCategory = DB::table('sub_category')
            ->where('id', $id)->first();
    
        $categories = DB::table('category')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
    
        return view('admin.sub-category.edit',
            compact('subCategory', 'categories'));
    }
    
    
    public function update(Request $request, $id)
    {
    
        $subCategory = DB::table('sub_category')
            ->where('id', $id)->first();
    
        if (!$subCategory) {
    
            return response()->json([
                'status' => false,
                'message' => 'Sub Category not found.'
            ], 404);
        }
    
        $request->validate([
    
            'category_id' =>
                'required|exists:category,id',
    
            'name' =>
                'required|string|max:255',
    
            'description' =>
                'nullable|string',
            
            'youtube_link' => 'nullable|url|max:500',
            
            'pdf' => 'nullable|mimes:pdf|max:10240',
            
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
    
        $alreadyExists = DB::table('sub_category')
            ->where( 'category_id',$request->category_id)
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [strtolower(trim($request->name))]
            )
            ->where( 'id','!=',$id)
            ->exists();
    
    
        if ($alreadyExists) {
    
            return response()->json([
                'status' => false,
                'message' =>
                    'This sub category is already saved under this category.'
            ], 409);
        }
    
    
        $slug = Str::slug($request->name);
    
        $originalSlug = $slug;
        $counter = 2;
    
    
        while (DB::table('sub_category')
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()) {
    
            $slug =
                $originalSlug .
                '-' .
                $counter;
    
            $counter++;
        }
    
    
        $imagePath =
            '/home/ospacinc/public_html/image/sub_category/';
    
    
        $data = [
    
            'category_id' =>
                $request->category_id,
    
            'name' =>
                trim($request->name),
    
            'slug' =>
                $slug,
    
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
                $request->status,
    
            'updated_at' =>
                now(),
        ];
    
        if ($request->hasFile('image')) {
            $image = $request->file('image');
    
            $imageName =
                time() . '_' .
                Str::slug(
                    pathinfo(
                        $image->getClientOriginalName(),
                        PATHINFO_FILENAME
                    )
                ) .
                '.' .
                $image->getClientOriginalExtension();
    
            $image->move($imagePath,$imageName);
            $data['image'] =$imageName;
        }
    
        if ($request->hasFile('og_image')) {
    
            $ogImage = $request->file('og_image');
            $ogImageName = time() . '_og_' .
                Str::slug(pathinfo($ogImage->getClientOriginalName(),
                        PATHINFO_FILENAME)) .'.' .
                $ogImage->getClientOriginalExtension();
    
    
            $ogImage->move($imagePath,$ogImageName);
            $data['og_image'] = $ogImageName;
        }
    
        $updated = DB::table('sub_category')
            ->where('id', $id)
            ->update($data);
    
        if ($updated &&
            $request->hasFile('image') &&
            !empty($subCategory->image)) {
    
            $oldImagePath =$imagePath . $subCategory->image;
    
            if (file_exists($oldImagePath)) {
    
                unlink($oldImagePath);
            }
        }
    
        if (
            $updated &&
            $request->hasFile('og_image') &&
            !empty($subCategory->og_image)
        ) {
    
            $oldOgImagePath =
                $imagePath .
                $subCategory->og_image;
    
    
            if (
                file_exists($oldOgImagePath)
            ) {
    
                unlink(
                    $oldOgImagePath
                );
            }
        }

    
        return response()->json([
    
            'status' =>
                true,
    
            'message' =>
                'Sub Category updated successfully.'
        ]);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $subCategory = DB::table('sub_category')
            ->where('id', $id)
            ->first();
    
        if (!$subCategory) {
            return response()->json([
                'status' => false,
                'message' => 'Sub Category not found.'
            ], 404);
        }
    
        $request->validate([
            'status' => 'required|in:0,1'
        ]);
    
        DB::table('sub_category')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);
    
        return response()->json([
            'status' => true,
            'message' => $request->status == 1
                ? 'Sub Category activated successfully.'
                : 'Sub Category deactivated successfully.'
        ]);
    }
    
    public function destroy($id)
    {
        // Find sub category
        $subCategory = DB::table('sub_category')
            ->where('id', $id)
            ->first();
    
        // Check if sub category exists
        if (!$subCategory) {
    
            return response()->json([
                'status' => false,
                'message' => 'Sub Category not found.'
            ], 404);
        }

    
        $productCount = DB::table('products')
            ->where('sub_category_id', $id)
            ->count();
    
    
        if ($productCount > 0) {
    
            return response()->json([
                'status' => false,
                'message' =>
                    'This Sub Category cannot be deleted because '
                    . $productCount
                    . ' product(s) are attached to it.'
            ], 409);
        }
    
    
        $deleted = DB::table('sub_category')
            ->where('id', $id)
            ->delete();
    
    
        if (!$deleted) {
    
            return response()->json([
                'status' => false,
                'message' => 'Sub Category could not be deleted.'
            ], 500);
        }
    
    
        if (!empty($subCategory->image)) {
    
            $imagePath =
                '/home/ospacinc/public_html/images/sub_category/'
                . $subCategory->image;
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
    
        return response()->json([
            'status' => true,
            'message' => 'Sub Category deleted successfully.'
        ]);
    }
    public function export(Request $request)
    {
        $query = DB::table('sub_category')
            ->join('category', 'category.id', '=', 'sub_category.category_id')
            ->select(
                'sub_category.id',
                'sub_category.category_id',
                'category.name as category_name',
                'sub_category.name',
                'sub_category.slug',
                'sub_category.description',
                'sub_category.image',
                'sub_category.status',
                'sub_category.created_at',
                'sub_category.updated_at'
            );
    
        if ($request->filled('category_id')) {
            $query->where(
                'sub_category.category_id',
                $request->category_id
            );
        }
    
        if ($request->filled('sub_category_id')) {
            $query->where(
                'sub_category.id',
                $request->sub_category_id
            );
        }
    
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
    
            $query->where(function ($q) use ($search) {
                $q->where('category.name', 'like', "%{$search}%")
                    ->orWhere('sub_category.name', 'like', "%{$search}%")
                    ->orWhere('sub_category.slug', 'like', "%{$search}%");
            });
        }
    
        $fileName = 'sub_categories_' . now()->format('Y-m-d_H-i-s') . '.csv';
    
        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');
    
            fwrite($file, "\xEF\xBB\xBF");
    
            fputcsv($file, [
                'ID',
                'Category ID',
                'Category Name',
                'Sub Category Name',
                'Slug',
                'Description',
                'Image',
                'Status',
                'Created At',
                'Updated At',
            ]);
    
            $query->orderBy('sub_category.id')
                ->chunk(500, function ($subCategories) use ($file) {
                    foreach ($subCategories as $sub) {
                        fputcsv($file, [
                            $sub->id,
                            $sub->category_id,
                            $sub->category_name,
                            $sub->name,
                            $sub->slug,
                            strip_tags($sub->description ?? ''),
                            $sub->image ?? '',
                            $sub->status == 1 ? 'Active' : 'Inactive',
                            $sub->created_at ?? '',
                            $sub->updated_at ?? '',
                        ]);
                    }
                });
    
            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}   