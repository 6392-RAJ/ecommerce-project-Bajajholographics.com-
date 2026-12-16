<?php

namespace App\Http\Controllers\Industry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IndustryController extends Controller
{

    private function industryImagePath()
    {
        return '/home/ospacinc/public_html/image/industry/';
    }


    private function industryImageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/industry/'
            . ltrim($image, '/');
    }

    public function index()
    {
        $industries = DB::table('industries')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.industry.index',compact('industries'));
    }


    public function store(Request $request)
    {
        $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255'
            ],

            'short_heading' => [
                'nullable',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'status' => [
                'required',
                'in:0,1'
            ],

        ]);


        $alreadyExists = DB::table('industries')
            ->whereRaw('LOWER(TRIM(name)) = ?',
                [strtolower(trim($request->name))]
            )->exists();


        if ($alreadyExists) {

            return response()->json([

                'status' => false,
                'message' =>'This industry is already saved.'

            ], 409);
        }


        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 2;


        while (DB::table('industries')
                ->where('slug', $slug)
                ->exists()) {

            $slug =$originalSlug .'-' .$counter;
            $counter++;
        }


        $imagePath =$this->industryImagePath();


        if (!file_exists($imagePath)) {
            mkdir($imagePath,0755,true);
        }


        $imageName = null;


        if ($request->hasFile('image')) {
            $image =$request->file('image');
            $imageName =time(). '_' . uniqid(). '_'
                . $image->getClientOriginalName();
            $image->move($imagePath,$imageName);
        }


        DB::table('industries')->insert([

            'name' =>trim($request->name),
            'icon' =>$request->icon,
            'image' =>$imageName,
            'slug' =>$slug,
            'short_heading' =>$request->short_heading,
            'description' =>$request->description,
            'status' =>$request->status,
            'created_at' =>now(),
            'updated_at' =>now(),

        ]);


        return response()->json([
            'status' => true,
            'message' =>'Industry added successfully.'

        ]);
    }


    public function edit($id)
    {
        $industry = DB::table('industries')
            ->where('id', $id)
            ->first();
    
        if (!$industry) {
            return response()->json([
                'message' => 'Industry not found.'
            ], 404);
        }
    
        return response()->json([
            'id' => $industry->id,
            'name' => $industry->name,
            'icon' => $industry->icon,
            'slug' => $industry->slug,
            'short_heading' => $industry->short_heading,
            'description' => $industry->description,
            'status' => $industry->status,
            'image_alt' => $industry->image_alt,
            'meta_title' => $industry->meta_title,
            'meta_description' => $industry->meta_description,
            'meta_keywords' => $industry->meta_keywords,
            'canonical_url' => $industry->canonical_url,
            'og_title' => $industry->og_title,
            'og_description' => $industry->og_description,
            'og_type' => $industry->og_type,
            'robots' => $industry->robots,
            'image_url' => $this->industryImageUrl($industry->image),
            'og_image_url' => $this->industryImageUrl($industry->og_image),
        ]);
    }


    public function update(Request $request, $id)
    {

        $industry = DB::table('industries')
            ->where('id', $id)
            ->first();

        $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255'
            ],

            'short_heading' => [
                'nullable',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'status' => [
                'required',
                'in:0,1'
            ],

        ]);


        $alreadyExists = DB::table('industries')
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                [strtolower(trim($request->name))]
            )
            ->where('id', '!=', $id)
            ->exists();


        if ($alreadyExists) {

            return response()->json([
                'status' => false,
                'message' =>'This industry is already saved.'

            ], 409);
        }


        $slug =Str::slug($request->name);
        $originalSlug =$slug;
        $counter = 2;


        while (DB::table('industries')
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()) {

            $slug =$originalSlug . '-' . $counter;
            $counter++;
        }


        $imagePath =$this->industryImagePath();
        if (!file_exists($imagePath)) {
            mkdir($imagePath,0755,true);
        }


        $data = [
            'name' =>trim($request->name),
            'icon' =>$request->icon,
            'short_heading' =>$request->short_heading,
            'description' =>$request->description,
            'status' =>$request->status,
            'updated_at' =>now(),

        ];


        $oldImage =$industry->image;




        if ($request->hasFile('image')) {

            $image =$request->file('image');
            $imageName = time() . '_' . uniqid(). '_' . $image->getClientOriginalName();
            $image->move($imagePath,$imageName);
            $data['image'] =$imageName;
        }


        DB::table('industries')
            ->where('id', $id)
            ->update($data);


        if ($request->hasFile('image')
            &&
            !empty($oldImage)) {
            $oldImagePath =$imagePath . $oldImage;

            if (file_exists($oldImagePath)
                && $oldImage != $data['image']) {
                unlink($oldImagePath);
            }
        }


        return response()->json([
            'status' => true,
            'message' =>'Industry updated successfully.'

        ]);
    }


    public function updateStatus(Request $request,$id) {

        $request->validate([
            'status' =>'required|in:0,1'
        ]);


        $industry =DB::table('industries')
                ->where('id', $id)
                ->first();


        if (!$industry) {
            return response()->json([
                'status' => false,
                'message' =>'Industry not found.'

            ], 404);
        }


        DB::table('industries')
            ->where('id', $id)
            ->update([
                'status' =>$request->status,
                'updated_at' =>now(),

            ]);


        return response()->json([

            'status' => true,
            'message' =>$request->status == 1
                    ? 'Industry activated successfully.'
                    : 'Industry deactivated successfully.'

        ]);
    }


    public function destroy($id)
    {

        $industry =
            DB::table('industries')
                ->where('id', $id)
                ->first();


        if (!$industry) {

            return response()->json([
                'status' => false,
                'message' =>'Industry not found.'

            ], 404);
        }


        if (!empty($industry->image)) {

            $imagePath =$this->industryImagePath() . $industry->image;


            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }


        DB::table('industries')
            ->where('id', $id)
            ->delete();


        return response()->json([
            'status' => true,
            'message' =>'Industry deleted successfully.'

        ]);
    }
}