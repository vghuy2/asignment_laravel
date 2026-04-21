<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'tour'])
            ->latest()
            ->paginate(15);
            
        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(Review $review)
    {
        try {
            $review->delete();
            return redirect()->route('admin.reviews.index')
                ->with('success', 'Đã xóa đánh giá thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.reviews.index')
                ->with('error', 'Không thể xóa đánh giá này!');
        }
    }
}
