<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\SolutionHologram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class SolutionHologramController extends Controller
{

    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/solution/anticounter/holograms/';
    }


    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/solution/anticounter/holograms/'
            . ltrim($image, '/');
    }


    public function index()
    {
        $solutions = SolutionHologram::latest()->get();
        return view('admin.solutions.hologram',compact('solutions'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [

                'category' =>
                    'nullable|string|max:150',

                'badge' =>
                    'nullable|string|max:100',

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

                'button_text' =>
                    'nullable|string|max:150',

                'button_url' =>
                    'nullable|string|max:500',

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

                'robots' =>
                    'nullable|string|max:100',

                'status' =>
                    'required|in:0,1',

            ]
        );


        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => 'Please correct the following errors.',
                'errors' => $validator->errors()
            ], 422);
        }


        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->title);


        if (SolutionHologram::where('slug',$slug)->exists()) {

            return response()->json(['status' => false,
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


        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $imageName =
                time() .
                '_' .
                uniqid() .
                '_' .
                $file->getClientOriginalName();

            $file->move($folder,$imageName);
        }


        $solution = SolutionHologram::create([

            'category' =>
                $request->category,

            'badge' =>
                $request->badge,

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

            'button_text' =>
                $request->button_text
                ?: 'View Technical Specs',

            'button_url' =>
                $request->button_url,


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
                'Solution added successfully.',

            'data' =>
                $solution

        ]);
    }


    public function show($id)
    {
        $solution =
            SolutionHologram::find($id);


        if (!$solution) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Solution not found.'

            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $solution->id,

                'category' =>
                    $solution->category,

                'badge' =>
                    $solution->badge,

                'title' =>
                    $solution->title,

                'slug' =>
                    $solution->slug,

                'short_description' =>
                    $solution->short_description,

                'description' =>
                    $solution->description,

                'image' =>
                    $solution->image,

                'image_url' =>
                    $this->imageUrl(
                        $solution->image
                    ),

                'button_text' =>
                    $solution->button_text,

                'button_url' =>
                    $solution->button_url,


                'meta_title' =>
                    $solution->meta_title,

                'meta_description' =>
                    $solution->meta_description,

                'meta_keywords' =>
                    $solution->meta_keywords,

                'canonical_url' =>
                    $solution->canonical_url,


                'og_title' =>
                    $solution->og_title,

                'og_description' =>
                    $solution->og_description,

                'og_image' =>
                    $solution->og_image,

                'og_type' =>
                    $solution->og_type,


                'robots' =>
                    $solution->robots,

                'status' =>
                    $solution->status,

            ]

        ]);
    }

    public function update(Request $request,$id) {

        $solution =
            SolutionHologram::find($id);


        if (!$solution) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Solution not found.'

            ], 404);
        }


        $validator = Validator::make(
            $request->all(),
            [

                'category' =>
                    'nullable|string|max:150',

                'badge' =>
                    'nullable|string|max:100',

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

                'button_text' =>
                    'nullable|string|max:150',

                'button_url' =>
                    'nullable|string|max:500',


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

                'robots' =>
                    'nullable|string|max:100',

                'status' =>
                    'required|in:0,1',

            ]
        );


        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' =>
                    'Please correct the following errors.',

                'errors' =>
                    $validator->errors()

            ], 422);
        }


        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        if (SolutionHologram::where('slug',$slug)
            ->where('id','!=',$id)->exists()) {

            return response()->json([
                'status' => false,
                'message' =>
                    'This slug already exists.'
            ], 422);
        }

        $data = [

            'category' =>
                $request->category,

            'badge' =>
                $request->badge,

            'title' =>
                $request->title,

            'slug' =>
                $slug,

            'short_description' =>
                $request->short_description,

            'description' =>
                $request->description,

            'button_text' =>
                $request->button_text
                ?: 'View Technical Specs',

            'button_url' =>
                $request->button_url,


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

            $folder =
                $this->imagePath();

            if ($solution->image &&
                File::exists($folder .$solution->image)) {
                File::delete($folder .$solution->image);
            }

            $file =$request->file('image');


            $imageName =
                time() .
                '_' .
                uniqid() .
                '_' .
                $file->getClientOriginalName();


            $file->move(
                $folder,
                $imageName
            );


            $data['image'] =
                $imageName;


            $data['og_image'] =
                $imageName;
        }


        $solution->update($data);


        return response()->json([

            'status' => true,

            'message' =>
                'Solution updated successfully.'

        ]);
    }


    public function status(Request $request,$id) {

        $solution =
            SolutionHologram::find($id);


        if (!$solution) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Solution not found.'

            ], 404);
        }


        $solution->status =
            $request->status;

        $solution->save();


        return response()->json([

            'status' => true,

            'message' =>
                'Status updated successfully.'

        ]);
    }

    public function destroy($id)
    {
        $solution =
            SolutionHologram::find($id);


        if (!$solution) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Solution not found.'

            ], 404);
        }


        if ($solution->image) {

            $image =
                $this->imagePath() .
                $solution->image;


            if (File::exists($image)) {

                File::delete($image);
            }
        }


        $solution->delete();


        return response()->json([

            'status' => true,

            'message' =>
                'Solution deleted successfully.'

        ]);
    }
}