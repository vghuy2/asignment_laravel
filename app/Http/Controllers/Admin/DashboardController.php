<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers    = User::where('role', 0)->count();
        $totalTours    = Tour::count();
        $totalBookings = Booking::count();
        $totalRevenue  = Booking::whereIn('status', ['completed', 'confirmed'])->sum('total_price');

        $recentBookings = Booking::with(['user', 'tour'])
            ->latest()
            ->take(5)
            ->get();

        $bookingsByStatus = [
            'pending'    => Booking::where('status', 'pending')->count(),
            'confirmed'  => Booking::where('status', 'confirmed')->count(),
            'delivering' => Booking::where('status', 'delivering')->count(),
            'completed'  => Booking::where('status', 'completed')->count(),
            'cancelled'  => Booking::where('status', 'cancelled')->count(),
        ];

        $topTours = Tour::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTours',
            'totalBookings',
            'totalRevenue',
            'recentBookings',
            'bookingsByStatus',
            'topTours'
        ));
    }
}
