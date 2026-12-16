<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\SolutionPage;
use App\Models\SolutionBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SolutionController extends Controller
{
    
    private function bannerImagePath()
    {
        return '/home/ospacinc/public_html/image/solution/';
    }
    
    
    private function bannerImageUrl($image)
    {
        if (!$image) {
            return null;
        }
    
        return rtrim(env('FRONTEND_URL'), '/')
            . '/solution/'
            . ltrim($image, '/');
    }
    
    public function index()
    {
        $solutions = SolutionPage::orderBy('id')->get();
        return view('admin.solutions.index',compact('solutions'));
    }

    public function store(Request $request)
    {
       
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'heading' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);
    
        $name = trim($request->name);
    
        $exists = SolutionPage::whereRaw(
            'LOWER(TRIM(name)) = ?',
            [strtolower($name)])->exists();
    
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Solution "' . $name . '" already exists.'
            ], 409);
        }
    
        $slug = \Illuminate\Support\Str::slug($name);
    
        $originalSlug = $slug;
        $counter = 1;
    
        while (SolutionPage::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $imageName = null;
    
        if ($request->hasFile('image')) {
    
            $image = $request->file('image');
    
            $imageName = time()
                . '_solution_'
                . uniqid()
                . '.'
                . $image->getClientOriginalExtension();
    
            $image->move('/home/bajajholographic/public_html/test_holographic/image/solution/',$imageName);
        }
    
        $solution = SolutionPage::create([
            'name' => $name,
            'icon' => $request->icon,
            'slug' => $slug,
            'heading' => $request->heading,
            'image' => $imageName,
            'status' => (int) $request->status,
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Solution added successfully.',
            'solution' => $solution
        ]);
    }
   
    public function edit($id)
    {
        $solution = SolutionPage::findOrFail($id);
        return response()->json([
            'success' => true,
            'solution' => [
                'id' => $solution->id,
                'name' => $solution->name,
                'icon' => $solution->icon,
                'slug' => $solution->slug,
                'heading' => $solution->heading,
                'image' => $solution->image,
                'image_url' => $solution->image
                    ? rtrim(env('FRONTEND_URL'), '/') . '/solution/' . ltrim($solution->image, '/')
                    : null,
                'status' => (bool) $solution->status,
            ]
        ]);
    }


    public function update(Request $request, $id)
    {
        $solution = SolutionPage::findOrFail($id);
    
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'heading' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);
    
        $exists = SolutionPage::whereRaw(
            'LOWER(TRIM(name)) = ?',
            [strtolower(trim($request->name))]
        )->where('id', '!=', $id)
        ->exists();
    
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Solution "' . trim($request->name) . '" already exists.'
            ], 409);
        }
    
        $data = [
            'name' => trim($request->name),
            'icon' => $request->icon,
            'heading' => $request->heading,
            'status' => (int) $request->status,
        ];

    
        if ($request->hasFile('image')) {

            if ($solution->image) {
    
                $oldImagePath = $this->bannerImagePath()
                    . ltrim($solution->image, '/');
    
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }
    
            $image = $request->file('image');
            $imageName = time()
                . '_solution_'
                . uniqid()
                . '.'
                . $image->getClientOriginalExtension();
    
            $image->move($this->bannerImagePath(),$imageName);
            $data['image'] = $imageName;
        }
        $solution->update($data);
    
        return response()->json([
            'success' => true,
            'message' => 'Solution updated successfully.'
        ]);
    }
    
    public function destroysolution($id)
    {
        $solution = SolutionPage::findOrFail($id);

        if ($solution->image) {
            $path = $this->bannerImagePath() . ltrim($solution->image, '/');
    
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $solution->delete();
    
        return response()->json([
            'success' => true,
            'message' => 'Solution deleted successfully.'
        ]);
    }


    public function status(Request $request, $id)
    {
        $solution = SolutionPage::findOrFail($id);

        $request->validate([
            'status' => 'required|boolean'
        ]);

        $solution->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Solution status updated successfully.'
        ]);
    }
    

    private function deleteBannerImage($image)
    {
        if (!$image) {
            return;
        }
    
        $path =
            $this->bannerImagePath()
            . ltrim($image, '/');
    
        if (File::exists($path)) {
            File::delete($path);
        }
    }
    
    
    public function banners()
    {
        $solutions = SolutionPage::orderBy('id')->get();
    
        $banners = SolutionBanner::with('solution')
            ->orderBy('id')
            ->get();
    
        $banners->transform(function ($banner) {
    
            $banner->image_url =
                $this->bannerImageUrl(
                    $banner->image
                );
    
            $banner->og_image_url =
                $this->bannerImageUrl(
                    $banner->og_image
                );
    
            return $banner;
        });
    
        return view('admin.solutions.banner',compact('solutions','banners'));
    }
    
    
    public function bannerShow($id)
    {
        $banner = SolutionBanner::with('solution')
            ->findOrFail($id);
    
        return response()->json([
            'success' => true,
    
            'banner' => [
    
                'id' =>
                    $banner->id,
    
                'solution_page_id' =>
                    $banner->solution_page_id,
    
                'solution_name' =>
                    $banner->solution->name,
    
                'solution_slug' =>
                    $banner->solution->slug,
    
                'small_heading' =>
                    $banner->small_heading,
    
                'heading' =>
                    $banner->heading,
    
                'highlight' =>
                    $banner->highlight,
    
                'description' =>
                    $banner->description,
    
                'image_alt' =>
                    $banner->image_alt,
    
                'image_url' =>
                    $this->bannerImageUrl(
                        $banner->image
                    ),
    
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
    
                'og_type' =>
                    $banner->og_type,
    
                'og_image_url' =>
                    $this->bannerImageUrl(
                        $banner->og_image
                    ),
    
                'robots' =>
                    $banner->robots,
    
                'status' =>
                    (bool) $banner->status,
            ]
        ]);
    }
    
    
    public function bannerStore(Request $request)
    {
        $request->validate([
    
            'solution_page_id' =>
                'required|exists:solution_pages,id',
    
            'small_heading' =>
                'nullable|string|max:255',
    
            'heading' =>
                'nullable|string|max:255',
    
            'highlight' =>
                'nullable|string|max:255',
    
            'description' =>
                'nullable|string',
    
            'image' =>
                'nullable|image|max:5120',
    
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
                'nullable|image|max:5120',
    
            'og_type' =>
                'nullable|string|max:100',
    
            'robots' =>
                'nullable|string|max:100',
    
            'status' =>
                'required|boolean'
        ]);
    
    
        $existing =
            SolutionBanner::where(
                'solution_page_id',
                $request->solution_page_id
            )->first();
    
    
        if ($existing) {
    
            return response()->json([
    
                'success' => false,
    
                'message' =>
                    'Banner already exists for this solution.'
            ], 422);
        }
    
    
        $data = [
    
            'solution_page_id' =>
                $request->solution_page_id,
    
            'small_heading' =>
                $request->small_heading,
    
            'heading' =>
                $request->heading,
    
            'highlight' =>
                $request->highlight,
    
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
                (int) $request->status,
        ];
    
    
        if ($request->hasFile('image')) {
    
            $image =
                $request->file('image');
    
            $imageName =
                time()
                . '_banner_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();
    
            $image->move(
                $this->bannerImagePath(),
                $imageName
            );
    
            $data['image'] =
                $imageName;
        }
    
    
        if ($request->hasFile('og_image')) {
    
            $image =
                $request->file('og_image');
    
            $imageName =
                time()
                . '_og_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();
    
            $image->move(
                $this->bannerImagePath(),
                $imageName
            );
    
            $data['og_image'] =
                $imageName;
        }
    
    
        $banner =
            SolutionBanner::create($data);
    
    
        return response()->json([
    
            'success' => true,
    
            'message' =>
                'Banner added successfully.',
    
            'id' =>
                $banner->id
        ]);
    }
    
    
    public function bannerUpdate(
        Request $request,
        $id
    ) {
        $banner =
            SolutionBanner::findOrFail($id);
    
    
        $request->validate([
    
            'small_heading' =>
                'nullable|string|max:255',
    
            'heading' =>
                'nullable|string|max:255',
    
            'highlight' =>
                'nullable|string|max:255',
    
            'description' =>
                'nullable|string',
    
            'image' =>
                'nullable|image|max:5120',
    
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
                'nullable|image|max:5120',
    
            'og_type' =>
                'nullable|string|max:100',
    
            'robots' =>
                'nullable|string|max:100',
    
            'status' =>
                'required|boolean'
        ]);
    
    
        $data = [
    
            'small_heading' =>
                $request->small_heading,
    
            'heading' =>
                $request->heading,
    
            'highlight' =>
                $request->highlight,
    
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
                (int) $request->status,
        ];
    
    
        if ($request->hasFile('image')) {
    
            $this->deleteBannerImage(
                $banner->image
            );
    
    
            $image =
                $request->file('image');
    
    
            $imageName =
                time()
                . '_banner_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();
    
    
            $image->move(
                $this->bannerImagePath(),
                $imageName
            );
    
    
            $data['image'] =
                $imageName;
        }
    
    
        if ($request->hasFile('og_image')) {
    
            $this->deleteBannerImage(
                $banner->og_image
            );
    
    
            $image =
                $request->file('og_image');
    
    
            $imageName =
                time()
                . '_og_'
                . uniqid()
                . '_'
                . $image->getClientOriginalName();
    
    
            $image->move(
                $this->bannerImagePath(),
                $imageName
            );
    
    
            $data['og_image'] =
                $imageName;
        }
    
    
        $banner->update($data);
    
    
        return response()->json([
    
            'success' => true,
    
            'message' =>
                'Banner updated successfully.'
        ]);
    }
    
    
    public function bannerStatus(
        Request $request,
        $id
    ) {
        $banner =
            SolutionBanner::findOrFail($id);
    
    
        $request->validate([
            'status' => 'required|boolean'
        ]);
    
    
        $banner->update([
            'status' => $request->status
        ]);
    
    
        return response()->json([
    
            'success' => true,
    
            'message' =>
                'Banner status updated successfully.'
        ]);
    }
    
    
    public function bannerDestroy($id)
    {
        $banner =
            SolutionBanner::findOrFail($id);
    
    
        $this->deleteBannerImage(
            $banner->image
        );
    
    
        $this->deleteBannerImage(
            $banner->og_image
        );
    
    
        $banner->delete();
    
    
        return response()->json([
    
            'success' => true,
    
            'message' =>
                'Banner deleted successfully.'
        ]);
    }
}