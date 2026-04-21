<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class BookingController extends Controller
{


    /**
     * Form đặt tour
     */
    public function create(Tour $tour)
    {
        return view('bookings.create', compact('tour'));
    }

    /**
     * Xử lý đặt tour
     */
    public function store(Request $request)
    {
        $request->validate([
            'tour_id'          => 'required|exists:tours,id',
            'number_of_people' => 'required|integer|min:1|max:20',
        ], [
            'tour_id.required'          => 'Tour không hợp lệ.',
            'number_of_people.required' => 'Vui lòng nhập số người.',
            'number_of_people.integer'  => 'Số người phải là số nguyên.',
            'number_of_people.min'      => 'Số người tối thiểu là 1.',
            'number_of_people.max'      => 'Số người tối đa là 20.',
        ]);

        $tour        = Tour::findOrFail($request->tour_id);
        $totalPrice  = $tour->price * $request->number_of_people;

        Booking::create([
            'user_id'          => auth()->id(),
            'tour_id'          => $tour->id,
            'number_of_people' => $request->number_of_people,
            'total_price'      => $totalPrice,
            'status'           => 'pending',
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Đặt tour thành công! Chúng tôi sẽ liên hệ xác nhận sớm nhất.');
    }

    /**
     * Lịch sử booking của user
     */
    public function index()
    {
        $bookings = auth()->user()->bookings()
            ->with('tour.category')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Hủy booking
     */
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể hủy booking ở trạng thái này!');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Đã hủy booking thành công!');
    }
}
