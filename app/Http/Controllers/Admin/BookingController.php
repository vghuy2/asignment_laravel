<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingRequest;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'tour'])
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->when(request('search'), function ($q) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . request('search') . '%'))
                  ->orWhereHas('tour', fn($t) => $t->where('name', 'like', '%' . request('search') . '%'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('user', 'tour.category');
        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $booking->load('user', 'tour');
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        if ($booking->status !== 'pending' && $request->status === 'pending') {
            return redirect()->back()->with('error', 'Lỗi: Không thể chuyển đơn hàng ngược về trạng thái Chờ duyệt!');
        }

        $booking->update(['status' => $request->status]);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Đã cập nhật trạng thái booking!');
    }

    public function destroy(Booking $booking)
    {
        try {
            $booking->delete();
            return redirect()->route('admin.bookings.index')
                ->with('success', 'Đã xóa booking thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'Không thể xóa booking này!');
        }
    }
}
