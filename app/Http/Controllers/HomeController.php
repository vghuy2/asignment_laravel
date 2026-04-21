<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tour;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestTours   = Tour::with(['category', 'reviews'])->latest()->take(6)->get();
        $categories    = Category::withCount('tours')->having('tours_count', '>', 0)->get();

        // Tours theo từng danh mục (hiển thị 3 tour mỗi loại)
        $toursByCategory = Category::with(['tours' => function ($q) {
            $q->latest()->take(3);
        }])->whereHas('tours')->take(4)->get();

        return view('home', compact('latestTours', 'categories', 'toursByCategory'));
    }
}
