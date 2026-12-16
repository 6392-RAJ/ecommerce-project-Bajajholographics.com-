<?php

namespace App\Http\Controllers\Industry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; 

class SuccessStoryController extends Controller
{

    private function imagePath()
    {
        return '/home/ospacinc/public_html/image/industry/success-stories/';
    }


    private function imageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/industry/success-stories/'
            . ltrim($image, '/');
    }

    public function index()
    {
        $industries = DB::table('industries')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        $stories = DB::table('industry_success_stories as stories')
            ->leftJoin(
                'industries',
                'industries.id',
                '=',
                'stories.industry_id'
            )
            ->select(
                'stories.*',
                'industries.name as industry_name'
            )
            ->orderBy('stories.sort_order')
            ->orderByDesc('stories.id')
            ->get();

        return view(
            'admin.industry.success-story',
            compact('industries', 'stories')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'industry_id' => 'required|exists:industries,id',

            'small_heading' => 'nullable|string|max:255',

            'heading' => 'required|string|max:255',

            'description' => 'nullable|string',

            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

            'stat1_value' => 'nullable|string|max:100',
            'stat1_label' => 'nullable|string|max:100',

            'stat2_value' => 'nullable|string|max:100',
            'stat2_label' => 'nullable|string|max:100',

            'client_name' => 'nullable|string|max:255',

            'client_designation' => 'nullable|string|max:255',

            'status' => 'required|in:0,1',

            'sort_order' => 'nullable|integer|min:0',
        ]);

        $alreadyExists = DB::table('industry_success_stories')
            ->where('industry_id', $request->industry_id)
            ->whereRaw(
                'LOWER(TRIM(heading)) = ?',
                [strtolower(trim($request->heading))]
            )
            ->exists();


        if ($alreadyExists) {

            return response()->json([
                'message' =>
                    'This success story already exists for this industry.'
            ], 409);
        }

        $imageName = null;


        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName =
                time() . '_' .
                uniqid() . '_' .
                $image->getClientOriginalName();

            $image->move(
                $this->imagePath(),
                $imageName
            );
        }

        $id = DB::table('industry_success_stories')
            ->insertGetId([

                'industry_id' =>
                    $request->industry_id,

                'small_heading' =>
                    $request->small_heading,

                'heading' =>
                    $request->heading,

                'description' =>
                    $request->description,

                'image' =>
                    $imageName,

                'stat1_value' =>
                    $request->stat1_value,

                'stat1_label' =>
                    $request->stat1_label,

                'stat2_value' =>
                    $request->stat2_value,

                'stat2_label' =>
                    $request->stat2_label,

                'client_name' =>
                    $request->client_name,

                'client_designation' =>
                    $request->client_designation,

                'status' =>
                    $request->status,

                'sort_order' =>
                    $request->sort_order ?? 0,

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),
            ]);


        return response()->json([

            'success' => true,

            'message' =>
                'Success story added successfully.',

            'id' => $id

        ]);
    }


    public function edit($id)
    {
        $story = DB::table('industry_success_stories')
            ->where('id', $id)
            ->first();


        if (!$story) {

            return response()->json([
                'message' =>
                    'Success story not found.'
            ], 404);
        }


        return response()->json([

            'id' =>
                $story->id,

            'industry_id' =>
                $story->industry_id,

            'small_heading' =>
                $story->small_heading,

            'heading' =>
                $story->heading,

            'description' =>
                $story->description,

            'image' =>
                $story->image,

            'image_url' =>
                $this->imageUrl($story->image),

            'stat1_value' =>
                $story->stat1_value,

            'stat1_label' =>
                $story->stat1_label,

            'stat2_value' =>
                $story->stat2_value,

            'stat2_label' =>
                $story->stat2_label,

            'client_name' =>
                $story->client_name,

            'client_designation' =>
                $story->client_designation,

            'status' =>
                $story->status,

            'sort_order' =>
                $story->sort_order,

        ]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'industry_id' => 'required|exists:industries,id',

            'small_heading' => 'nullable|string|max:255',

            'heading' => 'required|string|max:255',

            'description' => 'nullable|string',

            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

            'stat1_value' => 'nullable|string|max:100',
            'stat1_label' => 'nullable|string|max:100',

            'stat2_value' => 'nullable|string|max:100',
            'stat2_label' => 'nullable|string|max:100',

            'client_name' => 'nullable|string|max:255',

            'client_designation' => 'nullable|string|max:255',

            'status' => 'required|in:0,1',

            'sort_order' => 'nullable|integer|min:0',
        ]);


        $story = DB::table('industry_success_stories')
            ->where('id', $id)
            ->first();


        if (!$story) {

            return response()->json([
                'message' =>
                    'Success story not found.'
            ], 404);
        }


        $alreadyExists = DB::table('industry_success_stories')
            ->where('industry_id', $request->industry_id)
            ->whereRaw(
                'LOWER(TRIM(heading)) = ?',
                [strtolower(trim($request->heading))]
            )
            ->where('id', '!=', $id)
            ->exists();


        if ($alreadyExists) {

            return response()->json([
                'message' =>
                    'This success story already exists for this industry.'
            ], 409);
        }


        $oldImage =
            $story->image;

        $newImage =
            $oldImage;


        if ($request->hasFile('image')) {

            $image =
                $request->file('image');


            $newImage =
                time() . '_' .
                uniqid() . '_' .
                $image->getClientOriginalName();


            $image->move(
                $this->imagePath(),
                $newImage
            );
        }


        DB::table('industry_success_stories')
            ->where('id', $id)
            ->update([

                'industry_id' =>
                    $request->industry_id,

                'small_heading' =>
                    $request->small_heading,

                'heading' =>
                    $request->heading,

                'description' =>
                    $request->description,

                'image' =>
                    $newImage,

                'stat1_value' =>
                    $request->stat1_value,

                'stat1_label' =>
                    $request->stat1_label,

                'stat2_value' =>
                    $request->stat2_value,

                'stat2_label' =>
                    $request->stat2_label,

                'client_name' =>
                    $request->client_name,

                'client_designation' =>
                    $request->client_designation,

                'status' =>
                    $request->status,

                'sort_order' =>
                    $request->sort_order ?? 0,

                'updated_at' =>
                    now(),
            ]);


        if (
            $request->hasFile('image') &&
            $oldImage &&
            file_exists(
                $this->imagePath() . $oldImage
            )
        ) {

            unlink(
                $this->imagePath() . $oldImage
            );
        }


        return response()->json([

            'success' => true,

            'message' =>
                'Success story updated successfully.'

        ]);
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1'
        ]);


        $updated =
            DB::table('industry_success_stories')
                ->where('id', $id)
                ->update([

                    'status' =>
                        $request->status,

                    'updated_at' =>
                        now()

                ]);


        if (!$updated) {

            return response()->json([
                'message' =>
                    'Unable to update status.'
            ], 404);
        }


        return response()->json([

            'success' => true,

            'message' =>
                'Status updated successfully.'

        ]);
    }


    public function destroy($id)
    {
        $story =
            DB::table('industry_success_stories')
                ->where('id', $id)
                ->first();


        if (!$story) {

            return response()->json([
                'message' =>
                    'Success story not found.'
            ], 404);
        }


        if (
            $story->image &&
            file_exists(
                $this->imagePath() .
                $story->image
            )
        ) {

            unlink(
                $this->imagePath() .
                $story->image
            );
        }


        DB::table('industry_success_stories')
            ->where('id', $id)
            ->delete();


        return response()->json([

            'success' => true,

            'message' =>
                'Success story deleted successfully.'

        ]);
    }
}