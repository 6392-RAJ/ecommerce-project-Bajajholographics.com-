<?php

namespace App\Http\Controllers\Solutions;

use App\Http\Controllers\Controller;
use App\Models\HologramProduct;
use App\Models\SolutionPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HologramProductController extends Controller
{

    private function productImagePath()
    {
        return '/home/ospacinc/public_html/image/solution/hologramproducts/';
    }

    private function productImageUrl($image)
    {
        if (!$image) {
            return null;
        }

        return rtrim(env('FRONTEND_URL'), '/')
            . '/solution/hologramproducts/' . ltrim($image, '/');
    }

    private function deleteProductImage($image)
    {
        if (!$image) {
            return;
        }

        $path = $this->productImagePath() . $image;

        if (file_exists($path)) {
            @unlink($path);
        }
    }

    public function index()
    {
        $solutions = SolutionPage::where('status', 1)
            ->orderBy('id')
            ->get();

        $products = HologramProduct::with('solution')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($product) {

                $product->image_url = $this->productImageUrl(
                    $product->image
                );

                $product->og_image_url = $this->productImageUrl(
                    $product->og_image
                );

                return $product;
            });

        return view('admin.solutions.hologram-products',compact('solutions', 'products'));
    }

    public function show($id)
    {
        $product = HologramProduct::with('solution')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'solution_page_id' => $product->solution_page_id,
                'solution_name' => $product->solution
                    ? $product->solution->name
                    : null,
                'name' => $product->name,
                'badge' => $product->badge,
                'small_heading' => $product->small_heading,
                'description' => $product->description,
                'image' => $product->image,
                'image_url' => $this->productImageUrl(
                    $product->image
                ),
                'image_alt' => $product->image_alt,
                'meta_title' => $product->meta_title,
                'meta_description' => $product->meta_description,
                'meta_keywords' => $product->meta_keywords,
                'canonical_url' => $product->canonical_url,
                'og_title' => $product->og_title,
                'og_description' => $product->og_description,
                'og_image' => $product->og_image,
                'og_image_url' => $this->productImageUrl(
                    $product->og_image
                ),
                'og_type' => $product->og_type,
                'robots' => $product->robots,
                'status' => (bool) $product->status,
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'solution_page_id' => 'required|exists:solution_pages,id',
            'name' => 'required|string|max:255',
            'badge' => 'nullable|string|max:100',
            'small_heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'og_type' => 'nullable|string|max:100',
            'robots' => 'nullable|string|max:100',
            'status' => 'required|boolean',
        ]);

        $imageName = null;
        $ogImageName = null;

        $imagePath = $this->productImagePath();

        if (!is_dir($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time()
                . '_'
                . Str::slug($request->name)
                . '.'
                . $image->getClientOriginalExtension();

            $image->move(
                $imagePath,
                $imageName
            );
        }

        if ($request->hasFile('og_image')) {

            $ogImage = $request->file('og_image');

            $ogImageName = time()
                . '_og_'
                . Str::slug($request->name)
                . '.'
                . $ogImage->getClientOriginalExtension();

            $ogImage->move(
                $imagePath,
                $ogImageName
            );
        }

        HologramProduct::create([
            'solution_page_id' => $request->solution_page_id,
            'name' => $request->name,
            'badge' => $request->badge,
            'small_heading' => $request->small_heading,
            'description' => $request->description,
            'image' => $imageName,
            'image_alt' => $request->image_alt,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'canonical_url' => $request->canonical_url,
            'og_title' => $request->og_title,
            'og_description' => $request->og_description,
            'og_image' => $ogImageName,
            'og_type' => $request->og_type ?: 'website',
            'robots' => $request->robots ?: 'index, follow',
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hologram product added successfully.'
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = HologramProduct::findOrFail($id);

        $request->validate([
            'solution_page_id' => 'required|exists:solution_pages,id',
            'name' => 'required|string|max:255',
            'badge' => 'nullable|string|max:100',
            'small_heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'og_type' => 'nullable|string|max:100',
            'robots' => 'nullable|string|max:100',
            'status' => 'required|boolean',
        ]);

        $imagePath = $this->productImagePath();

        if (!is_dir($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        $imageName = $product->image;
        $ogImageName = $product->og_image;

        if ($request->hasFile('image')) {

            $this->deleteProductImage(
                $product->image
            );

            $image = $request->file('image');

            $imageName = time()
                . '_'
                . Str::slug($request->name)
                . '.'
                . $image->getClientOriginalExtension();

            $image->move(
                $imagePath,
                $imageName
            );
        }

        if ($request->hasFile('og_image')) {

            $this->deleteProductImage(
                $product->og_image
            );

            $ogImage = $request->file('og_image');

            $ogImageName = time()
                . '_og_'
                . Str::slug($request->name)
                . '.'
                . $ogImage->getClientOriginalExtension();

            $ogImage->move(
                $imagePath,
                $ogImageName
            );
        }

        $product->update([
            'solution_page_id' => $request->solution_page_id,
            'name' => $request->name,
            'badge' => $request->badge,
            'small_heading' => $request->small_heading,
            'description' => $request->description,
            'image' => $imageName,
            'image_alt' => $request->image_alt,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'canonical_url' => $request->canonical_url,
            'og_title' => $request->og_title,
            'og_description' => $request->og_description,
            'og_image' => $ogImageName,
            'og_type' => $request->og_type ?: 'website',
            'robots' => $request->robots ?: 'index, follow',
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hologram product updated successfully.'
        ]);
    }

    public function status(Request $request, $id)
    {
        $product = HologramProduct::findOrFail($id);

        $request->validate([
            'status' => 'required|boolean'
        ]);

        $product->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hologram product status updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        $product = HologramProduct::findOrFail($id);

        $this->deleteProductImage(
            $product->image
        );

        $this->deleteProductImage(
            $product->og_image
        );

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hologram product deleted successfully.'
        ]);
    }
}