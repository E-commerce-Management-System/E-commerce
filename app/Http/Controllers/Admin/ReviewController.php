<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request)
    {
        $query = Review::with(['product:id,name,slug', 'customer:id,name'])->latest();

        if ($request->filled('rating')) {
            $query->where('rating', $request->integer('rating'));
        }

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('comment', 'like', "%{$keyword}%")
                  ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$keyword}%"));
            });
        }

        $reviews = $query->paginate($request->integer('per_page', 15));

        return $this->successResponse(
            ReviewResource::collection($reviews)->response()->getData(true),
            'Reviews list'
        );
    }

    public function destroy(int $id)
    {
        $review = Review::findOrFail($id);
        $productId = $review->product_id;
        $review->delete();

        $average = round(Review::where('product_id', $productId)->avg('rating') ?? 0, 2);
        $count = Review::where('product_id', $productId)->count();
        \App\Models\Product::where('id', $productId)->update([
            'rating_avg' => $average,
            'rating_count' => $count,
        ]);

        return $this->successResponse(null, 'Review removed');
    }
}