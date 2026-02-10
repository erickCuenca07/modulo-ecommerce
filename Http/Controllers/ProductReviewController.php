<?php

namespace Modules\Ecommerce\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductReviewImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

class ProductReviewController extends Controller
{
    public function index(Product $product)
    {
        $reviews = ProductReview::with(['user', 'images'])
            ->where('product_id', $product->id)
            ->orderByDesc('created_at')
            ->paginate(5);

        $average = ProductReview::where('product_id', $product->id)->avg('ranking');

        return response()->json([
            'reviews' => $reviews,
            'average' => round($average, 2)
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $validator = Validator::make($request->all(), [
            'ranking' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'images.*.image' => 'Cada archivo debe ser una imagen.',
            'images.*.max' => 'Cada imagen no puede superar 5 MB.',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $review = ProductReview::firstOrCreate(
            ['user_id' => $user->id, 'product_id' => $product->id],
            $request->only('ranking', 'comment')
        );

        if (!$review->wasRecentlyCreated) {
            return response()->json(['error' => 'Ya has dejado una opinión.'], 409);
        }

        $this->storeReviewImages($request, $review);

        return response()->json([
            'success' => true,
            'review' => $review->load(['user', 'images']),
        ]);
    }

    public function update(Request $request, ProductReview $review)
    {
        $user = Auth::user();
        if (!$user || $user->id !== $review->user_id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $validator = Validator::make($request->all(), [
            'ranking' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'delete_image_ids' => 'nullable|array',
            'delete_image_ids.*' => 'integer|exists:product_review_images,id',
        ], [
            'images.*.image' => 'Cada archivo debe ser una imagen.',
            'images.*.max' => 'Cada imagen no puede superar 5 MB.',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $review->update([
            'ranking' => $request->ranking,
            'comment' => $request->comment,
        ]);

        $this->deleteReviewImages($review, $request->input('delete_image_ids', []));
        $this->storeReviewImages($request, $review);

        return response()->json([
            'success' => true,
            'review' => $review->fresh(['user', 'images']),
        ]);
    }

    public function destroy(ProductReview $review)
    {
        $user = Auth::user();
        // Usar hasRole de Spatie\Permission\Traits\HasRoles
        if (!$user || ($user->id !== $review->user_id && !$user->hasRole('admin'))) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $review->delete();
        return response()->json(['success' => true]);
    }

    private function deleteReviewImages(ProductReview $review, array $imageIds): void
    {
        if (empty($imageIds)) {
            return;
        }

        $review->images()
            ->whereIn('id', $imageIds)
            ->get()
            ->each(fn (ProductReviewImage $img) => $img->delete());
    }

    private function storeReviewImages(Request $request, ProductReview $review): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $files = $request->file('images');
        if (!is_array($files)) {
            $files = [$files];
        }

        $existingCount = $review->images()->count();
        $maxNew = max(0, 10 - $existingCount);
        $uploaded = 0;

        foreach ($files as $index => $file) {
            if ($uploaded >= $maxNew) {
                break;
            }
            if (!$file->isValid()) {
                continue;
            }

            $path = $file->store('review_images/' . $review->id, 'public');
            if ($path) {
                ProductReviewImage::create([
                    'product_review_id' => $review->id,
                    'path' => $path,
                    'sort_order' => $existingCount + $uploaded,
                ]);
                $uploaded++;
            }
        }
    }
}
