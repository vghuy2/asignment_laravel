<x-admin-layout>
    <x-slot name="pageTitle">Dashboard - Tổng quan</x-slot>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- Total Users -->
        <div class="stat-card">
            <div class="stat-icon" style="background:#ede9fe;">
                <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Người dùng</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalUsers) }}</p>
                <p class="text-xs text-violet-600 font-medium">↑ Đang hoạt động</p>
            </div>
        </div>

        <!-- Total Tours -->
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Tổng Tour</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalTours) }}</p>
                <a href="{{ route('admin.tours.index') }}" class="text-xs text-blue-600 font-medium hover:underline">Xem tất cả →</a>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Tổng Booking</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalBookings) }}</p>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs text-green-600 font-medium hover:underline">Xem tất cả →</a>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Doanh thu</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalRevenue, 0, ',', '.') }}đ</p>
                <p class="text-xs text-amber-600 font-medium">Đã xác nhận + Hoàn thành</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Booking Status Chart --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Trạng thái Booking</h3>
            @php
                $statusLabels = [
                    'pending'    => ['label' => 'Chờ duyệt',    'color' => '#f59e0b', 'bg' => 'badge-pending'],
                    'confirmed'  => ['label' => 'Đã xác nhận',  'color' => '#3b82f6', 'bg' => 'badge-confirmed'],
                    'delivering' => ['label' => 'Đang thực hiện', 'color' => '#06b6d4', 'bg' => 'badge-delivering'],
                    'completed'  => ['label' => 'Hoàn thành',   'color' => '#22c55e', 'bg' => 'badge-completed'],
                    'cancelled'  => ['label' => 'Đã hủy',       'color' => '#ef4444', 'bg' => 'badge-cancelled'],
                ];
                $total = array_sum($bookingsByStatus);
            @endphp
            <div class="space-y-3">
                @foreach($bookingsByStatus as $status => $count)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-xs font-medium text-gray-600">{{ $statusLabels[$status]['label'] }}</span>
                            <span class="text-xs font-bold text-gray-900">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all"
                                 style="width: {{ $total > 0 ? ($count/$total*100) : 0 }}%; background: {{ $statusLabels[$status]['color'] }}">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Bookings --}}
        <div class="xl:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900">Booking gần đây</h3>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs text-indigo-600 hover:underline font-medium">Xem tất cả →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 border-b">
                            <th class="pb-3 font-semibold">Khách hàng</th>
                            <th class="pb-3 font-semibold">Tour</th>
                            <th class="pb-3 font-semibold">Giá</th>
                            <th class="pb-3 font-semibold">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentBookings as $booking)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 font-medium text-gray-900">{{ $booking->user->name ?? 'N/A' }}</td>
                                <td class="py-3 text-gray-600">{{ Str::limit($booking->tour->name ?? 'N/A', 25) }}</td>
                                <td class="py-3 text-gray-900 font-medium">{{ number_format($booking->total_price, 0, ',', '.') }}đ</td>
                                <td class="py-3">
                                    <span class="status-badge {{ $statusLabels[$booking->status]['bg'] ?? '' }}">
                                        {{ $statusLabels[$booking->status]['label'] ?? $booking->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-gray-400 text-sm">Chưa có booking nào</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Tours --}}
    @if($topTours->count())
    <div class="mt-6 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="font-semibold text-gray-900 mb-4">🏆 Top Tour được đặt nhiều nhất</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($topTours as $i => $tour)
                <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                    <span class="text-2xl font-black {{ $i === 0 ? 'text-amber-500' : ($i === 1 ? 'text-gray-400' : ($i === 2 ? 'text-orange-700' : 'text-gray-300')) }}">
                        #{{ $i+1 }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $tour->name }}</p>
                        <p class="text-xs text-gray-500">{{ $tour->bookings_count }} booking</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</x-admin-layout>
