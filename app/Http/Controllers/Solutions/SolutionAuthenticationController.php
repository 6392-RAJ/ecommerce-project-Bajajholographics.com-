<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\SolutionAuthentication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SolutionAuthenticationController extends Controller
{
    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/solution/authentication/';
    }

    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/') . '/solution/authentication/' . ltrim($image, '/');
    }



    public function index()
    {
        $authentications = SolutionAuthentication::latest()->get();

        return view(
            'admin.solutions.authentication',
            compact('authentications')
        );
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'category' =>
                'nullable|string|max:150',

            'title' =>
                'required|string|max:255',

            'slug' =>
                'nullable|string|max:255',

            'short_description' =>
                'nullable|string',

            'description' =>
                'nullable|string',

            'image' =>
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


        $slug = $request->filled('slug') ? Str::slug($request->slug)
                : Str::slug($request->title);


        if (SolutionAuthentication::where('slug',$slug)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'This slug already exists.'
            ], 422);
        }

        $folder = $this->imagePath();

        if (!File::exists($folder)) {

            File::makeDirectory($folder, 0755,true);
        }


        $imageName = null;


        if ($request->hasFile('image')) {

            $file = $request->file('image');


            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $file->getClientOriginalName();


            $file->move(
                $folder,
                $imageName
            );
        }


        $authentication =
            SolutionAuthentication::create([

                'category' =>
                    $request->category,

                'title' =>
                    $request->title,

                'slug' =>
                    $slug,

                'short_description' =>
                    $request->short_description,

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
                'Authentication solution added successfully.',

            'data' =>
                $authentication

        ]);
    }


    public function show($id)
    {
        $authentication =
            SolutionAuthentication::find($id);


        if (!$authentication) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Authentication solution not found.'

            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $authentication->id,

                'category' =>
                    $authentication->category,

                'title' =>
                    $authentication->title,

                'slug' =>
                    $authentication->slug,

                'short_description' =>
                    $authentication->short_description,

                'description' =>
                    $authentication->description,

                'image' =>
                    $authentication->image,

                'image_url' =>
                    $this->imageUrl(
                        $authentication->image
                    ),

                'image_alt' =>
                    $authentication->image_alt,

                'meta_title' =>
                    $authentication->meta_title,

                'meta_description' =>
                    $authentication->meta_description,

                'meta_keywords' =>
                    $authentication->meta_keywords,

                'canonical_url' =>
                    $authentication->canonical_url,

                'og_title' =>
                    $authentication->og_title,

                'og_description' =>
                    $authentication->og_description,

                'og_image' =>
                    $authentication->og_image,

                'og_type' =>
                    $authentication->og_type,

                'robots' =>
                    $authentication->robots,

                'status' =>
                    $authentication->status,

            ]

        ]);
    }


    public function update(Request $request,$id) {

        $authentication =SolutionAuthentication::find($id);
        if (!$authentication) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Authentication solution not found.'

            ], 404);
        }


        $validator = Validator::make($request->all(), [

            'category' =>
                'nullable|string|max:150',

            'title' =>
                'required|string|max:255',

            'slug' =>
                'nullable|string|max:255',

            'short_description' =>
                'nullable|string',

            'description' =>
                'nullable|string',

            'image' =>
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


        $slug = $request->filled('slug') ? Str::slug($request->slug)
                     : Str::slug($request->title);

        if (SolutionAuthentication::where('slug',$slug)->where('id','!=',$id)
            ->exists()) {

            return response()->json([
                'status' => false,

                'message' =>
                    'This slug already exists.'

            ], 422);
        }


        $data = [

            'category' =>
                $request->category,

            'title' =>
                $request->title,

            'slug' =>
                $slug,

            'short_description' =>
                $request->short_description,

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

        if ($request->hasFile('image')) {

            $folder =$this->imagePath();


            if (!File::exists($folder)) {

                File::makeDirectory(
                    $folder,
                    0755,
                    true
                );
            }
            if ($authentication->image &&
                File::exists($folder . $authentication->image)) {
                File::delete($folder . $authentication->image);
            }

            $file = $request->file('image');


            $imageName =time() . '_' . uniqid() . '_'
                . $file->getClientOriginalName();

            $file->move($folder,$imageName);
            $data['image'] = $imageName;

            $data['og_image'] = $imageName;
        }


        $authentication->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Authentication solution updated successfully.'

        ]);
    }

    public function status(Request $request,$id) {

        $authentication = SolutionAuthentication::find($id);


        if (!$authentication) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Authentication solution not found.'

            ], 404);
        }


        $request->validate([

            'status' =>
                'required|in:0,1'

        ]);


        $authentication->status =
            $request->status;


        $authentication->save();


        return response()->json([

            'status' => true,

            'message' =>
                'Status updated successfully.'

        ]);
    }

    public function destroy($id)
    {
        $authentication = SolutionAuthentication::find($id);

        if (!$authentication) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Authentication solution not found.'

            ], 404);
        }

        if ($authentication->image) {
            $image =$this->imagePath() . $authentication->image;
            if (File::exists($image)) {
                File::delete($image);
            }
        }


        $authentication->delete();
        return response()->json([
            'status' => true,
            'message' => 'Authentication solution deleted successfully.'

        ]);
    }
}