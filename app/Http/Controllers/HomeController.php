<?php

namespace App\Http\Controllers;


use App\Models\HomeBanner;
use App\Models\InfrastructureSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{

    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/home/banner/';
    }



    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/') . '/home/banner/'
            . ltrim($image, '/');
    }


    public function index()
    {
        $banners = HomeBanner::latest()->get();
        return view('admin.home.banner',compact('banners'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'small_heading' =>
                'nullable|string|max:255',

            'heading' =>
                'required|string|max:255',

            'highlight_text' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'banner' =>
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



        $folder = $this->imagePath();

        if (!File::exists($folder)) {

            File::makeDirectory(
                $folder,
                0755,
                true
            );
        }



        $imageName = null;

        if ($request->hasFile('banner')) {

            $file = $request->file('banner');

            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $file->getClientOriginalName();

            $file->move($folder,$imageName);
        }



        $banner = HomeBanner::create([

            'small_heading' =>
                $request->small_heading,

            'heading' =>
                $request->heading,

            'highlight_text' =>
                $request->highlight_text,

            'description' =>
                $request->description,

            'banner' =>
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
                'Home banner added successfully.',

            'data' => [

                'id' =>
                    $banner->id,

                'image_url' =>
                    $this->imageUrl(
                        $banner->banner
                    )

            ]

        ]);
    }


    public function show($id)
    {
        $banner = HomeBanner::find($id);


        if (!$banner) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Home banner not found.'

            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $banner->id,

                'small_heading' =>
                    $banner->small_heading,

                'heading' =>
                    $banner->heading,

                'highlight_text' =>
                    $banner->highlight_text,

                'description' =>
                    $banner->description,

                'banner' =>
                    $banner->banner,

                'banner_url' =>
                    $this->imageUrl(
                        $banner->banner
                    ),

                'image_alt' =>
                    $banner->image_alt,


                'meta_title' =>
                    $banner->meta_title,

                'meta_description' =>
                    $banner->meta_description,

                'meta_keywords' =>
                    $banner->meta_keywords,

                'canonical_url' =>
                    $banner->canonical_url,

                'og_title' =>
                    $banner->og_title,

                'og_description' =>
                    $banner->og_description,

                'og_image' =>
                    $banner->og_image,

                'og_type' =>
                    $banner->og_type,

                'robots' =>
                    $banner->robots,

                'status' =>
                    $banner->status,
            ]

        ]);
    }

    public function update(Request $request,$id) {

        $banner =HomeBanner::find($id);


        if (!$banner) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Home banner not found.'

            ], 404);
        }


        $validator = Validator::make($request->all(), [

            'small_heading' =>
                'nullable|string|max:255',

            'heading' =>
                'required|string|max:255',

            'highlight_text' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',


            'banner' =>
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



        $data = [

            'small_heading' =>
                $request->small_heading,

            'heading' =>
                $request->heading,

            'highlight_text' =>
                $request->highlight_text,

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


        if ($request->hasFile('banner')) {
            $folder = $this->imagePath();

            if (!File::exists($folder)) {
                File::makeDirectory($folder,0755,true);
            }



            if ($banner->banner) {

                $oldImage =$folder . $banner->banner;


                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }


            $file = $request->file('banner');

            $imageName =
                time()
                . '_'
                . uniqid()
                . '_'
                . $file->getClientOriginalName();

            $file->move($folder,$imageName);
            $data['banner'] =$imageName;
            $data['og_image'] =$imageName;
        }


        $banner->update($data);
        return response()->json([

            'status' => true,

            'message' =>
                'Home banner updated successfully.'

        ]);
    }

    public function status(Request $request,$id) {

        $banner =HomeBanner::find($id);

        if (!$banner) {
            return response()->json([
                'status' => false,
                'message' =>'Home banner not found.'

            ], 404);
        }


        $validator =Validator::make($request->all(),[
                        'status' =>
                        'required|in:0,1'
                    ]);


        if ($validator->fails()) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Invalid status.'

            ], 422);
        }

        $banner->status = $request->status;
        $banner->save();

        return response()->json([

            'status' => true,

            'message' =>
                'Home banner status updated successfully.'

        ]);
    }


    public function destroy($id)
    {
        $banner = HomeBanner::find($id);
        if (!$banner) {

            return response()->json([
                'status' => false,
                'message' =>'Home banner not found.'
            ], 404);
        }


        if ($banner->banner) {
            $image = $this->imagePath() . $banner->banner;
            if (File::exists($image)) {
                File::delete($image);
            }
        }
        $banner->delete();
        return response()->json([
            'status' => true,
            'message' => 'Home banner deleted successfully.'

        ]);
    }
    
    // infrastructure data below
    
    private function infrastructureImagePath()
    {
        return '/home/bajajholographic/public_html/image/infrastructure/';
    }



    private function infrastructureImageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/'). '/infrastructure/'
            . ltrim($image, '/');
    }


    public function infrastructureIndex()
    {
        $sliders = InfrastructureSlider::latest()->get();
        return view('admin.home.infrastructure',compact('sliders'));
    }
    
    public function infrastructureStore(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'main_heading' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' =>'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_alt' =>'nullable|string|max:255',
            'meta_title' =>'nullable|string|max:255',
            'meta_description' =>'nullable|string',
            'meta_keywords' =>'nullable|string',
            'canonical_url' =>'nullable|url|max:500',
            'og_title' =>'nullable|string|max:255',
            'og_description' =>'nullable|string',
            'robots' =>'nullable|string|max:100',
            'status' =>'required|in:0,1',
        ]);


        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => 'Please correct the errors.',
                'errors' => $validator->errors()
            ], 422);
        }

        $folder = $this->infrastructureImagePath();
        if (!File::exists($folder)) {
            File::makeDirectory($folder,0755,true);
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

            $file->move($folder,$imageName);
        }


        $slider = InfrastructureSlider::create([

            'main_heading' =>$request->main_heading,
            'heading' =>$request->heading,
            'short_description' =>
                $request->short_description,
            'image' =>$imageName,
            'image_alt' =>$request->image_alt,
            'meta_title' =>$request->meta_title,
            'meta_description' =>$request->meta_description,
            'meta_keywords' =>$request->meta_keywords,
            'canonical_url' =>$request->canonical_url,
            'og_title' =>$request->og_title ?: $request->meta_title,
            'og_description' =>$request->og_description ?: $request->meta_description,
            'og_image' =>$imageName,
            'robots' =>$request->robots ?: 'index, follow',
            'status' =>$request->status,
        ]);


        return response()->json([

            'status' => true,
            'message' =>
                'Infrastructure slider added successfully.',

            'data' => $slider

        ]);
    }


    public function infrastructureShow($id)
    {
        $slider =
            InfrastructureSlider::find($id);


        if (!$slider) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Infrastructure slider not found.'

            ], 404);
        }


        return response()->json([

            'status' => true,

            'data' => [

                'id' =>
                    $slider->id,

                'main_heading' =>
                    $slider->main_heading,

                'heading' =>
                    $slider->heading,

                'short_description' =>
                    $slider->short_description,

                'image' =>
                    $slider->image,

                'image_url' =>
                    $this->infrastructureImageUrl($slider->image),

                'image_alt' =>
                    $slider->image_alt,

                'meta_title' =>
                    $slider->meta_title,

                'meta_description' =>
                    $slider->meta_description,

                'meta_keywords' =>
                    $slider->meta_keywords,

                'canonical_url' =>
                    $slider->canonical_url,

                'og_title' =>
                    $slider->og_title,

                'og_description' =>
                    $slider->og_description,

                'og_image' =>
                    $slider->og_image,

                'robots' =>
                    $slider->robots,

                'status' =>
                    $slider->status,
            ]

        ]);
    }


    public function infrastructureUpdate(Request $request,$id) {

        $slider =
            InfrastructureSlider::find($id);


        if (!$slider) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Infrastructure slider not found.'

            ], 404);
        }


        $validator = Validator::make($request->all(), [

            'main_heading' =>
                'required|string|max:255',

            'heading' =>
                'required|string|max:255',

            'short_description' =>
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


        $data = [

            'main_heading' =>
                $request->main_heading,

            'heading' =>
                $request->heading,

            'short_description' =>
                $request->short_description,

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

            $folder =
                $this->infrastructureImagePath();


            if (!File::exists($folder)) {

                File::makeDirectory(
                    $folder,
                    0755,
                    true
                );
            }


            if ($slider->image) {

                $oldImage =
                    $folder . $slider->image;


                if (File::exists($oldImage)) {

                    File::delete($oldImage);
                }
            }


            $file =
                $request->file('image');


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


            $data['image'] =
                $imageName;


            $data['og_image'] =
                $imageName;
        }

        $slider->update($data);


        return response()->json([

            'status' => true,

            'message' =>
                'Infrastructure slider updated successfully.'

        ]);
    }


    public function infrastructureStatus(Request $request,$id) {

        $slider =
            InfrastructureSlider::find($id);


        if (!$slider) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Infrastructure slider not found.'

            ], 404);
        }


        $request->validate([

            'status' =>
                'required|in:0,1'

        ]);


        $slider->status =
            $request->status;


        $slider->save();


        return response()->json([

            'status' => true,

            'message' =>
                'Status updated successfully.'

        ]);
    }

    public function infrastructureDestroy($id)
    {
        $slider =
            InfrastructureSlider::find($id);


        if (!$slider) {

            return response()->json([

                'status' => false,

                'message' =>
                    'Infrastructure slider not found.'

            ], 404);
        }


        if ($slider->image) {

            $image =
                $this->infrastructureImagePath()
                . $slider->image;


            if (File::exists($image)) {

                File::delete($image);
            }
        }


        $slider->delete();


        return response()->json([

            'status' => true,

            'message' =>
                'Infrastructure slider deleted successfully.'

        ]);
    }
    
    
    // public function expertiseindex(){
    //     echo 'okkk';
    // }
}