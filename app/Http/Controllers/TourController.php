<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Danh sách tour với tìm kiếm và lọc
     */
    public function index(Request $request)
    {
        $query = Tour::with('category');

        // Tìm kiếm theo tên
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Lọc theo giá tối thiểu
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Lọc theo giá tối đa
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sắp xếp
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name'       => $query->orderBy('name', 'asc'),
            default      => $query->latest(),
        };

        $tours      = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('tours.index', compact('tours', 'categories'));
    }

    /**
     * Chi tiết tour
     */
    public function show(Tour $tour)
    {
        $tour->load('category', 'bookings', 'reviews.user');
        
        $relatedTours = Tour::where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->take(3)
            ->get();

        return view('tours.show', compact('tour', 'relatedTours'));
    }
}
