<?php

namespace App\Http\Controllers\Master;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('category');
    
        if ($request->filled('name')) {
            $query->where('name', $request->name);
        }
    
        if ($request->filled('search')) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }
    
        $categories = $query->orderBy('name', 'asc')->get();
    
        $categoryNames = DB::table('category')->orderBy('name', 'asc')->pluck('name');
    
        return view('admin.category.index', compact('categories','categoryNames'
        ));
    }
    
    public function create()
    {
        return view('admin.category.create');
    }
    
    public function store(Request $request)
    {
       //dd($request->all());
       $request->validate([
           'name'=>'required|string|max:255',
           'slug'=>'required|string|max:255',
        //   'image'=>'nullable|image|mimes:png,jpg,jpeg|max:5120'
           ]);
           
            // $imageName = null;

            // $imagePath = '/home/bajajholographic/public_html/test_holographic/image/category';

            // if ($request->hasFile('image')) {
            
            //     $imageName = time() . '_' .
            //         $request->file('image')->getClientOriginalName();
            //     $request->file('image')->move($imagePath,$imageName);
            // }
            $save = DB::table('category')->insert([
                'name'        => $request->name,
                'slug'        => $request->slug,
                'icon'        => $request->icon,
                // 'image'       => $imageName
            ]);
            ///dd($save);
            
            return response()->json([
                'status' => $save,
                'message' => $save
                    ? 'Category added successfully.'
                    : 'Category could not be added.',
            ]);
            
    }
    
    public function edit($id)
    {
        $category = DB::table('category')->where('id', $id)->first();
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = DB::table('category')
            ->where('id', $id)
            ->first();
    
        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found.',
            ], 404);
        }
    
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            // 'image' => 'nullable|image|mimes:png,jpg,jpeg|max:5120',
        ]);
    
       
        $data = [
            'name' => $request->name,
            'slug' => $request->slug,
            'icon' => $request->icon,
            ];
    
        // $oldImage = $category->image;
        // $imagePath = '/home/bajajholographic/public_html/test_holographic/image/category/';
    
        // if ($request->hasFile('image')) {
    
        //     $image = $request->file('image');
        //     $imageName = time() . '_' . $image->getClientOriginalName();
        //     $image->move($imagePath, $imageName);
        //     $data['image'] = $imageName;
        // }
    
        $updated = DB::table('category')->where('id', $id)->update($data);
    
        // if ($updated && $request->hasFile('image') && !empty($oldImage)) {
        //     $oldImagePath = $imagePath . $oldImage;
        //     if (file_exists($oldImagePath)) {
        //         unlink($oldImagePath);
        //     }
        // }
    
        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully.',
        ]);
    }
    
    public function destroy($id)
    {
        $category = DB::table('category')->where('id', $id)->first();
        $deleted = DB::table('category')->where('id', $id)->delete();
        
        if (!$deleted) {
            return response()->json([
                'status' => false,
                'message' => 'Category could not be deleted.'
            ], 500);
        }
        
        if (!empty($category->image)) {
            $imagePath ='/home/ospacinc/public_html/image/category/'. $category->image;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully.'
        ]);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $category = DB::table('category')
            ->where('id', $id)
            ->first();
    
        if (!$category) {
    
            return response()->json([
                'status' => false,
                'message' => 'Category not found.'
            ], 404);
        }
    
    
        $request->validate([
            'status' => 'required|in:0,1'
        ]);
    
    
        DB::table('category')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);
    
    
        return response()->json([
            'status' => true,
            'message' => $request->status == 1
                ? 'Category activated successfully.'
                : 'Category deactivated successfully.'
        ]);
    }
   
}   