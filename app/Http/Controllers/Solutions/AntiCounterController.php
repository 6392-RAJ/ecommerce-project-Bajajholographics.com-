<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\AntiBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AntiCounterController extends Controller
{
    
    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/solution/anticounter/banner/';
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $banners = AntiBanner::latest()->get();

        return view('admin.solutions.banner',compact('banners'));
    }


    public function store(Request $request)
    {
        $request->validate([

            'heading' =>
                'required|string|max:255',

            'banner' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' =>
                'required|string',

            // SEO
            'meta_title' =>
                'nullable|string|max:255',

            'meta_description' =>
                'nullable|string',

            'meta_keywords' =>
                'nullable|string',

            'canonical_url' =>
                'nullable|string|max:500',

            // OG
            'og_title' =>
                'nullable|string|max:255',

            'og_description' =>
                'nullable|string',

            'og_type' =>
                'nullable|string|max:50',

            // Robots
            'robots' =>
                'nullable|string|max:100',

        ]);


        $data = [

            'heading' =>
                $request->heading,

            'description' =>
                $request->description,

            // SEO
            'meta_title' =>
                $request->meta_title,

            'meta_description' =>
                $request->meta_description,

            'meta_keywords' =>
                $request->meta_keywords,

            'canonical_url' =>
                $request->canonical_url,

            // OG
            'og_title' =>
                $request->og_title,

            'og_description' =>
                $request->og_description,

            'og_type' =>
                $request->og_type ?? 'website',

            // Robots
            'robots' =>
                $request->robots ?? 'index, follow',

        ];


        if ($request->hasFile('banner')) {

            $file =
                $request->file('banner');

            $filename =
                time() . '_' .
                uniqid() . '_' .
                $file->getClientOriginalName();

            $folder =
                $this->imagePath();


            if (!File::exists($folder)) {

                File::makeDirectory(
                    $folder,
                    0755,
                    true
                );
            }


            $file->move(
                $folder,
                $filename
            );


            $data['banner'] =
                '/solution/anticounter/banner/' . $filename;



            $data['og_image'] =
                '/solution/anticounter/banner/' . $filename;
        }


        AntiBanner::create($data);


        return redirect()
            ->route('anti.banner')
            ->with(
                'success',
                'Banner added successfully!'
            );
    }


    public function update(
        Request $request,
        $id
    ) {

        $banner =
            AntiBanner::findOrFail($id);


        $request->validate([

            'heading' =>
                'required|string|max:255',

            'banner' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' =>
                'required|string',

            // SEO
            'meta_title' =>
                'nullable|string|max:255',

            'meta_description' =>
                'nullable|string',

            'meta_keywords' =>
                'nullable|string',

            'canonical_url' =>
                'nullable|string|max:500',

            // OG
            'og_title' =>
                'nullable|string|max:255',

            'og_description' =>
                'nullable|string',

            'og_type' =>
                'nullable|string|max:50',

            // Robots
            'robots' =>
                'nullable|string|max:100',

        ]);


        $data = [

            'heading' =>
                $request->heading,

            'description' =>
                $request->description,

            // SEO
            'meta_title' =>
                $request->meta_title,

            'meta_description' =>
                $request->meta_description,

            'meta_keywords' =>
                $request->meta_keywords,

            'canonical_url' =>
                $request->canonical_url,

            // OG
            'og_title' =>
                $request->og_title,

            'og_description' =>
                $request->og_description,

            'og_type' =>
                $request->og_type ?? 'website',

            // Robots
            'robots' =>
                $request->robots ?? 'index, follow',

        ];


        /*
        |--------------------------------------------------------------------------
        | NEW BANNER
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('banner')) {

            /*
            | Delete old image
            */

            if ($banner->banner) {

                $oldImage =
                    $this->imagePath() .
                    basename($banner->banner);


                if (File::exists($oldImage)) {

                    File::delete($oldImage);
                }
            }


            /*
            | Upload new image
            */

            $file =
                $request->file('banner');


            $filename =
                time() . '_' .
                uniqid() . '_' .
                $file->getClientOriginalName();


            $folder =
                $this->imagePath();


            if (!File::exists($folder)) {

                File::makeDirectory(
                    $folder,
                    0755,
                    true
                );
            }


            $file->move(
                $folder,
                $filename
            );


            $data['banner'] =
                '/solution/banner/' . $filename;


            /*
            | Automatically update OG image
            */

            $data['og_image'] =
                '/solution/banner/' . $filename;
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        $banner->update($data);


        return redirect()
            ->route('anti.banner')
            ->with(
                'success',
                'Banner updated successfully!'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $banner =
            AntiBanner::findOrFail($id);


        if ($banner->banner) {

            $image =
                $this->imagePath() .
                basename($banner->banner);


            if (File::exists($image)) {

                File::delete($image);
            }
        }


        $banner->delete();


        return redirect()
            ->route('anti.banner')
            ->with(
                'success',
                'Banner deleted successfully!'
            );
    }
}