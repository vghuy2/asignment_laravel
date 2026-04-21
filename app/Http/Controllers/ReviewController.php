<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(\Illuminate\Http\Request $request, \App\Models\Tour $tour)
    {
        if (!$tour->bookings()->where('user_id', auth()->id())->exists()) {
            abort(403, 'Bạn chưa đặt tour này nên không thể đánh giá.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $tour->reviews()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Cảm ơn bạn đã đánh giá tour!');
    }
}
