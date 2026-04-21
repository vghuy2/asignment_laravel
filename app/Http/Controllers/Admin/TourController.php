<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTourRequest;
use App\Http\Requests\Admin\UpdateTourRequest;
use App\Models\Category;
use App\Models\Tour;
use Illuminate\Support\Facades\Storage;

class TourController extends Controller
{
    public function index()
    {
        $tours = Tour::with('category')->withCount('bookings')
            ->when(request('search'), fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tours.index', compact('tours'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.tours.create', compact('categories'));
    }

    public function store(StoreTourRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tours', 'public');
        }

        Tour::create($data);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Đã thêm tour thành công!');
    }

    public function show(Tour $tour)
    {
        $tour->load('category', 'bookings.user');
        return view('admin.tours.show', compact('tour'));
    }

    public function edit(Tour $tour)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.tours.edit', compact('tour', 'categories'));
    }

    public function update(UpdateTourRequest $request, Tour $tour)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            if ($tour->image) {
                Storage::disk('public')->delete($tour->image);
            }
            $data['image'] = $request->file('image')->store('tours', 'public');
        } else {
            unset($data['image']);
        }

        $tour->update($data);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Đã cập nhật tour thành công!');
    }

    public function destroy(Tour $tour)
    {
        try {
            if ($tour->image) {
                Storage::disk('public')->delete($tour->image);
            }
            $tour->delete();
            return redirect()->route('admin.tours.index')
                ->with('success', 'Đã xóa tour thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.tours.index')
                ->with('error', 'Không thể xóa tour này!');
        }
    }
}
